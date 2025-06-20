<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sys extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        if (!isset($_SESSION['userrole']) || !isset($_SESSION['username'])) {
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        } else {
            #echo "Success";
            $this->role = $_SESSION['userrole'];
            $this->username = $this->session->userdata('username');

            $this->load->model('Majorselects');
            $this->load->model('Organization');
            $this->load->model('Inserts');
            $this->load->model('Mailing');
            $this->load->model('Stocks_Model', 'stocks');

            $this->data['active_user'] = $this->Majorselects->get_user();

            if (!isset($_SESSION['loggedin'])) {
                #get the details of this user
                $log_details = $this->log_details();
                $this->db->insert("sys_logs", $log_details);
                $_SESSION['loggedin'] = 'true';
            }
        }  
    }

    function log_details()
    {
        $dt = '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }';
        $data = array(
            "event_name" => "login",
            "org_id"  => $_SESSION['orgid'],
            "computer"  => $dt,
            "operator"  => $_SESSION['userid'],
            "start_time" => date('Y-m-d H:m:s')
        );
        return $data;
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('pages/signin', 'refresh');
    }

    public function signin()
    {
        redirect('pages/signin', 'refresh');
    }

    public function register()
    {
        redirect('pages/register', 'refresh');
    }

    /*** Start Index ***/
    public function index()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Dashboard';
        $this->data['table'] = true;
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('index', $this->data);
        $this->load->view('inc/footer');

    }
    /*** End Index ***/

    public function get_item() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(isset($_POST)) {
            $id = $_POST['code'];
            $qty = ($_POST['qty'] != '' && $_POST['qty'] != 0) ? $_POST['qty'] : 1;
            $tax_type_id = $_POST['tax_type'];
            $tax_type = $this->db->where('tax_type_id', $tax_type_id)->get('tax_types')->row();
            $item = $this->db->where("org_id = '$_SESSION[orgid]' AND item_name = '$id' ")->get('items')->row();
            if($item) {
                $tax_amount = $item->selling_price * $qty * ($tax_type->tax_rate/100);
                $subtotal = $item->selling_price * $qty * (($tax_type->tax_rate/100) + 1);
                $resp = array(
                    'resp' => 1,
                    'message' => 'Item available',
                    'qty' => $qty,
                    'unit_price' => (int)$item->selling_price,
                    'tax_rate' => $tax_amount,  // This is wrong - storing tax_amount in tax_rate field
                    'sub_total' => $subtotal,
                );
            } else {
                $resp = array('resp' => 0, 'message' => 'Item not found');
            }
        }

        echo json_encode($resp);
    }

    public function get_tax_rate() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(isset($_POST)) {
            $tax_type_id = $_POST['tax_type'];
            $tax_type = $this->db->where('tax_type_id', $tax_type_id)->get('tax_types')->row();
            if($tax_type) {
                $resp = array(
                    'resp' => 1,
                    'message' => 'Tax rate found',
                    'tax_amount' => $tax_amount,
                    'tax_rate' => $tax_type->tax_rate,
                );
            } else {
                $resp = array('resp' => 0, 'message' => 'Tax type not found');
            }
        }

        echo json_encode($resp);
    }

    public function contact_us () {
        if(isset($_POST)) {
            if(!isset($_POST['subject'])) {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
                redirect(site_url('sys/index'));
            }
            if(!isset($_POST['description'])) {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
                redirect(site_url('sys/index'));
            }

            $user_email = $_SESSION['username'];
            $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $random_code        =  substr(str_shuffle($permitted_chars), 0, 10) . '_' . $_SESSION['userid']; 
            $body_footer = '<br/><br/>
                Username: '.$_SESSION['username'].' <br/>
                Phone: '.$_SESSION['phone'].'
            ';
            $form_data = array(
                'reference' => $random_code,
                'entity_id' => $_SESSION['userid'],
                'subject' => trim($_POST['subject']),
                'narrative' => trim($_POST['description']),
            );
            if($this->db->insert('support', $form_data)) {
                //do email
                $insert_id = $this->db->insert_id();
                if ($this->Mailing->send_email('onyangoreaggan@gmail.com', trim($_POST['subject']), trim($_POST['description']) . $body_footer, null)) {
                    #insert data into database
                    $email_data = array(
                        "org_id"            => 0,
                        "sys_email_id"      => 1,
                        "table_id"          => $_SESSION['userid'],
                        "table_name"        => 'entitys',
                        "emailed"           => true,
                        "email_recipient"   => $user_email,
                        "email_cc"          => null,
                        "email_subject"     => trim($_POST['subject']),
                        "email_body"        => trim($_POST['description'])
                    );
                    $this->db->insert('sys_emailed', $email_data);
                } else {
                    #insert data into database
                    $email_data = array(
                        "org_id"            => 0,
                        "sys_email_id"      => 1,
                        "table_id"          => $_SESSION['userid'],
                        "table_name"        => 'entitys',
                        "emailed"           => false,
                        "email_recipient"   => $user_email,
                        "email_cc"          => null,
                        "email_subject"     => trim($_POST['subject']),
                        "email_body"        => trim($_POST['description'])
                    );
                    $this->db->insert('sys_emailed', $email_data);
                }

                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Message received. Our team will get back to you shortly.</div>');
                redirect($_SESSION['referred_from']);
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect($_SESSION['referred_from']);
            }
        }
    }

}
