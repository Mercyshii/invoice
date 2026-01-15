<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase extends MY_Controller {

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
            $this->load->model('Purchase_Model', 'po');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
        $this->load->library('pdf');
    }
    
    public function new () {
        #user profile
        $this->data['page'] = 'New Purchase Order';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['suppliers'] = $this->db->where('org_id', $_SESSION['orgid'])->get('suppliers')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['countries'] = $this->db->get('countries')->result();
        // Generate PO reference (fallback if method not available)
        if (method_exists($this->po, 'generate_order_reference')) {
            $this->data['reference'] = $this->po->generate_order_reference();
        } else {
            $this->data['reference'] = 'PO/' . date('ymd') . '/' . rand(100,999);
        }
        $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $currency_code = 'USD'; // fallback

        if ($org && isset($org->currency_id)) {
            $currency = $this->db->where('currency_id', $org->currency_id)->get('currencies')->row();
            if ($currency && isset($currency->currency_code)) {
                $currency_code = $currency->currency_code;
            }
        }
        $this->data['currency_code'] = $currency_code;

        $this->load->view('inc/header', $this->data);
        $this->load->view('purchase/new', $this->data);
        $this->load->view('inc/footer');
    }
    public function list () {
        #user profile
        $this->data['page'] = 'Purchase Orders';
        $this->session->set_userdata('referred_from', current_url());
        $this->data['table'] = true;
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('purchase/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function all_pos()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->po->get_purchase_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                '<a href="'.site_url('purchase/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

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
                            <a class="dropdown-item" href="'.site_url('purchase/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('purchase/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_purchase("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->po->purchase_count(),
            "recordsFiltered" => $this->po->count_purchase_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    
    public function profile ($code) {
        #user profile
        $this->data['page'] = 'Purchase order profile';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['purchase_header'] = $this->po->this_purchase($order_id);
        $this->data['payment_modes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('purchase/profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['purchase_header'] = $this->po->this_purchase($order_id);
        $this->data['items'] = $this->po->purchase_items($order_id);
        $this->data['page'] = 'Purchase Order ';
            
        $this->data['order'] = $this->data['purchase_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('purchase/print', $this->data);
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
            $this->load->view('purchase/print', $this->data);
    }

    public function send_email ($code) {

        $id = $this->decryptStringArray($code, 2);
        $order_id = $id;
        $payment = $this->db->where('id', $id)->get('order_payments')->row();

        $order = $this->po->this_purchase($order_id);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['purchase_header'] = $order;
        $this->data['items'] = $this->po->purchase_items($order_id);
        $this->data['order'] = $this->data['purchase_header'];
        $this->data['page'] = 'Purchase Order ';
        $this->data['page_type'] = 'email';

        if(isset($_POST)) {
            $subject = $_POST['subject'];
            $body = $_POST['body'];
            $to = $_POST['to'];
            $from = $_POST['from'];

            if($this->data['org']->default_invoice_template == 1)
                $html = $this->load->view('purchase/print', $this->data, true);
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
                $html = $this->load->view('purchase/print', $this->data, true);

            $this->pdf->createPDF($html, $order->bill_no, false);
    
            $attachment = 'assets/emails/' . $order->bill_no . '.pdf';
            if($this->Mailing->send_email2($to, $from, $subject, $body, $attachment)) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Email sent successfully!</div>');
                redirect(site_url('purchase/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later!</div>');
                redirect(site_url('purchase/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('purchase/profile/' . $code));
        }

    }

    
    public function thermal_print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['purchase_header'] = $this->po->this_purchase($order_id);
        $this->data['page'] = 'Purchase Order ' . $this->data['purchase_header']->bill_no;
       
        $this->load->view('purchase/print_thermal', $this->data);
    }

    public function edit ($code) {
        #user profile
        $this->data['page'] = 'Edit purchase order';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['purchase_header'] = $this->po->this_purchase($order_id);
        $this->data['suppliers'] = $this->db->where('org_id', $_SESSION['orgid'])->get('suppliers')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['statuses'] = $this->db->where('status_id > 1')->get('status')->result();
        $this->data['countries'] = $this->db->get('countries')->result();
        // Generate PO reference (fallback if method not available)
        if (method_exists($this->po, 'generate_order_reference')) {
            $this->data['reference'] = $this->po->generate_order_reference();
        } else {
            $this->data['reference'] = 'PO/' . date('ymd') . '/' . rand(100,999);
        }
        $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $currency_code = 'USD'; // fallback

        if ($org && isset($org->currency_id)) {
            $currency = $this->db->where('currency_id', $org->currency_id)->get('currencies')->row();
            if ($currency && isset($currency->currency_code)) {
                $currency_code = $currency->currency_code;
            }
        }
        $this->data['currency_code'] = $currency_code;

        $this->load->view('inc/header', $this->data);
        $this->load->view('purchase/edit', $this->data);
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
            // Backend calculation of totals
            $items = isset($_POST['item']) ? $_POST['item'] : [];
            $qtys = isset($_POST['qty']) ? $_POST['qty'] : [];
            $unit_prices = isset($_POST['unit_price']) ? $_POST['unit_price'] : [];
            $tax_types = isset($_POST['tax_type']) ? $_POST['tax_type'] : [];
            $descriptions = isset($_POST['description']) ? $_POST['description'] : [];

            $sub_total = 0;
            $tax_total = 0;
            $order_items = array();

            for($x = 0; $x < count($items); $x++) {
                $qty = floatval($qtys[$x]);
                $unit_price = floatval($unit_prices[$x]);
                $tax_type_id = $tax_types[$x];
                $description = isset($descriptions[$x]) ? $descriptions[$x] : '';

                // Fetch tax rate from DB
                $tax_type_row = $this->db->where('tax_type_id', $tax_type_id)->get('tax_types')->row();
                $tax_rate = $tax_type_row ? floatval($tax_type_row->tax_rate) : 0;

                $item_subtotal = $qty * $unit_price;
                $item_tax = $item_subtotal * ($tax_rate / 100);
                $item_total = $item_subtotal + $item_tax;

                $sub_total += $item_subtotal;
                $tax_total += $item_tax;

                $order_items[] = array(
                    'transaction_type_id' => 2,
                    'org_id' => $_SESSION['orgid'],
                    'order_id' => null, // to be set after order insert
                    'item_name' => $items[$x],
                    'description' => $description,
                    'qty' => $qty,
                    'tax_type_id' => $tax_type_id,
                    'tax_amount' => $item_tax,
                    'unit_price' => $unit_price,
                    'total_amount' => $item_total,
                );
            }

            $form_data = array(                
                'org_id' => $_SESSION['orgid'],
                'transaction_type_id' => 2,
                'user_id' => $_SESSION['userid'],
                'supplier_id' => $_POST['supplier'], // changed from client_id
                'status_id' => 3,
                'bill_no' => $_POST['purchase_number'],
                'reference' => null,
                'order_date' => $_POST['purchase_date'],
                'due_date' => $_POST['purchase_date'],
                'lpo_number' => $_POST['quote_number'],
                'sub_total' => $sub_total,
                'tax_amount' => $tax_total,
                'order_balance' => $sub_total,
                'narrative' => $_POST['narrative'],
            );
            if(count($order_items) > 0) {
                if($this->db->insert('orders', $form_data)){
                    $insert_id = $this->db->insert_id();
                    $code = $this->encryptStringArray($insert_id);

                    // Set order_id for each item
                    foreach ($order_items as &$oi) {
                        $oi['order_id'] = $insert_id;
                    }
                    unset($oi);

                    $this->db->insert_batch('order_items', $order_items);

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Purchase order successfully created.</div>');
                    $resp = array('resp' => 1, 'message' => 'Purchase order created', 'code' => $code);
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

    public function update_purchase($code) {

        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();

        if(isset($_POST)) {
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'supplier_id' => $_POST['supplier'], // changed from client_id
                'status_id' => $_POST['status'],
                'lpo_number' => $_POST['quote_number'],
                'reference' => null,
                'order_date' => $_POST['purchase_date'],
                'due_date' => $_POST['purchase_date'],
                'currency_id' => $_POST['currency'],

                'sub_total' => $_POST['subtotal'],
                'tax_amount' => $_POST['taxtotal'],
                // 'discount_amount' => $_POST['totaldiscount'],
                // 'discount_type' => $_POST['discount_type'],
                // 'discount_field' => $_POST['discount_val'],
                'narrative' => $_POST['narrative'],
            );
            if(isset($_POST['item'])) {
                if($this->db->update('orders', $form_data, array('order_id' => $order_id))){

                    $this->db->delete('order_items', array('order_id' => $order_id));

                    $order_items = array();
                    for($x = 0; $x < count($_POST['item']); $x++) {
                        $order_items[] = array(
                            'transaction_type_id' => $order->transaction_type_id,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $order_id,
                            'item_name' => $_POST['item'][$x],
                            'description' => isset($_POST['description'][$x]) ? $_POST['description'][$x] : '',
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);

                    $redirect_link = site_url('purchase/list');
                    $total_paid = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');
                    $grand_total = $_POST['subtotal'] + $_POST['taxtotal'] - (isset($_POST['totaldiscount']) ? $_POST['totaldiscount'] : 0);
                    $balance = $grand_total - $total_paid;
                    // Only update status_id if payment logic requires it, otherwise keep the user's selection
                    if($balance > 0) {
                        $this->db->update('orders', array('order_balance' => $balance), array('order_id' => $order_id));
                        $redirect_link = site_url('purchase/profile/' . $this->encryptStringArray($order_id));
                    } else {
                        $this->db->update('orders', array('order_balance' => 0), array('order_id' => $order_id));
                        $redirect_link = site_url('purchase/profile/' . $this->encryptStringArray($order_id));
                    }

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> PO successfully updated.</div>');
                    $resp = array('resp' => 1, 'message' => 'PO updated', 'code' => $code, 'whereto' => $redirect_link);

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
            $resp = array('resp' => 1, 'message' => 'PO deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }

    // PAYMENTS START
    public function add_payment ($code) {
        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('purchase/profile/' . $code));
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
                $grand_total = $order->sub_total + $order->tax_amount - (isset($order->discount_amount) ? $order->discount_amount : 0);
                $balance = $grand_total - $total_payment;
                if(abs($balance) < 0.01) {
                    $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $order_id));
                } else {
                    $this->db->update('orders', array('order_balance' => $balance), array('order_id' => $order_id));
                }
                $this->db->update('order_items', array('transaction_type_id' => 1), array('order_id' => $order_id));

                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> purchase payment received.</div>');
                redirect(site_url('purchase/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('purchase/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('purchase/profile/' . $code));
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
            $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $payment->order_id)->get('order_payments')->row('payment_amount');
            $order = $this->db->where('order_id', $payment->order_id)->get('orders')->row();
            $grand_total = $order->sub_total + $order->tax_amount - (isset($order->discount_amount) ? $order->discount_amount : 0);
            $balance = $grand_total - $total_payment;
            if(abs($balance) < 0.01) {
                $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $payment->order_id));
            } else {
                $this->db->update('orders', array('status_id' => 2, 'order_balance' => $balance), array('order_id' => $payment->order_id));
            }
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
            <form class="form" action="<?= site_url('purchase/edit_payment/' . $code) ?>" method="post">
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
                        <label>Amount paying <i class="text-danger">*</i></label>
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
            redirect(site_url('purchase/profile/' . $this->encryptStringArray($payment->order_id)));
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
                $grand_total = $order->sub_total + $order->tax_amount - (isset($order->discount_amount) ? $order->discount_amount : 0);
                $balance = $grand_total - $total_payment;
                if(abs($balance) < 0.01) {
                    $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $payment->order_id));
                } elseif($total_payment > $grand_total) {
                    // revert and notify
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
                    redirect(site_url('purchase/profile/' . $this->encryptStringArray($payment->order_id)));
                } elseif ($total_payment < $grand_total) {
                    $balance = $grand_total - $total_payment;
                    $this->db->update('orders', array('order_balance' => $balance), array('order_id' => $order->order_id));
                }
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Purchase payment updated.</div>');
                redirect(site_url('purchase/profile/' . $this->encryptStringArray($payment->order_id)));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('purchase/profile/' . $this->encryptStringArray($payment->order_id)));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('purchase/profile/' . $this->encryptStringArray($payment->order_id)));
        }
        
    }
    // PAYMENTS END

    public function calculate_totals() {
        $items = isset($_POST['item']) ? $_POST['item'] : [];
        $qtys = isset($_POST['qty']) ? $_POST['qty'] : [];
        $unit_price = isset($_POST['unit_price']) ? $_POST['unit_price'] : [];
        $tax_types = isset($_POST['tax_type']) ? $_POST['tax_type'] : [];

        $sub_total = 0;
        $tax_total = 0;
        $grand_total = 0;
        $item_results = [];

        for($x = 0; $x < count($items); $x++) {
            $qty = floatval($qtys[$x]);
            $unit_price_val = floatval($unit_price[$x]);
            $tax_type_id = $tax_types[$x];

            // Fetch tax rate from DB
            $tax_type_row = $this->db->where('tax_type_id', $tax_type_id)->get('tax_types')->row();
            $tax_rate = $tax_type_row ? floatval($tax_type_row->tax_rate) : 0;
            if ($tax_rate != 0 && $tax_rate != 16) $tax_rate = 0; // Only allow 0 or 16

            $item_subtotal = $qty * $unit_price_val;
            $item_tax = $item_subtotal * ($tax_rate / 100);
            $item_total = $item_subtotal + $item_tax;

            $sub_total += $item_subtotal;
            $tax_total += $item_tax;

            $item_results[] = [
                'subtotal' => round($item_subtotal, 2),
                'tax' => round($item_tax, 2),
                'total' => round($item_total, 2),
                'tax_rate' => $tax_rate
            ];
        }
        $grand_total = $sub_total + $tax_total;
        echo json_encode([
            'subtotal' => round($sub_total, 2),
            'tax' => round($tax_total, 2),
            'grandtotal' => round($grand_total, 2),
            'items' => $item_results
        ]);
        exit();
    }

}