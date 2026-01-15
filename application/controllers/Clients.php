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
            $this->load->model('Client_Model', 'client');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }
    
    public function list () {
        #user profile
        $this->data['page'] = 'My Clients';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->select('a.*, b.name as country_name')
                                            ->from('clients as a')
                                            ->join('countries as b','a.country_id = b.country_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->where('a.is_lead', false)
                                            ->get()->result();

        $this->data['countries'] = $this->db->get('countries')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('clients/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function profile ($id) {
        #user profile
        $this->data['page'] = 'Client Profile';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $client_id = $this->decryptStringArray($id);

        $this->data['dt'] = $this->db->select('a.*, b.name as country_name')
                                            ->from('clients as a')
                                            ->join('countries as b','a.country_id = b.country_id')
                                            ->where('a.client_id', $client_id)
                                            ->get()->row();

        $this->data['followups'] = $this->db
                                        ->where("user_id", $_SESSION['userid'])
                                        ->where("client_id", $client_id)
                                        ->get('follow_ups')->result();
        
        $this->data['transactions'] = $this->client->order_header($_SESSION['orgid'], $_SESSION['userid'], $client_id);
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('leads/profile', $this->data);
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
                'country_id' => $_POST['country'],
                'is_lead' => false,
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

    public function convert_to_lead () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->update('clients', array('is_lead' => true), array('client_id' => $id))) {
            $resp = array('resp' => 1, 'message' => 'Client converted back to lead.');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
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
                echo json_encode(array('resp' => 0, 'message' => 'Invalid client ID.'));
                return;
            }

            if($this->db->delete('clients', array('client_id' => $id, 'org_id' => $_SESSION['orgid']))) {
                if($this->db->affected_rows() > 0) {
                    echo json_encode(array('resp' => 1, 'message' => 'Client deleted successfully.'));
                } else {
                    echo json_encode(array('resp' => 0, 'message' => 'Client not found or already deleted.'));
                }
            } else {
                echo json_encode(array('resp' => 0, 'message' => 'Database error occurred.'));
            }
        } catch (Exception $e) {
            log_message('error', 'Delete client error: ' . $e->getMessage());
            echo json_encode(array('resp' => 0, 'message' => 'An error occurred while deleting the client.'));
        }
    }

    /**
     * AJAX endpoint to add a new client and return JSON
     */
    public function add_ajax() {
        if (!isset($_SESSION['orgid'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
            return;
        }
        $form_data = array(
            'org_id' => $_SESSION['orgid'],
            'contact_person_name' => $this->input->post('contact_person_name'),
            'contact_person_phone' => $this->input->post('contact_person_phone'),
            'contact_person_email' => $this->input->post('contact_person_email'),
            'company_name' => $this->input->post('company_name'),
            // Add more fields as needed
        );
        if ($this->db->insert('clients', $form_data)) {
            $client_id = $this->db->insert_id();
            $client_text = $form_data['company_name'] . ' [' . $form_data['contact_person_name'] . ']';
            echo json_encode([
                'success' => true,
                'client_id' => $client_id,
                'client_text' => $client_text
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add client.']);
        }
    }

}