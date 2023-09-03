<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leads extends MY_Controller {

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
        $this->data['page'] = 'My Leads';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->data['leads'] = $this->db->select('a.*, b.name as country_name')
                                            ->from('clients as a')
                                            ->join('countries as b','a.country_id = b.country_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->where('a.is_lead', true)
                                            ->get()->result();

        $this->data['countries'] = $this->db->get('countries')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('leads/list', $this->data);
        $this->load->view('inc/footer');
    }

    public function profile ($id) {
        #user profile
        $this->data['page'] = 'Lead Profile';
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

    public function add_followup () {
        $resp = array('resp' => 0, 'message' => 'Action prohibited!');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        if(isset($_POST)) {
            if($_POST['option'] == 'add') {
                $client_id = $this->decryptStringArray($_POST['client_code']);
                $form_data = array(
                    'org_id' => $_SESSION['orgid'],
                    'user_id' => $_SESSION['userid'],
                    'client_id' => $client_id,
                    'followup_date' => $_POST['next_followup'],
                    'narrative' => trim($_POST['narrative'])
                );

                if($this->db->insert('follow_ups', $form_data)) {
                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> New follow up registered.</div>');
                    $resp = array('resp' => 1, 'message' => 'Success! Follow up registered');
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } elseif($_POST['option'] == 'update') {
                $resp = array('resp' => 0, 'message' => 'Action prohibited!');
                $id = $this->decryptStringArray($_POST['code']);
                $form_data = array(
                    'user_id' => $_SESSION['userid'],
                    'followup_date' => $_POST['next_followup'],
                    'narrative' => trim($_POST['narrative'])
                );

                if($this->db->update('follow_ups', $form_data, array('id' => $id))) {
                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Follow up updated.</div>');
                    $resp = array('resp' => 1, 'message' => 'Success! Follow up updated');
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            }
        }

        echo json_encode($resp);
    }
    public function get_followup () {
        $id = $this->decryptStringArray($_POST['code']);
        $dt = $this->db->where('id', $id)->get('follow_ups')->row();
        ?>
            <form id="followup_form" onsubmit="event.preventDefault(); submit_followup();">
                <input type="hidden" name="code" readonly required value="<?= $this->encryptStringArray($dt->id) ?>" />

                <div class="row">
                    <div class="col-12">
                        <p class="text-info">Update follow up details below <i class="las la-hand-point-down"></i></p>
                    </div>
                    <div class="col-12">
                        <label>Next Follow Up date<i class="text-danger">*</i></label>
                        <input type="date" name="next_followup" id="next_followup" value="<?=$dt->followup_date?>" class="form-control" required />
                    </div>
                    <div class="col-12 pt-3">
                        <label>Follow up description<i class="text-danger">*</i></label>
                        <textarea class="form-control" name="narrative" maxlength="300" id="narrative" placeholder="Write something here..."><?=$dt->narrative?></textarea>
                    </div>

                    <div class="col-md-12">
                        <br />
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="followup_submit_btn" class="btn btn-primary float-end">Submit</button>
                        <input type="hidden" name="option" readonly required value="update" />
                    </div>
                </div>
            </form>
        <?php
    }


    public function followup_delete () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('follow_ups', array('id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Follow up deleted.</div>');
            $resp = array('resp' => 1, 'message' => 'Follow up deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    public function add() {
        if(!$this->license()) {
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
                'is_lead' => true,
            );
            if($this->db->insert('clients', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Lead added successfully.</div>');
                redirect(site_url('leads/list'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('leads/list'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('leads/list'));
        }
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

    public function convert_to_client () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->update('clients', array('is_lead' => false), array('client_id' => $id))) {
            $resp = array('resp' => 1, 'message' => 'Lead converted to client.');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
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
        if($this->db->delete('clients', array('client_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Client deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

}