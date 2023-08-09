<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email extends MY_Controller
{
    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();
        
        $this->load->model('Majorselects');
        $this->load->model('Users_Model');

        $this->load->model('Majorselects');
        $this->load->model('Mailing');

        $this->load->library('csvimport'); //old method to import
        $this->load->library('excel'); //new method to import

        if( isset($_SESSION['userrole']) || isset($_SESSION['username']) ){
            $this->role = $_SESSION['userrole'];
            $this->username = $this->session->userdata('username');
            $this->data['active_user'] = $this->Majorselects->get_user();
        }        
    }

    public function tuma () {
        $emails = $this->db->where("emailed", 0)->limit(30)->get('sys_emailed')->result();
        // echo count($emails);
        $inarray = '(';
        if(count($emails) > 0) {
            foreach($emails as $dt) {
                // if($this->Mailing->send_email($dt->email_recipient, $dt->email_subject, $dt->email_body)) {
                if($this->Mailing->send_email('omondireaggan@gmail.com', $dt->email_subject, $dt->email_body)) {
                    $inarray .= $dt->sys_emailed_id.',';
                }
            }
        }
        
        $inarray .= '0)';
        $this->db->query("UPDATE sys_emailed SET emailed = 1 WHERE sys_emailed_id IN $inarray ");
        echo $this->db->last_query();
        echo $inarray;
    }

    public function tuma_marketing () {
        // $emails = $this->db->where('emailed', 2)->limit(20)->get('sys_emailed')->result();
        $emails = $this->db->where('email_recipient', 'reagan.rejianto@gmail.com')->limit(20)->get('sys_emailed')->result();
        // echo count($emails);
        $inarray = '(';
        foreach($emails as $dt) {
            // if($this->Mailing->send_email_bulk($dt->email_recipient, $dt->email_subject, $dt->email_body)) {
            if($this->Mailing->send_email($dt->email_recipient, $dt->email_subject, $dt->email_body)) {
                $inarray .= $dt->sys_emailed_id.',';
            }
        }
        $inarray .= '0)';
        $this->db->query("UPDATE sys_emailed SET emailed = 1 WHERE sys_emailed_id IN $inarray ");
        echo $this->db->last_query();
    }

    public function test_marketing () {
        if($this->Mailing->send_email('omondireaggan@gmail.com', 'Test Market', 'Hello world')) {
        // if($this->Mailing->send_email_bulk('omondireaggan@gmail.com', 'Test Market', 'Hello world')) {
            echo 'Sent';
        } else {
            echo 'False';
        }
    }
    
    public function bulk_email () {
        // $this->permission_check('property_view');
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Bulk Email';

        // $this->data['properties'] = $this->property->all_properties();

        $this->load->view('portal/inc/admin_header', $this->data);
        $this->load->view('portal/email/bulk_email', $this->data);
        $this->load->view('portal/inc/footer');
    }

    public function send_bulk_email () {
        $email_data = array();
        $file = $_FILES["email_list"]["tmp_name"];
        if(isset($file) || $file != null || $file != '') {
            #do the upload
            $config['upload_path']   = './assets/uploads/';
            $config['allowed_types'] = 'csv|CSV|xls|XLS|xlsx|XLSX';

            $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $code = substr(str_shuffle($permitted_chars), 0, 10);

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ( ! $this->upload->do_upload('email_list'))  {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger"> '.$this->upload->display_errors().' <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect('portal/email/bulk_email', 'refresh');
            }
            else {
                $upload_data = $this->upload->data();              #returns upload data
                $file_name =   $upload_data['file_name'];          #get the file name
                $full_path =   $upload_data['full_path'];   #get the full path of the uploaded file

                #get the data from uploaded file
                $object = PHPExcel_IOFactory::load($full_path);
                $cy = 0;
                
                foreach($object->getWorksheetIterator() as $worksheet) {
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();
                    $cy = $highestRow - 1;
             
                    for($row = 2; $row <= $highestRow; $row++) {
                        $client_email = trim($worksheet->getCellByColumnAndRow(1, $row)->getValue());
                        $client_name = trim($worksheet->getCellByColumnAndRow(0, $row)->getValue());
                        $email_body = str_replace("[client_name]", $client_name, $_POST['email_body']);
                        $email_body = str_replace("[client_email]", $client_email, $email_body);

                        $email_data[] = array(
                            'reference'         => $code,
                            "org_id"            => 0,
                            "sys_email_id"      => 1,
                            "table_id"          => 0,
                            "table_name"        => 'bulk_email',
                            "emailed"           => 2,
                            "email_recipient"   => $client_email,
                            "email_cc"          => null,
                            "email_subject"     => $_POST['subject'],
                            "email_body"        => $email_body
                        );             
             
                    }
                }

                //var_dump($data); exit();
                
                if($this->db->insert_batch('sys_emailed',$email_data)) {
                    $_SESSION['email_code'] = $code;
                    $this->session->set_flashdata('alert', '<div class="alert alert-success"> Email queued <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect('portal/email/bulk_email', 'refresh');
                } else {
                    $this->session->set_flashdata('alert', '<div class="alert alert-danger"> Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect('portal/email/bulk_email', 'refresh');
                }
            }
            
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"> No file attached <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('portal/email/bulk_email', 'refresh');
        }
    }

    public function delete ($id) {
        if($this->db->delete('sys_emailed', array('sys_emailed_id' => $id))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Email deleted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('portal/email/bulk_email', 'refresh');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('portal/email/bulk_email', 'refresh');
        }
    }

    public function clear_data () {
        unset($_SESSION['email_code']);
        $this->session->set_flashdata('alert', '<div class="alert alert-success">Table Cleared. The emails will be sent sequentially. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
        redirect('portal/email/bulk_email', 'refresh');
    }
}
