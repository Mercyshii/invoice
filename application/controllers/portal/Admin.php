<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        $this->role = $_SESSION['userrole'];
        $this->username = $this->session->userdata('username');
        if (!isset($_SESSION['username'])) {
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        } else {
            #echo "Success";
            $this->load->model('Majorselects');
            $this->load->model('Mailing');
            $this->load->model('Admin_Model', 'admin');
            $this->load->model('Invoice_Model', 'invoice');
            $this->load->model('Quotation_Model', 'quote');
            $this->load->model('Receipt_Model', 'receipt');
            $this->load->model('Purchase_Model', 'po');
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }

    public function subscribers()
    {
        #user profile
        $this->data['page'] = 'Subscribers';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        // $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();

        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/subscribers', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_subscribers()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $users = $this->admin->get_subscribers_datatables();

        $data = array();
        $x = 0;
        foreach ($users as $dt) {

            $data[] = array(
                ++$x,
                '<a href="' . site_url('portal/admin/user_profile/' . $this->encryptStringArray($dt->entity_id, 2)) . '" class="link" >' . $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname . '</a>',
                $dt->org_name,
                $dt->status_name,
                $dt->name,
                $dt->phone,
                $dt->email,
                $dt->org_phone,
                $dt->org_email,
                $dt->time_stamp
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->admin->subscribers_count(),
            "recordsFiltered" => $this->admin->count_subscribers_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

    // PAYMEMTS START

    public function subscriptions()
    {
        #user profile
        $this->data['page'] = 'Subscriptions';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/subscriptions', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_subscriptions()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $subscriptions = $this->admin->get_subscription_datatables();

        $data = array();
        $x = 0;
        foreach ($subscriptions as $dt) {
            $data[] = array(
                ($dt->org_name == null) ? '~' : $dt->org_name,
                $dt->reference,
                $dt->amount,
                $dt->plan,
                $dt->status_name,
                ($dt->paid == 1) ? 'Paid' : 'Unpaid',
                $dt->start,
                $dt->expiry,
                $dt->api_response_message,
                $dt->time_stamp
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->admin->subscription_count(),
            "recordsFiltered" => $this->admin->count_subscription_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    // PAYMENTS END

    public function user_profile($code)
    {
        #user profile
        $this->data['page'] = 'User Profile';
        $this->data['table'] = false;
        $this->session->set_userdata('referred_from', current_url());

        $this->data['user_id'] = $this->decryptStringArray($code);

        $this->data['countries'] = $this->db->where('active', 1)->get('countries')->result();

        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/user_profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function set_newdate () {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $id = $_POST['id'];
        if(isset($_POST['dt'])) {
            // $new_date = $_POST['dt'];
            $ndate = str_replace("/","-",$_POST['dt']);
            $new_date = date('Y-m-d H:i', strtotime($ndate));
        } else {
            $new_date = date('Y-m-d H:i');
        }
        if($this->db->update('subscriptions', array('expiry' => $new_date), array('id' => $id))) {
            $resp = array('resp' => 1, 'message' => 'Plan date changed' . $new_date);
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
        }

        echo json_encode($resp);
    }

    public function tickets()
    {
        #user profile
        $this->data['page'] = 'Tickets';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/tickets', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_tickets()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $users = $this->admin->get_subscribers_datatables();

        $data = array();
        $x = 0;
        foreach ($users as $dt) {

            $data[] = array(
                ++$x,
                $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname,
                $dt->org_name,
                $dt->status_name,
                $dt->name,
                $dt->phone,
                $dt->email,
                $dt->org_phone,
                $dt->org_email,
                $dt->time_stamp,
                // '<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" type="button" data-bs-toggle="dropdown"><span class="fs--1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
                //                 <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                //                     <rect x="0" y="0" width="24" height="24"></rect>
                //                     <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                //                     <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                //                     <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                //                 </g>
                //             </svg></span></button>
                //     <div class="dropdown-menu dropdown-menu-end border py-0">
                //         <div class="py-2">
                //             <a class="dropdown-item" href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                //             <a class="dropdown-item" href="'.site_url('invoice/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                //             <a class="dropdown-item text-danger" href="#!" onclick=delete_invoice("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                //         </div>
                //     </div>
                // </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->admin->subscribers_count(),
            "recordsFiltered" => $this->admin->count_subscribers_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }


    // INVOICES START
    public function usr_invoices ($segment_id) {
        $user_id = $this->decryptStringArray($segment_id);
        $user = $this->db->where('entity_id', $user_id)->get('entitys')->row();
        
        $this->data['page'] = $user->firstname.' Invoices';
        $this->data['table'] = true;
        $this->data['usr'] = $user;
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/usr_invoices', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_invoices($orgid)
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->invoice->get_invoice_datatables($orgid);

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                $r->bill_no,

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                date('d-m-Y', strtotime($r->order_date)),
                date('d-m-Y', strtotime($r->due_date)),
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->discount_amount, 2),
                number_format($r->sub_total, 2)
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->invoice->invoice_count($orgid),
            "recordsFiltered" => $this->invoice->count_invoice_filtered($orgid),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    // INVOICES END

    // QUOTATIONS START
    public function usr_quotations ($segment_id) {
        $user_id = $this->decryptStringArray($segment_id);
        $user = $this->db->where('entity_id', $user_id)->get('entitys')->row();
        
        $this->data['page'] = $user->firstname.' Quotations';
        $this->data['table'] = true;
        $this->data['usr'] = $user;
        $this->session->set_userdata('referred_from', current_url());
        
        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/usr_quotations', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_quotations($orgid)
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        // $sales = $this->Business_Model->sales();
        $sales = $this->quote->get_quotes_datatables($orgid);

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                $r->bill_no,

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                date('d-m-Y', strtotime($r->order_date)),
                date('d-m-Y', strtotime($r->due_date)),
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->discount_amount, 2),
                number_format($r->sub_total, 2)
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->quote->quotes_count($orgid),
            "recordsFiltered" => $this->quote->count_quotes_filtered($orgid),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    // QUOTATIONS END

    // RECEIPTS START
    public function usr_receipts ($segment_id) {
        $user_id = $this->decryptStringArray($segment_id);
        $user = $this->db->where('entity_id', $user_id)->get('entitys')->row();
        
        $this->data['page'] = $user->firstname.' Receipts';
        $this->data['table'] = true;
        $this->data['usr'] = $user;
        $this->session->set_userdata('referred_from', current_url());
        
        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/usr_receipts', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_receipts($orgid)
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->receipt->get_receipts_datatables($orgid);

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                $r->bill_no,

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                date('d-m-Y', strtotime($r->order_date)),
                date('d-m-Y', strtotime($r->due_date)),
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->discount_amount, 2),
                number_format($r->sub_total, 2)
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->receipt->receipts_count($orgid),
            "recordsFiltered" => $this->receipt->count_receipts_filtered($orgid),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    // RECEIPTS END

    // PURCHASE ORDER START
    public function usr_pos ($segment_id) {
        $user_id = $this->decryptStringArray($segment_id);
        $user = $this->db->where('entity_id', $user_id)->get('entitys')->row();
        
        $this->data['page'] = $user->firstname.' Purchase Orders';
        $this->data['table'] = true;
        $this->data['usr'] = $user;
        $this->session->set_userdata('referred_from', current_url());
        
        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/usr_pos', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_pos($orgid)
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->po->get_purchase_datatables($orgid);

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                $r->bill_no,

                '<i class="fa fa-home"></i> '.$r->company_name.'
                <br />
                <i class="fa fa-user"></i> '. $r->contact_person_name,

                '<i class="fa fa-phone"></i> '.$r->contact_person_email.'
                <br />
                <i class="fa fa-envelope"></i> '.$r->contact_person_email,

                date('d-m-Y', strtotime($r->order_date)),
                date('d-m-Y', strtotime($r->due_date)),
                $r->status_name,
                number_format($r->tax_amount, 2),
                number_format($r->sub_total, 2)
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->po->purchase_count($orgid),
            "recordsFiltered" => $this->po->count_purchase_filtered($orgid),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }
    // PURCHASE ORDER END
}
