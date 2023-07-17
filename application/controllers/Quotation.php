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
        $this->session->set_userdata('referred_from', current_url());

        $this->data['orders'] = $this->quote->quote_header($_SESSION['orgid']);

        $this->data['countries'] = $this->db->get('countries')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('quotation/list', $this->data);
        $this->load->view('inc/footer');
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
        $this->data['page'] = 'Quote ' . $this->data['quote_header']->bill_no;
       
        $this->load->view('quotation/print', $this->data);
    }

    public function edit ($code) {
        #user profile
        $this->data['page'] = 'Edit Quote';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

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
                        $buying_price = $this->db->where('item_id', $_POST['item'][$x])->get('items')->row('buying_price');
                        $order_items[] = array(
                            'transaction_type_id' => 10,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $insert_id,
                            'item_id' => $_POST['item'][$x],
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => $buying_price,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully created.</div>');
                    $resp = array('resp' => 1, 'message' => 'Quotation created', 'code' => $code);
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
                        $buying_price = $this->db->where('item_id', $_POST['item'][$x])->get('items')->row('buying_price');
                        $order_items[] = array(
                            'transaction_type_id' => $transaction_type_id,
                            'org_id' => $_SESSION['orgid'],
                            'order_id' => $order_id,
                            'item_id' => $_POST['item'][$x],
                            'qty' => $_POST['qty'][$x],
                            'tax_type_id' => $_POST['tax_type'][$x],
                            'tax_amount' => $_POST['tax_rate'][$x],
                            'buying_price' => $buying_price,
                            'unit_price' => $_POST['unit_price'][$x],
                            'total_amount' => $_POST['sub_total'][$x],
                        );
                    }

                    $this->db->insert_batch('order_items', $order_items);

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Quote successfully updated.</div>');
                    $resp = array('resp' => 1, 'message' => 'Quote updated', 'code' => $code);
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
            echo json_encode($resp);
            exit();
        }
        
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $order = $this->db->where('order_id', $id)->get('orders')->row();

        if($this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11), array('order_id' => $id))) {
            $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $id));

            $resp = array('resp' => 1, 'message' => 'Quote converted to Invoice');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }

}