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
    public function mpesa_payments()
    {
        #user profile
        $this->data['page'] = 'MPesa Payments';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/header', $this->data);
        $this->load->view('portal/mpesa_payments', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_mpesa_payments()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $mpesa = $this->admin->get_mpesa_datatables();

        $data = array();
        $x = 0;
        foreach ($mpesa as $dt) {
            $data[] = array(
                ($dt->TransactionDate == null) ? '~' : date('Y-m-d H:i:s', strtotime($dt->TransactionDate)),
                ($dt->MpesaReceiptNumber == null) ? '~' : $dt->MpesaReceiptNumber,
                ($dt->ThirdPartyTransID == null) ? '~' : $dt->ThirdPartyTransID,
                ($dt->Amount == null) ? '~' : $dt->Amount,
                $dt->payment_status,
                $dt->ResultCode,
                ($dt->MiddleName == null) ? '~' : $dt->MiddleName,
                ($dt->org_name == null) ? '~' : $dt->org_name,
                $dt->time_stamp
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->admin->mpesa_count(),
            "recordsFiltered" => $this->admin->count_mpesa_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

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
}
