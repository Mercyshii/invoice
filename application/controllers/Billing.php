<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Billing extends MY_Controller {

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
            $this->load->model('Billing_Model', 'billing');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
            $active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
            if ($active==0 && isset($_SESSION['username'])) {
                redirect(site_url('Activation/home'));
            }
        }
    }
    
    public function dashboard () {
        #user profile
        $this->data['page'] = 'Billing';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['tax_types'] = $this->db->order_by('tax_type_name asc')->get('tax_types')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('billing/dashboard', $this->data);
        $this->load->view('inc/footer');
    }

    public function update_payment_mode () {
        if(isset($_POST)) {
            $from_data = array(
                "payment_phone" => $_POST['phone_number'],
                "card_number" => $_POST['card_number'],
                "card_expiry" => $_POST['card_expiry'],
                "card_cvv" => $_POST['card_cvv'],
                "default_payment_mode" => $_POST['default_paymentmode'],
            );
            if($this->db->update('entitys', $from_data, array('entity_id' => $_SESSION['userid']))) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Payment options updated successfully.</div>');
                redirect(site_url('billing/dashboard'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('billing/dashboard'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Action prohibited.</div>');
            redirect(site_url('billing/dashboard'));
        }
    }
}