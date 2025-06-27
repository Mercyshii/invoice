<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice extends MY_Controller {

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        $this->role = $_SESSION['userrole'];
        $this->username = $this->session->userdata('username');
        if(!isset($_SESSION['username']) ){
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        }
        else{
            #echo "Success";
            $this->load->model('Majorselects');
            $this->load->model('Mailing');
            $this->load->model('Invoice_Model', 'invoice');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }

        $this->load->library('pdf');
    }
    
    public function new () {
        #user profile
        $this->data['page'] = 'New Invoice';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/new', $this->data);
        $this->load->view('inc/footer');
    }
    public function list () {
        #user profile
        $this->data['page'] = 'Invoices';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/list', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_invoices()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->invoice->get_invoice_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                '<a href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                date('d-m-Y', strtotime($r->order_date)),
                date('d-m-Y', strtotime($r->due_date)),
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->discount_amount, 2),
                number_format($r->sub_total, 2),

                '<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" type="button" data-bs-toggle="dropdown"><span class="fs--1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                                </g>
                            </svg></span></button>
                    <div class="dropdown-menu dropdown-menu-end border py-0">
                        <div class="py-2">
                            <a class="dropdown-item" href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('invoice/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_invoice("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->invoice->invoice_count(),
            "recordsFiltered" => $this->invoice->count_invoice_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

    public function new_recurrent () {
        #user profile
        $this->data['page'] = 'New Recurrent Invoice';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/new_recurrent', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_recurrent() {

        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        if(isset($_POST)) {
            $order_reference = $this->order_reference();
            $recurrent_month = null;
            if($_POST['frequency'] == 'Annually') {
                $recurrent_month = $_POST['recurrent_month'];
            }

            $form_data = array(                
                'org_id' => $_SESSION['orgid'],
                'transaction_type_id' => 12,
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => $_POST['status'],
                'bill_no' => $order_reference,
                'reference' => null,
                'order_date' => date('Y-m-d'),
                'recurrent_frequency' => $_POST['frequency'],
                'recurrent_day' => $_POST['recurrent_day'],
                'due_days' => $_POST['due_days'],
                'recurrent_month' => $recurrent_month,

                'order_balance' => $_POST['subtotal'],
                'sub_total' => $_POST['subtotal'],
                'tax_amount' => $_POST['taxtotal'],
                'discount_amount' => $_POST['totaldiscount'],
                'discount_type' => $_POST['discount_type'],
                'discount_field' => $_POST['discount_val'],
                'narrative' => $_POST['narrative'],
            );
            if(isset($_POST['item'])) {
                if($this->db->insert('orders', $form_data)){
                    $insert_id = $this->db->insert_id();
                    $code = $this->encryptStringArray($insert_id);

                    $order_items = array();
                    for($x = 0; $x < count($_POST['item']); $x++) {
                        $order_items[] = array(
                            'transaction_type_id' => 11,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $insert_id,
                            'item_name' => $_POST['item'][$x],
                            'description' => isset($_POST['description'][$x]) ? $_POST['description'][$x] : '',
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => 0,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice successfully created.</div>');
                    $resp = array('resp' => 1, 'message' => 'Recurrent Invoice Created', 'code' => $code);
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }

        echo json_encode($resp);
    }
    public function recurrent () {
        #user profile
        $this->data['page'] = 'Recurrent Invoices';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/list_recurrent', $this->data);
        $this->load->view('inc/footer');
    }

    public function all_recurrent_invoices()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->invoice->get_rinvoice_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $pp = ($r->recurrent_frequency == 'Annually') ? '/' . date('M', strtotime('2023/' . $r->recurrent_month . '/1')) : '';
            $frequency = $r->recurrent_day . '' . $pp . ' ' . $r->recurrent_frequency;

            $data[] = array(
                ++$x,
                '<a href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                $frequency,
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->discount_amount, 2),
                number_format($r->sub_total, 2),

                '<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" type="button" data-bs-toggle="dropdown"><span class="fs--1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                                </g>
                            </svg></span></button>
                    <div class="dropdown-menu dropdown-menu-end border py-0">
                        <div class="py-2">
                            <a class="dropdown-item" href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('invoice/redit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_invoice("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->invoice->rinvoice_count(),
            "recordsFiltered" => $this->invoice->count_rinvoice_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

    public function profile ($code) {
        #user profile
        $this->data['page'] = 'Invoice profile';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['items'] = $this->invoice->invoice_items($order_id);
        $this->data['payment_modes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['items'] = $this->invoice->invoice_items($order_id);
        $this->data['page'] = 'INVOICE';
       
        $this->data['order'] = $this->data['invoice_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('invoice/print', $this->data);
        elseif($this->data['org']->default_invoice_template == 2)
            $this->load->view('reports/template_one', $this->data);
        elseif($this->data['org']->default_invoice_template == 3)
            $this->load->view('reports/template_two', $this->data);
        elseif($this->data['org']->default_invoice_template == 4)
            $this->load->view('reports/template_three', $this->data);
        elseif($this->data['org']->default_invoice_template == 5)
            $this->load->view('reports/template_four', $this->data);
        elseif($this->data['org']->default_invoice_template == 6)
            $this->load->view('reports/template_five', $this->data);
        else
            $this->load->view('invoice/print', $this->data);
    }
    
    public function thermal_print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['page'] = 'Invoice ' . $this->data['invoice_header']->bill_no;
       
        $this->load->view('invoice/print_thermal', $this->data);
    }

    public function delivery_note ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['items'] = $this->invoice->invoice_items($order_id);
        $this->data['page'] = 'DELIVERY NOTE';
        $this->data['page_tag'] = 'delivery_note';
       
        $this->data['order'] = $this->data['invoice_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('invoice/print', $this->data);
        elseif($this->data['org']->default_invoice_template == 2)
            $this->load->view('reports/template_one', $this->data);
        elseif($this->data['org']->default_invoice_template == 3)
            $this->load->view('reports/template_two', $this->data);
        elseif($this->data['org']->default_invoice_template == 4)
            $this->load->view('reports/template_three', $this->data);
        elseif($this->data['org']->default_invoice_template == 5)
            $this->load->view('reports/template_four', $this->data);
        elseif($this->data['org']->default_invoice_template == 6)
            $this->load->view('reports/template_five', $this->data);
        else
            $this->load->view('invoice/print', $this->data);
    }

    public function edit ($code) {
        #user profile
        $this->data['page'] = 'Edit Invoice';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['statuses'] = $this->db->where('status_id > 1')->get('status')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/edit', $this->data);
        $this->load->view('inc/footer');
    }

    public function redit ($code) {
        #user profile
        $this->data['page'] = 'Edit Recurrent Invoice';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->invoice->this_invoice($order_id);
        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['statuses'] = $this->db->where('status_id > 1')->get('status')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('invoice/redit', $this->data);
        $this->load->view('inc/footer');
    }

    public function add() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        if(isset($_POST)) {
            $items = $_POST['item'];
            $qtys = $_POST['qty'];
            $unit_prices = $_POST['unit_price'];
            $tax_types = $_POST['tax_type'];
            $descriptions = $_POST['description'];
            $discount_type = $_POST['discount_type'];
            $discount_val = floatval($_POST['discount_val']);
            $order_items = array();
            $sub_total = 0;
            $tax_total = 0;
            for($x = 0; $x < count($items); $x++) {
                $qty = floatval($qtys[$x]);
                $unit_price = floatval($unit_prices[$x]);
                $tax_type_id = $tax_types[$x];
                $item_subtotal = $qty * $unit_price;
                $tax_rate = 0;
                $tax_type = $this->Majorselects->this_tax_type($tax_type_id);
                if ($tax_type && isset($tax_type[0]->tax_rate)) {
                    $tax_rate = floatval($tax_type[0]->tax_rate);
                }
                $item_tax = $item_subtotal * ($tax_rate / 100);
                $item_total = $item_subtotal + $item_tax;
                $sub_total += $item_subtotal;
                $tax_total += $item_tax;
                $buying_price = $this->db->where('item_id', $items[$x])->get('items')->row('buying_price');
                $order_items[] = array(
                    'transaction_type_id' => 11,
                    'org_id' => $_SESSION['orgid'],
                    'order_id' => null, // will set after insert
                    'item_name' => $items[$x],
                    'description' => $descriptions[$x],
                    'qty' => $qty,
                    'tax_type_id' => $tax_type_id,
                    'tax_amount' => $item_tax,
                    'buying_price' => 0,
                    'unit_price' => $unit_price,
                    'total_amount' => $item_total,
                );
            }
            // Calculate discount
            $discount_amount = 0;
            if ($discount_type == 'percent') {
                $discount_amount = ($sub_total + $tax_total) * ($discount_val / 100);
            } else {
                $discount_amount = $discount_val;
            }
            $grand_total = $sub_total + $tax_total - $discount_amount;
            $total_paid = 0;
            if (isset($_POST['paid_amount'])) {
                for ($x = 0; $x < count($_POST['paid_amount']); $x++) {
                    if ((int)$_POST['paid_amount'][$x] > 0) {
                        $total_paid += $_POST['paid_amount'][$x];
                    }
                }
            }
            $balance = $grand_total - $total_paid;
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'transaction_type_id' => 11,
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => 3,
                'bill_no' => $_POST['invoice_number'],
                'reference' => null,
                'order_date' => $_POST['invoice_date'],
                'due_date' => $_POST['due_date'],
                'lpo_number' => $_POST['lpo_number'],
                'order_balance' => $balance,
                'sub_total' => $sub_total,
                'tax_amount' => $tax_total,
                'discount_amount' => $discount_amount,
                'discount_type' => $discount_type,
                'discount_field' => $discount_val,
                'narrative' => $_POST['narrative'],
            );
            if(count($order_items) > 0) {
                if($this->db->insert('orders', $form_data)){
                    $insert_id = $this->db->insert_id();
                    $code = $this->encryptStringArray($insert_id);
                    foreach ($order_items as &$oi) { $oi['order_id'] = $insert_id; }
                    $this->db->insert_batch('order_items', $order_items);
                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice successfully created.</div>');
                    $resp = array('resp' => 1, 'message' => 'Invoice created', 'code' => $code);
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }
        echo json_encode($resp);
    }

    public function update_invoice($code) {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        if(isset($_POST)) {
            $items = $_POST['item'];
            $qtys = $_POST['qty'];
            $unit_prices = $_POST['unit_price'];
            $tax_types = $_POST['tax_type'];
            $descriptions = $_POST['description'];
            $discount_type = $_POST['discount_type'];
            $discount_val = floatval($_POST['discount_val']);
            $order_items = array();
            $sub_total = 0;
            $tax_total = 0;
            for($x = 0; $x < count($items); $x++) {
                $qty = floatval($qtys[$x]);
                $unit_price = floatval($unit_prices[$x]);
                $tax_type_id = $tax_types[$x];
                $item_subtotal = $qty * $unit_price;
                $tax_rate = 0;
                $tax_type = $this->Majorselects->this_tax_type($tax_type_id);
                if ($tax_type && isset($tax_type[0]->tax_rate)) {
                    $tax_rate = floatval($tax_type[0]->tax_rate);
                }
                $item_tax = $item_subtotal * ($tax_rate / 100);
                $item_total = $item_subtotal + $item_tax;
                $sub_total += $item_subtotal;
                $tax_total += $item_tax;
                $buying_price = $this->db->where('item_id', $items[$x])->get('items')->row('buying_price');
                $order_items[] = array(
                    'transaction_type_id' => $order->transaction_type_id,
                    'org_id' => $_SESSION['orgid'],
                    'order_id' => $order_id,
                    'item_name' => $items[$x],
                    'description' => $descriptions[$x],
                    'qty' => $qty,
                    'tax_type_id' => $tax_type_id,
                    'tax_amount' => $item_tax,
                    'buying_price' => 0,
                    'unit_price' => $unit_price,
                    'total_amount' => $item_total,
                );
            }
            // Calculate discount
            $discount_amount = 0;
            if ($discount_type == 'percent') {
                $discount_amount = ($sub_total + $tax_total) * ($discount_val / 100);
            } else {
                $discount_amount = $discount_val;
            }
            $grand_total = $sub_total + $tax_total - $discount_amount;
            $total_paid = 0;
            if (isset($_POST['paid_amount'])) {
                for ($x = 0; $x < count($_POST['paid_amount']); $x++) {
                    if ((int)$_POST['paid_amount'][$x] > 0) {
                        $total_paid += $_POST['paid_amount'][$x];
                    }
                }
            }
            $balance = $grand_total - $total_paid;
            $form_data = array(
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => $_POST['status'],
                'lpo_number' => $_POST['lpo_number'],
                'reference' => null,
                'order_date' => $_POST['invoice_date'],
                'due_date' => $_POST['due_date'],
                'sub_total' => $sub_total,
                'tax_amount' => $tax_total,
                'discount_amount' => $discount_amount,
                'discount_type' => $discount_type,
                'discount_field' => $discount_val,
                'narrative' => $_POST['narrative'],
                'order_balance' => $balance,
            );
            if(count($order_items) > 0) {
                if($this->db->update('orders', $form_data, array('order_id' => $order_id))){
                    $this->db->delete('order_items', array('order_id' => $order_id));
                    $this->db->insert_batch('order_items', $order_items);
                    $redirect_link = site_url('receipts/list');
                    $total_paid = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');
                    $balance = $grand_total - $total_paid;
                    if($balance > 0) {
                        $this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11, 'order_balance' => $balance), array('order_id' => $order_id));
                        $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $order_id));
                        $redirect_link = site_url('receipts/profile/' . $this->encryptStringArray($order_id));
                    } else {
                        $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $order_id));
                        $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($order_id));
                    }
                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice successfully updated.</div>');
                    $resp = array('resp' => 1, 'message' => 'Invoice updated', 'code' => $code, 'whereto' => $redirect_link);
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }
        echo json_encode($resp);
    }
    
    public function update_rinvoice($code) {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();

        if(isset($_POST)) {
            $recurrent_month = null;
            if($_POST['frequency'] == 'Annually') {
                $recurrent_month = $_POST['recurrent_month'];
            }
            
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => $_POST['status'],
                'reference' => null,
                'recurrent_frequency' => $_POST['frequency'],
                'recurrent_day' => $_POST['recurrent_day'],
                'due_days' => $_POST['due_days'],
                'recurrent_month' => $recurrent_month,

                'sub_total' => $_POST['subtotal'],
                'tax_amount' => $_POST['taxtotal'],
                'discount_amount' => $_POST['totaldiscount'],
                'discount_type' => $_POST['discount_type'],
                'discount_field' => $_POST['discount_val'],
                'narrative' => $_POST['narrative'],
            );
            if(isset($_POST['item'])) {
                if($this->db->update('orders', $form_data, array('order_id' => $order_id))){

                    $this->db->delete('order_items', array('order_id' => $order_id));

                    $order_items = array();
                    for($x = 0; $x < count($_POST['item']); $x++) {
                        $buying_price = $this->db->where('item_id', $_POST['item'][$x])->get('items')->row('buying_price');
                        $order_items[] = array(
                            'transaction_type_id' => $order->transaction_type_id,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $order_id,
                            'item_id' => $_POST['item'][$x],
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => 0,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);


                    $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($order_id));
                    $message = 'Recurrent invoice template updated.';

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> '.$message.'</div>');
                    $resp = array('resp' => 1, 'message' => $message, 'code' => $code, 'whereto' => $redirect_link);

                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            // $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }

        echo json_encode($resp);
    }
    public function delete () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('orders', array('order_id' => $id))) {
            $this->db->delete('order_items', array('order_id' => $id));
            $resp = array('resp' => 1, 'message' => 'Invoice deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    // PAYMENTS START
    public function add_payment ($code) {
        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('invoice/profile/' . $code));
        }
        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();

        if(isset($_POST)) {
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'org_id' => $_SESSION['orgid'],
                'order_id' => $order_id,
                'payment_mode_id' => $_POST['payment_mode'],
                'payment_amount' => $_POST['amount_paying'],
                'reference' => $_POST['reference'],
                'payment_date' => $_POST['payment_date'],
                'due_date' => $_POST['due_date'],
                'paid_by' => $_POST['paid_by'],
                'narrative' => $_POST['narrative'],
            );
            if($this->db->insert('order_payments', $form_data)){

                $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');
                if($total_payment == $order->sub_total) {
                    // mark order as completed
                    $this->db->update('orders', array('status_id' => 1, 'transaction_type_id' => 1), array('order_id' => $order_id));
                    $this->db->update('order_items', array('transaction_type_id' => 1), array('order_id' => $order_id));

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice payment received and balance cleared.This Invoice has however been moved to Receipts with the Reference No <strong>'.$order->bill_no.'</strong>  </div>');
                    redirect(site_url('receipts/profile/' . $code));
                } else {
                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice payment received.</div>');
                    redirect(site_url('invoice/profile/' . $code));
                }
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('invoice/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('invoice/profile/' . $code));
        }
    }
    public function delete_payment () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $payment = $this->db->where('id', $id)->get('order_payments')->row();
        if($this->db->delete('order_payments', array('id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $this->db->update('orders', array('status_id' => 2), array('order_id' => $payment->order_id));
            $resp = array('resp' => 1, 'message' => 'Payment deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    public function get_payment () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $payment_modes = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
        $payment = $this->db->where('id', $id)->get('order_payments')->row();

        ?>
            <form class="form" action="<?= site_url('invoice/edit_payment/' . $code) ?>" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <label>Payment mode <i class="text-danger">*</i></label>
                        <select class="form-control" name="payment_mode" required>
                            <option value="">~Select payment mode~</option>
                            <?php
                            foreach ($payment_modes as $pm) {
                            ?>
                                <option value="<?= $pm->payment_mode_id ?>" <?=($pm->payment_mode_id == $payment->payment_mode_id) ? 'selected' : ''?> > <?= $pm->payment_mode_name ?> </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Amount receiving <i class="text-danger">*</i></label>
                        <input type="number" step="0.01" min="0" required class="form-control" value="<?= $payment->payment_amount?>" placeholder="enter paid amount" name="amount_paying">
                    </div>
                    <div class="col-md-6">
                        <label>Reference <small>(payment reference code)</small></label>
                        <input type="text" maxlength="30" minlength="2" class="form-control" placeholder="enter N/A if not available" name="reference" value="<?=$payment->reference?>">
                    </div>
                    <div class="col-md-6">
                        <label>Payment date  <i class="text-danger">*</i></label>
                        <input type="date" class="form-control" placeholder="enter date" name="payment_date" required value="<?=$payment->payment_date?>">
                    </div>
                    <div class="col-md-6">
                        <label>Due date <small><i>(especially cheques)</i></small></label>
                        <input type="date" class="form-control" placeholder="enter date" name="due_date" value="<?=$payment->due_date?>">
                    </div>
                    <div class="col-md-6">
                        <label>Paid by </label>
                        <input type="text" maxlength="20" minlength="2" class="form-control" placeholder="enter name of payer" name="paid_by" value="<?=$payment->paid_by?>">
                    </div>
                    <div class="col-md-12">
                        <label>Narrative </label>
                        <textarea class="form-control" name="narrative" placeholder="Write some description here..."><?=$payment->narrative?></textarea>
                    </div>

                    <div class="col-md-12">
                        <br />
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary float-end">Save</button>
                    </div>
                </div>
            </form>
        <?php
    }

    public function edit_payment ($code) {

        $id = $this->decryptStringArray($code, 2);
        $payment = $this->db->where('id', $id)->get('order_payments')->row();
        $order = $this->db->where('order_id', $payment->order_id)->get('orders')->row();

        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('invoice/profile/' . $this->encryptStringArray($payment->order_id)));
        }

        if(isset($_POST)) {
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'payment_mode_id' => $_POST['payment_mode'],
                'payment_amount' => $_POST['amount_paying'],
                'reference' => $_POST['reference'],
                'payment_date' => $_POST['payment_date'],
                'due_date' => $_POST['due_date'],
                'paid_by' => $_POST['paid_by'],
                'narrative' => $_POST['narrative'],
            );
            if($this->db->update('order_payments', $form_data, array('id' => $id))){

                $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $payment->order_id)->get('order_payments')->row('payment_amount');
                if($total_payment == $order->sub_total) {
                    // mark order as completed
                    $this->db->update('orders', array('status_id' => 1, 'transaction_type_id' => 1, 'order_balance' => 0), array('order_id' => $order->order_id));
                    $this->db->update('order_items', array('transaction_type_id' => 1), array('order_id' => $order->order_id));

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice payment received and balance cleared.This Invoice has however been moved to Receipts with the Reference No <strong>'.$order->bill_no.'</strong>  </div>');
                    redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
                } elseif($total_payment > $order->sub_total) {
                    // revert and tell notify that payments is in excess
                    $form_data = array(                
                        'payment_mode_id' => $payment->payment_mode,
                        'payment_amount' => $payment->payment_amount,
                        'reference' => $payment->reference,
                        'payment_date' => $payment->payment_date,
                        'due_date' => $payment->due_date,
                        'paid_by' => $payment->paid_by,
                        'narrative' => $payment->narrative,
                    );
                    $this->db->update('order_payments', $form_data, array('id' => $id));

                    $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Transaction undone because the balance is exceeded.</div>');
                    redirect(site_url('invoice/profile/' . $this->encryptStringArray($payment->order_id)));
                } elseif ($total_payment < $order->sub_total) {
                    $balance = $order->sub_total - $total_payment;
                    $this->db->update('orders', array('order_balance' => $balance), array('order_id' => $order->order_id));

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Payment updated. <strong>'.$order->bill_no.'</strong>  </div>');
                    redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
                }
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('invoice/profile/' . $this->encryptStringArray($payment->order_id)));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('invoice/profile/' . $this->encryptStringArray($payment->order_id)));
        }        
    }
    // PAYMENTS END

    public function send_email ($code) {

        $id = $this->decryptStringArray($code, 2);
        $order_id = $id;
        $payment = $this->db->where('id', $id)->get('order_payments')->row();

        $order = $this->invoice->this_invoice($order_id);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['invoice_header'] = $this->data['order'] = $order;
        $this->data['items'] = $this->invoice->invoice_items($order_id);
        $this->data['page'] = 'INVOICE';
        $this->data['page_type'] = 'email';

        if(isset($_POST)) {
            $subject = $_POST['subject'];
            $body = $_POST['body'];
            $to = $_POST['to'];
            $from = $_POST['from'];

            if($this->data['org']->default_invoice_template == 1)
                $html = $this->load->view('invoice/print', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 2)
                $html = $this->load->view('reports/template_one', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 3)
                $html = $this->load->view('reports/template_two', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 4)
                $html = $this->load->view('reports/template_three', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 5)
                $html = $this->load->view('reports/template_four', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 6)
                $html = $this->load->view('reports/template_five', $this->data, true);
            else
                $html = $this->load->view('invoice/print', $this->data, true);

            $this->pdf->createPDF($html, $order->bill_no, false);
    
            $attachment = 'assets/emails/' . $order->bill_no . '.pdf';
            if($this->Mailing->send_email2($to, $from, $subject, $body, $attachment)) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Email sent successfully!</div>');
                redirect(site_url('invoice/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later!</div>');
                redirect(site_url('invoice/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('invoice/profile/' . $code));
        }

    }

}