<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation extends MY_Controller {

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
            $this->load->model('Quotation_Model', 'quote');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
        $this->load->library('pdf');
    }
    
    public function new () {
        #user profile
        $this->data['page'] = 'New Quotation';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('quotation/new', $this->data);
        $this->load->view('inc/footer');
    }

    public function list () {
        #user profile
        $this->data['page'] = 'Quotations';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('quotation/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function all_quotes()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        // $sales = $this->Business_Model->sales();
        $sales = $this->quote->get_quotes_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                '<a href="'.site_url('quotation/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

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
                            <a class="dropdown-item" href="'.site_url('quotation/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('quotation/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item" href="#!" onclick=convert_to_invoice("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-check-circle"></i> Convert to Invoice</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_quote("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->quote->quotes_count(),
            "recordsFiltered" => $this->quote->count_quotes_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    
    public function profile ($code) {
        #user profile
        $this->data['page'] = 'Quote profile';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['quote_header'] = $this->quote->this_quote($order_id);
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('quotation/profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['quote_header'] = $this->quote->this_quote($order_id);
        $this->data['items'] = $this->quote->quote_items($order_id);
        $this->data['page'] = 'QUOTE';
       
        $this->data['order'] = $this->data['quote_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('quotation/print', $this->data);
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
            $this->load->view('quotation/print', $this->data);
    }

     public function send_email ($code) {

       /* $id = $this->decryptStringArray($code, 2);
        $order_id = $id;
        $payment = $this->db->where('id', $id)->get('order_payments')->row();  */
      
        $order_id = $this->decryptStringArray($code);

        $order = $this->quote->this_quote($order_id);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['quote_header'] = $this->data['order'] = $order;
        $this->data['items'] = $this->quote->quote_items($order_id);
        $this->data['page'] = 'QUOTE';
        $this->data['page_type'] = 'email';

        if(isset($_POST)) {
            $subject = $_POST['subject'];
            $body = $_POST['body'];
            $to = $_POST['to'];
            $from = $_POST['from'];

            if($this->data['org']->default_invoice_template == 1)
                $html = $this->load->view('quotation/print', $this->data, true);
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
                $html = $this->load->view('quotation/print', $this->data, true);

            $this->pdf->createPDF($html, $order->bill_no, false);
    
            $attachment = 'assets/emails/' . $order->bill_no . '.pdf';
            if($this->Mailing->send_email2($to, $from, $subject, $body, $attachment)) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Email sent successfully!</div>');
                redirect(site_url('quotation/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later!</div>');
                redirect(site_url('quotation/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('quotation/profile/' . $code));
        }

    }


    public function edit ($code) {
        #user profile
        $this->data['page'] = 'Edit Quote';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);
        if (!$order_id || !is_numeric($order_id)) {
            show_error('Invalid or expired link. Please try again from the quotations list.', 400);
            return;
        }
        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['quote_header'] = $this->quote->this_quote($order_id);
        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['statuses'] = $this->db->where('status_id > 1')->get('status')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('quotation/edit', $this->data);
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
            $form_data = array(                
                'org_id' => $_SESSION['orgid'],
                'transaction_type_id' => 10,
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => 3,
                'bill_no' => $_POST['invoice_number'],
                'reference' => null,
                'order_date' => $_POST['quotation_date'],
                'due_date' => $_POST['due_date'],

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
                        $item_name = trim($_POST['item'][$x]);
                        $item = $this->db->where('item_name', $item_name)->where('org_id', $_SESSION['orgid'])->get('items')->row();
                        if (!$item) {
                            $this->db->insert('items', [
                                'item_name' => $item_name,
                                'org_id' => $_SESSION['orgid'],
                                'active' => 1
                            ]);
                            $item_id = $this->db->insert_id();
                        } else {
                            $item_id = $item->item_id;
                        }
                        $order_items[] = array(
                            'transaction_type_id' => 10,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $insert_id,
                            'item_name' => $item_name,
                            'description' => $_POST['description'][$x],
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => 0,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                     $this->db->insert_batch('order_items', $order_items);

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully created.</div>');
                    $resp = array('resp' => 1, 'message' => 'Quotation created', 'code' => $code, 'whereto' => site_url('quotation/profile/' . $code));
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

    public function update_quote($code) {

        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        $order_id = $this->decryptStringArray($code);

        $convert_quote = $_POST['convert_quote'];
        $status = $_POST['status'];
        $transaction_type_id = 10;
        if($convert_quote == 'yes' || $status == 1) {
            $transaction_type_id = 11;
        }

        if(isset($_POST)) {
            $form_data = array(                
                'transaction_type_id' => $transaction_type_id,
                'user_id' => $_SESSION['userid'],
                'client_id' => $_POST['client'],
                'status_id' => $status,
                'lpo_number' => $_POST['lpo_number'],
                'reference' => null,
                'order_date' => $_POST['quotation_date'],
                'due_date' => $_POST['due_date'],
                'currency_id' => $_POST['currency'],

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
                        $item_name = trim($_POST['item'][$x]);
                        $item = $this->db->where('item_name', $item_name)->where('org_id', $_SESSION['orgid'])->get('items')->row();
                        if (!$item) {
                            $this->db->insert('items', [
                                'item_name' => $item_name,
                                'org_id' => $_SESSION['orgid'],
                                'active' => 1
                            ]);
                            $item_id = $this->db->insert_id();
                        } else {
                            $item_id = $item->item_id;
                        }
                        $order_items[] = array(
                            'transaction_type_id' => $transaction_type_id,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $order_id,
                            'item_name' => $item_name,
                            'description' => $_POST['description'][$x],
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => 0,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);

                    if ($convert_quote == 'yes') {
                        $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully converted to Invoice.</div>');
                        $resp = array('resp' => 1, 'message' => 'Quote converted to Invoice', 'code' => $code, 'whereto' => site_url('invoice/profile/' . $code));
                    } else {
                        $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully updated.</div>');
                        $resp = array('resp' => 1, 'message' => 'Quote updated', 'code' => $code, 'whereto' => site_url('quotation/profile/' . $code));
                    }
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
            $resp = array('resp' => 1, 'message' => 'Quote deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }

    public function convert_to_invoice () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            if ($this->input->is_ajax_request()) {
                echo json_encode($resp);
            } else {
                $this->session->set_flashdata('alert', $resp['message']);
                redirect('quotation/profile/' . $this->input->post('code'));
            }
            exit();
        }
        
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $order = $this->db->where('order_id', $id)->get('orders')->row();

        if($this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11), array('order_id' => $id))) {
            $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $id));
            $resp = array('resp' => 1, 'message' => 'Quote converted to Invoice');
            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully converted to Invoice.</div>');
            // Redirect to invoice profile if not AJAX
            if ($this->input->is_ajax_request()) {
                echo json_encode($resp);
            } else {
                redirect('invoice/profile/' . $code);
            }
            return;
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
            if ($this->input->is_ajax_request()) {
                echo json_encode($resp);
            } else {
                $this->session->set_flashdata('alert', $resp['message']);
                redirect('quotation/profile/' . $code);
            }
        }
    }

    public function delete_item() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        $item_id = $this->input->post('item_id');
        if ($item_id && $this->db->delete('order_items', array('id' => $item_id))) {
            $resp = array('resp' => 1, 'message' => 'Item deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
        }
        echo json_encode($resp);
    }

    public function calculate_totals() {
        $items = $this->input->post('item');
        $qtys = $this->input->post('qty');
        $unit_prices = $this->input->post('unit_price');
        $tax_types = $this->input->post('tax_type');
        $discount_type = $this->input->post('discount_type');
        $discount_val = floatval($this->input->post('discount_val'));
        $sub_total = 0;
        $tax_total = 0;
        $CI = &get_instance();
        for ($x = 0; $x < count($items); $x++) {
            $qty = floatval($qtys[$x]);
            $unit_price = floatval($unit_prices[$x]);
            $tax_type_id = $tax_types[$x];
            $item_subtotal = $qty * $unit_price;
            $tax_rate = 0;
            $tax_type = $CI->Majorselects->this_tax_type($tax_type_id);
            if ($tax_type && isset($tax_type[0]->tax_rate)) {
                $tax_rate = floatval($tax_type[0]->tax_rate);
            }
            $item_tax = $item_subtotal * ($tax_rate / 100);
            $sub_total += $item_subtotal;
            $tax_total += $item_tax;
        }
        $discount_amount = 0;
        if ($discount_type == 'percent') {
            $discount_amount = ($sub_total + $tax_total) * ($discount_val / 100);
        } else {
            $discount_amount = $discount_val;
        }
        $grand_total = $sub_total + $tax_total - $discount_amount;
        echo json_encode([
            'sub_total' => $sub_total,
            'tax_total' => $tax_total,
            'discount_amount' => $discount_amount,
            'grand_total' => $grand_total
        ]);
        exit();
    }

}