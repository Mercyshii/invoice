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
            $active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
            // if ($active==0 && isset($_SESSION['username'])) {
            //     redirect(site_url('Activation/home'));
            // }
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

        // $this->data['items'] = $this->Majorselects->get_count('items');
    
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
            $item = $this->db->where("org_id = '$_SESSION[orgid]' AND item_id = '$id' ")->get('items')->row();
            if($item) {
                $tax_amount = $item->selling_price * $qty * ($tax_type->tax_rate/100);
                $subtotal = $item->selling_price * $qty * (($tax_type->tax_rate/100) + 1);
                $resp = array(
                    'resp' => 1,
                    'message' => 'Item available',
                    'qty' => $qty,
                    'unit_price' => (int)$item->selling_price,
                    'tax_rate' => $tax_amount,
                    'sub_total' => $subtotal,
                );
            } else {
                $resp = array('resp' => 0, 'message' => 'Item not found');
            }
        }

        echo json_encode($resp);
    }

}
