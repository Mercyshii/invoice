<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients extends MY_Controller {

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
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }
    
    public function list () {
        #user profile
        $this->data['page'] = 'Clients';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->select('a.*, b.name as country_name')
                                            ->from('clients as a')
                                            ->join('countries as b','a.country_id = b.country_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->get()->result();

        $this->data['countries'] = $this->db->get('countries')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('clients/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function add() {
        if(!$this->license()) {
            // $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            // echo json_encode($resp);
            // exit();
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('clients/list'));
        }

        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'contact_person_name' => $_POST['contact_person_name'],
                'contact_person_phone' => $_POST['contact_person_phone'],
                'contact_person_email' => $_POST['contact_person_email'],
                'company_name' => $_POST['company_name'],
                'company_phone' => $_POST['company_phone'],
                'company_email' => $_POST['company_email'],
                'zip_code' => $_POST['zip_code'],
                'city' => $_POST['city'],
                'address' => $_POST['address'],
                'country_id' => $_POST['country'],
                // 'active' => $_POST['active']
            );
            if($this->db->insert('clients', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Client added successfully.</div>');
                redirect(site_url('clients/list'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('clients/list'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('clients/list'));
        }
    }

    public function add2() {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'contact_person_name' => $_POST['contact_person_name'],
                'contact_person_phone' => $_POST['contact_person_phone'],
                'contact_person_email' => $_POST['contact_person_email'],
                'company_name' => $_POST['company_name'],
                'company_phone' => $_POST['company_phone'],
                'company_email' => $_POST['company_email'],
                'zip_code' => $_POST['zip_code'],
                'city' => $_POST['city'],
                'address' => $_POST['address'],
                'country_id' => $_POST['country']
            );
            if($this->db->insert('clients', $form_data)){
                $insertID = $this->db->insert_id();
                $customers = $this->db->select('client_id, company_name, contact_person_name')->from('clients')->where('org_id', $_SESSION['orgid'])->get()->result();
                $customer_list = '<label>Client/Company Name <i class="text-danger">*</i></label><select class="form-control single-select" name="client">';
                foreach($customers as $cl) {
                    $selected = null;
                    ($cl->client_id == $insertID) ? $selected = 'selected' : '';
                    $customer_list .= '<option value="'.$cl->client_id.'" '.$selected.' > '.$cl->company_name .' ['. $cl->contact_person_name .'] </option>';
                }
                $customer_list .= '</select>';

                $resp = array('resp' => 1, 'message' => 'Customer registered', 'customer_list' => $customer_list);
            } else {
                $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }

        echo json_encode($resp);
    }

    public function update($id) {
        if(!$this->license()) {
            // $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            // echo json_encode($resp);
            // exit();
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('clients/list'));
        }

        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'contact_person_name' => $_POST['contact_person_name'],
                'contact_person_phone' => $_POST['contact_person_phone'],
                'contact_person_email' => $_POST['contact_person_email'],
                'company_name' => $_POST['company_name'],
                'company_phone' => $_POST['company_phone'],
                'company_email' => $_POST['company_email'],
                'zip_code' => $_POST['zip_code'],
                'city' => $_POST['city'],
                'address' => $_POST['address'],
                'country_id' => $_POST['country'],
                // 'active' => $_POST['active']
            );
            if($this->db->update('clients', $form_data, array('client_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Category updated successfully.</div>');
                redirect(site_url('clients/list'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('clients/list'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('clients/list'));
        }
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
        if($this->db->delete('clients', array('client_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Client deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

}