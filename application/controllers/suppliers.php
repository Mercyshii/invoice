<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends MY_Controller {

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
            $this->load->model('Majorselects');
            $this->load->model('Mailing');
            $this->load->model('Supplier_Model', 'supplier');
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }
    
    public function list () {
        $this->data['page'] = 'My Suppliers';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->data['suppliers'] = $this->db->select('a.*, b.name as country_name')
                                            ->from('suppliers as a')
                                            ->join('countries as b','a.country_id = b.country_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->get()->result();

        $this->data['countries'] = $this->db->get('countries')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('suppliers/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function profile ($id) {
        $this->data['page'] = 'Supplier Profile';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $supplier_id = $this->decryptStringArray($id);

        $this->data['dt'] = $this->db->select('a.*, b.name as country_name')
            ->from('suppliers as a')
            ->join('countries as b','a.country_id = b.country_id')
            ->where('a.supplier_id', $supplier_id)
            ->get()->row();

        // Fetch followups for this supplier
        $this->data['followups'] = $this->db
            ->where('supplier_id', $supplier_id)
            ->get('supplier_follow_ups')
            ->result();

        // Fetch transactions for this supplier (if used in the view)
        $this->data['transactions'] = $this->supplier->order_header($_SESSION['orgid'], $_SESSION['userid'], $supplier_id);

        $this->load->view('inc/header', $this->data);
        $this->load->view('suppliers/profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function add() {
        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('suppliers/list'));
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
            );
            if($this->db->insert('suppliers', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Supplier added successfully.</div>');
                redirect(site_url('suppliers/list'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('suppliers/list'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('suppliers/list'));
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
                'country_id' => $_POST['country'],
            );
            if($this->db->insert('suppliers', $form_data)){
                $insertID = $this->db->insert_id();
                $suppliers = $this->db->select('supplier_id, company_name, contact_person_name')->from('suppliers')->where('org_id', $_SESSION['orgid'])->get()->result();
                $supplier_list = '<label>Supplier/Company Name <i class="text-danger">*</i></label><select class="form-control single-select" name="supplier">';
                foreach($suppliers as $sp) {
                    $selected = null;
                    ($sp->supplier_id == $insertID) ? $selected = 'selected' : '';
                    $supplier_list .= '<option value="'.$sp->supplier_id.'" '.$selected.' > '.$sp->company_name .' ['. $sp->contact_person_name .'] </option>';
                }
                $supplier_list .= '</select>';

                $resp = array('resp' => 1, 'message' => 'Supplier registered', 'supplier_list' => $supplier_list);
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
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('suppliers/list'));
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
            );
            if($this->db->update('suppliers', $form_data, array('supplier_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Supplier updated successfully.</div>');
                redirect(site_url('suppliers/list'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('suppliers/list'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('suppliers/list'));
        }
    }

    public function delete() {
        header('Content-Type: application/json');
        
        if(!$this->license()) {
            echo json_encode(array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.'));
            return;
        }

        if(!isset($_POST['code'])) {
            echo json_encode(array('resp' => 0, 'message' => 'Invalid request parameters.'));
            return;
        }

        try {
            $code = $_POST['code'];
            $id = $this->decryptStringArray($code, 2);
            
            if(!$id) {
                echo json_encode(array('resp' => 0, 'message' => 'Invalid supplier ID.'));
                return;
            }

            if($this->db->delete('suppliers', array('supplier_id' => $id, 'org_id' => $_SESSION['orgid']))) {
                if($this->db->affected_rows() > 0) {
                    echo json_encode(array('resp' => 1, 'message' => 'Supplier deleted successfully.'));
                } else {
                    echo json_encode(array('resp' => 0, 'message' => 'Supplier not found or already deleted.'));
                }
            } else {
                echo json_encode(array('resp' => 0, 'message' => 'Database error occurred.'));
            }
        } catch (Exception $e) {
            log_message('error', 'Delete supplier error: ' . $e->getMessage());
            echo json_encode(array('resp' => 0, 'message' => 'An error occurred while deleting the supplier.'));
        }
    }

}