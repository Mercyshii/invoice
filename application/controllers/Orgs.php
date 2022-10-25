<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orgs extends MY_Controller {

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        $this->role = $_SESSION['userrole'];
        $this->username = $this->session->userdata('username');
        if( !isset($_SESSION['userrole']) || !isset($_SESSION['username']) ){
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        }
        else{
            #echo "Success";
            $this->load->model('Organization');
            $this->load->model('Majorselects');
            $this->load->model('Inserts');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }


    /*** Start Index ***/
    public function index() {
        $this->data['page'] = 'Organization';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['org'] = $this->Organization->org();        
        $this->data['countries'] = $this->Majorselects->all_countries();
        $this->data['currencies'] = $this->Majorselects->all_currencies();

        if($_SESSION['superuser'] == 1) {
            #super admin
            $this->load->view('inc/admin_header', $this->data);
            $this->load->view('admin/organizations/all_orgs', $this->data);
            $this->load->view('inc/footer');
        }

    }
    /*** End Index ***/

    public function change_logo () {
        // change logo
        $old_logo = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row('logo');
        // delete logo file
        unlink('./assets/'.$old_logo);
        
        $file = $_FILES["logo"]["name"];      #get the file name

        $config['upload_path']   = './assets/';
        $config['allowed_types'] = 'jpg|png';
        $config['max_size']      = 400;
        $config['max_width']     = 400;
        $config['max_height']    = 400;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);


        if ( ! $this->upload->do_upload('logo'))  {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">'.$this->upload->display_errors().'</div>');
            redirect(site_url('orgs/index'));
        }
        else {
            $upload_data     =   $this->upload->data();      #returns upload data
            $attachmentName  =   $upload_data['file_name'];  #get the file name
            $attachmentPath  =   $upload_data['full_path'];  #get the full path of the uploaded file
        }

        $form_data = array( "logo" => $attachmentName );
        $condition = array("org_id" => $_SESSION['orgid'] );

        if($this->db->update('orgs', $form_data, $condition)){
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Logo Changed Successfully.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('orgs/index'));
        }
        else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later.</div>');
            redirect(site_url('orgs/index'));
        }
    }
    
    public function change_item_default_image () {
        // change logo
        $old_item_image = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row('item_image');
        // delete logo file
        unlink('./assets/images/items/'.$old_item_image);
        
        $file = $_FILES["item_image"]["name"];      #get the file name

        $new_name  = 'default.png';

        $config['upload_path']   = './assets/images/items/';
        $config['allowed_types'] = 'jpg|png';
        $config['max_size']      = 400;
        $config['max_width']     = 400;
        $config['max_height']    = 400;        
        $config['file_name']     = $new_name;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);


        if ( ! $this->upload->do_upload('item_image'))  {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">'.$this->upload->display_errors().'</div>');
            redirect(site_url('orgs/index'));
        }
        else {
            $upload_data     =   $this->upload->data();      #returns upload data
            $attachmentName  =   $upload_data['file_name'];  #get the file name
            $attachmentPath  =   $upload_data['full_path'];  #get the full path of the uploaded file
        }

        $form_data = array( "item_image" => $attachmentName );
        $condition = array("org_id" => $_SESSION['orgid'] );

        if($this->db->update('orgs', $form_data, $condition)){
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Logo Changed Successfully.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('orgs/index'));
        }
        else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later.</div>');
            redirect(site_url('orgs/index'));
        }
    }


}