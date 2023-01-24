<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends MY_Controller {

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
            $this->load->model('Business_Model');
            $this->load->model('Users_Model');
            $this->load->model('Inserts');
        //$this->load->model('Order_model');\
        $active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
        if ($active==0 && isset($_SESSION['username'])) {
            redirect(site_url('Activation/home'));
        }
    }}

    public function add_order()
	{
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Invoices';

        if (!isset($_SESSION['shop_id']))
            $_SESSION['shop_id'] = $this->db->where("org_id", $_SESSION['orgid'])->get("orgs")->row('org_id');

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->business_users(4);
        $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();

        //get the pos mode
        $pos = $this->db->where("org_id", $_SESSION['orgid'])->get("orgs")->row('pos_mode');

        #super admin
            // $this->load->view('inc/pos_header', $this->data);
            $this->load->view('inc/admin_header', $this->data);
            if ($pos == 1) $this->load->view('business/pos_desktop', $this->data);
            else $this->load->view('business/pos_desktop', $this->data);
            $this->load->view('inc/footer');
        
 
      } 
      public function add_quote()
      {
          $this->session->set_userdata('referred_from', current_url());
  
          $this->data['page'] = 'Quotes';
  
          if (!isset($_SESSION['shop_id']))
              $_SESSION['shop_id'] = $this->db->where("default_sp", 'yes')->get("orgs")->row('org_id');
  
          $this->data['all_items'] = $this->Business_Model->all_items();
          $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
          $this->data['buyers'] = $this->Users_Model->business_users(4);
          $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();
  
          //get the pos mode
          $pos = $this->db->where("org_id", $_SESSION['orgid'])->get("orgs")->row('pos_mode');
  
        
              #super admin
              // $this->load->view('inc/pos_header', $this->data);
              $this->load->view('inc/admin_header', $this->data);
              if ($pos == 1) $this->load->view('business/quote_new', $this->data);
              else $this->load->view('business/quote_new', $this->data);
              $this->load->view('inc/footer');
          
   
        } 

      public function generate_invoice()
      {
                    $this->data['page'] = 'Dashboard';
  
          if (!isset($_SESSION['shop_id']))
              $_SESSION['shop_id'] = $this->db->where("default_sp", 'yes')->get("orgs")->row('org_id');
  
          $this->data['all_items'] = $this->Business_Model->all_items();
          $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
          $this->data['buyers'] = $this->Users_Model->business_users(4);
          $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();
  
          //get the pos mode
          $pos = $this->db->where("org_id", $_SESSION['orgid'])->get("orgs")->row('pos_mode');
  
          if ($_SESSION['superuser'] == 1) {
              #super admin
              // $this->load->view('inc/pos_header', $this->data);
            // $this->load->view('inc/pos_header', $this->data);
            $this->load->view('inc/admin_header', $this->data);
              if ($pos == 1) $this->load->view('business/generate_invoice', $this->data);
              else $this->load->view('business/generate_invoice', $this->data);
             
              
      
          } else {
              #other users
              // $this->load->view('inc/pos_header', $this->data);
              $this->load->view('inc/admin_header', $this->data);
              if ($pos == 1) $this->load->view('business/pos', $this->data);
              else $this->load->view('business/pos', $this->data);
              $this->load->view('inc/footer');
          }
   
        } 

        public function select_customer()
        {
            #search item details via item_id
            $cID = $_POST['data'];
            $data = $this->Majorselects->this_customer($cID);
    
         foreach ($data as $dt) {
                $x = 1;
                $firstname = $dt->firstname;
                $lastname= $dt->secondname;
                $email = $dt->email; 	
                $phone = $dt->phone;
                $address= $dt->entity_address;
              
              
            }
            $resp = '{ "data_control":"' . $x . '","firstname":"' . $firstname .'","email":"' . $email .'","lastname":"' . $lastname .'","phone":"' . $phone .'" ,"address":"' . $address .'"}';
            echo $resp;
        }
}











