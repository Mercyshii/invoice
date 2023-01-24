<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Planner extends MY_Controller {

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
			$this->load->model('planner_model','planner');
            $this->load->model('Majorselects');
            $this->load->model('Inserts');
            $this->load->model('Business_Model');
            $this->load->model('Users_Model');
            $this->load->model('Sms_Model', 'sms');
            $this->load->model('Debt_Model', 'debt');
            $this->load->model('Mpesa_Model', 'mpesa');

            $this->data['active_user'] = $this->Majorselects->get_user();

            date_default_timezone_set('Africa/Nairobi');
			$active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
            if ($active==0 && isset($_SESSION['username'])) {
                redirect(site_url('Activation/home'));
            }
        }
    }
	public function index(){
		//$this->permission_check('planner_add');
		$data=$this->data;
		$data['page_title'] = 'Planner';
		
        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/planner', $data);
        $this->load->view('inc/footer');
	}

	public function get_planner () {
		$data = $this->planner->all_events();
		$resp = null;
		$resp .= "[";
		//$resp .= "'";
		$x = 0;
		$count = count($data);
		foreach($data as $dt) {
			$x++;
			$resp .= '{ ';
			$resp .= ' "title" : "'.$dt->narrative.'", ';
			$resp .= ' "start" : "'.$dt->planner_date.'"';
			$resp .= '}';
			
			if($x < $count) $resp .= ',';
		}
		$resp .= "]";
		//$resp .= "'";

		//var_dump($data);
		echo json_encode($resp);
	}

	public function load() {
	 $event_data = $this->planner->fetch_all_event();
	 foreach($event_data->result_array() as $row) {
		$t=$row['bill_no'];
		// if ($row['paid_status'] == 1) 
		// $title ='<label class="btn btn-success btn-xs">'.$row['bill_no'].'</label>';
		// else 
		// $title = '<label class="btn btn-danger btn-xs">'.$row['bill_no'].'</label>';
		
	  $data[] = array(
	   'id' => $row['order_id'],
	   'title' =>$row['bill_no'],
	   'start' => $row['date_due'],
	  
	  );
	 }
	 echo json_encode($data);
	}
	public function load_quote() {
		$event_data = $this->planner->fetch_all_quotes();
		foreach($event_data->result_array() as $row) {
		   $t=$row['bill_no'];
		 if ($row['paid_status'] == 1) 
		  $title ='"<span class="btn btn-success btn-xs">'.$row['bill_no'].'</span>"';
		   else 
		    $title = '<span class="btn btn-danger btn-xs">'.$row['bill_no'].'</span>';
		   
		 $data[] = array(
		  'id' => $row['order_id'],
		  
		  'title' =>$title,
		  'start' => $row['date_due'],
		 
		 );
		}
		echo json_encode($data);
	   }
   
	
   
	public function quotes(){
		//$this->permission_check('planner_add');
		$data=$this->data;
		$data['page_title'] = 'Quote Calendar';
		
        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/quote_calendar', $data);
        $this->load->view('inc/footer');
	}

	


}

