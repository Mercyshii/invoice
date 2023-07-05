<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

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
            $this->load->model('Business_Model');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
            $active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
            if ($active==0 && isset($_SESSION['username'])) {
                redirect(site_url('Activation/home'));
            }
        }
    }
    
    // CATEGORIES START
    public function item_categories () {
        #user profile
        $this->data['page'] = 'Item Categories';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/categories', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_category() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'cat_name' => $_POST['category_name'],
            );
            if($this->db->insert('categories', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Category added successfully.</div>');
                redirect(site_url('settings/item_categories'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_categories'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_categories'));
        }
    }

    public function update_category($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'cat_name' => $_POST['category_name'],
            );
            if($this->db->update('categories', $form_data, array('cat_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Category updated successfully.</div>');
                redirect(site_url('settings/item_categories'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_categories'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_categories'));
        }
    }

    public function delete_category () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('categories', array('cat_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Category deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }
    // CATEGORIES END

    // UNITS START
    public function item_units () {
        #user profile
        $this->data['page'] = 'Item Units';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['units'] = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/units', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_unit() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'unit_name' => $_POST['unit_name'],
            );
            if($this->db->insert('units', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Unit added successfully.</div>');
                redirect(site_url('settings/item_units'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_units'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_units'));
        }
    }

    public function update_unit($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'unit_name' => $_POST['unit_name'],
            );
            if($this->db->update('units', $form_data, array('unit_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Unit updated successfully.</div>');
                redirect(site_url('settings/item_units'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_units'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_units'));
        }
    }

    public function delete_unit () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('units', array('unit_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Unit deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    // UNITS END

    // ITEMS START
    public function items () {
        #user profile
        $this->data['page'] = 'Items';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['units'] = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->result();
        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
        $this->data['items'] = $this->db->select('a.*, b.unit_name, c.cat_name')
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id','left')
                                        ->join('categories as c', 'a.category_id = c.cat_id','left')
                                        ->where('a.org_id', $_SESSION['orgid'])
                                        ->get()->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/items', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_item() {
        if(isset($_POST)) {
            // find if barcode exist
            $find = $this->db->where("org_id = '$_SESSION[orgid]' AND barcode = '$_POST[barcode]'")->get('items')->num_rows();
            if($find > 0) {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Rejected! Item with similar barcode exist.</div>');
                redirect(site_url('settings/items'));
            }
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'item_name' => $_POST['item_name'],
                'unit_id' => $_POST['unit'],
                'category_id' => $_POST['category'],
                'buying_price' => $_POST['buying_price'],
                'selling_price' => $_POST['selling_price'],
                'barcode' => $_POST['barcode'],
                'hscode' => $_POST['hscode'],
                'serial_number' => $_POST['serial_number'],
                'narrative' => $_POST['narrative'],
                'active' => $_POST['active'],
            );
            if($this->db->insert('items', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Item added successfully.</div>');
                redirect(site_url('settings/items'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/items'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/items'));
        }
    }

    public function update_item($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $find = $this->db->where("org_id = '$_SESSION[orgid]' AND barcode = '$_POST[barcode]' AND item_id <> $id ")->get('items')->num_rows();
            if($find > 0) {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Rejected! Item with similar barcode exist.</div>');
                redirect(site_url('settings/items'));
            }

            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'item_name' => $_POST['item_name'],
                'unit_id' => $_POST['unit'],
                'category_id' => $_POST['category'],
                'buying_price' => $_POST['buying_price'],
                'selling_price' => $_POST['selling_price'],
                'barcode' => $_POST['barcode'],
                'hscode' => $_POST['hscode'],
                'serial_number' => $_POST['serial_number'],
                'narrative' => $_POST['narrative'],
                'active' => $_POST['active'],
            );
            if($this->db->update('items', $form_data, array('item_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Item updated successfully.</div>');
                redirect(site_url('settings/items'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/items'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/items'));
        }
    }

    public function delete_item () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('items', array('item_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Item deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    // ITEMS END

    // PAYMENT MODE START
    public function payment_modes () {
        #user profile
        $this->data['page'] = 'Payment Modes';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['payment_modes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/payment_modes', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_payment_mode() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'payment_mode_name' => $_POST['payment_mode_name'],
            );
            if($this->db->insert('payment_modes', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Payment mode added successfully.</div>');
                redirect(site_url('settings/payment_modes'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/payment_modes'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/payment_modes'));
        }
    }

    public function update_payment_mode($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'payment_mode_name' => $_POST['payment_mode_name'],
            );
            if($this->db->update('payment_modes', $form_data, array('payment_mode_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Payment mode updated successfully.</div>');
                redirect(site_url('settings/payment_modes'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/payment_modes'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/payment_modes'));
        }
    }

    public function delete_payment_mode () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        // find if available in order payments
        $find = $this->db->where('payment_mode_id', $id)->get('order_payments')->num_rows();
        if($find > 0) {
            $resp = array('resp' => 0, 'message' => 'Failed! Some payments have been made using this payment mode. Delete/change the payments first before you delete this payment mode.');
        } else {
            if($this->db->delete('payment_modes', array('payment_mode_id' => $id, 'org_id' => $_SESSION['orgid']))) {
                $resp = array('resp' => 1, 'message' => 'Payment mode deleted');
            } else {
                $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
            }
        }
        echo json_encode($resp);
    }
    // PAYMENT MODE END
}