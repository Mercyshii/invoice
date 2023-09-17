<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Calendar extends MY_Controller {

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
            $this->load->model('Calendar_Model', 'calendar');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }

    }
    
    public function home () {
        #user profile
        $this->data['page'] = 'Calendar';
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('calendar/home', $this->data);
        $this->load->view('inc/footer');
    }

    function general_calendar()
    {
        // followups
        $this->db->select("a.id, a.client_id, a.followup_date, a.narrative, b.company_name, b.contact_person_name, b.is_lead");
        $this->db->from('follow_ups as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->where('a.org_id', $_SESSION['orgid']);
        $followups = $this->db->get()->result();

        // leads/profile/Um0ycHNYU

        $booking_data = array();
        foreach ($followups as $dt) {
            if($dt->is_lead == 1) {
                // lead
                $url = site_url('leads/profile/' . $this->encryptStringArray($dt->client_id));
            } else {
                // client
                $url = site_url('clients/profile/' . $this->encryptStringArray($dt->client_id));
            }
            $booking_data[] = array(
                // 'groupId' => $dt->id,
                'title' => $dt->company_name . ' (' .$dt->contact_person_name.')',
                'start' => date('Y-m-d', strtotime($dt->followup_date)),
                // 'end' => $dt->followup_date,
                'url' => $url,
                'className' => "bg-info"
            );

        }

        // invoice due dates
        $this->db->select("a.order_id, a.client_id, a.due_date, a.sub_total, b.company_name, b.contact_person_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->where('a.org_id', $_SESSION['orgid']);
        $this->db->where('a.transaction_type_id', 11);
        $invoices = $this->db->get()->result();

        foreach ($invoices as $dt) {
            $booking_data[] = array(
                // 'groupId' => $dt->order_id,
                'title' => $dt->company_name . ' (' .$dt->contact_person_name.')',
                'start' => date('Y-m-d', strtotime($dt->due_date)),
                // 'end' => $dt->followup_date,
                'url' => site_url('invoice/profile/' . $this->encryptStringArray($dt->order_id)),
                'className' => "bg-danger"
            );

        }

        // purchase orders due dates
        $this->db->select("a.order_id, a.client_id, a.due_date, a.sub_total, b.company_name, b.contact_person_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->where('a.org_id', $_SESSION['orgid']);
        $this->db->where('a.transaction_type_id', 2);
        $purchases = $this->db->get()->result();

        foreach ($purchases as $dt) {
            $booking_data[] = array(
                // 'groupId' => $dt->order_id,
                'title' => $dt->company_name . ' (' .$dt->contact_person_name.')',
                'start' => date('Y-m-d', strtotime($dt->due_date)),
                // 'end' => $dt->followup_date,
                'url' => site_url('purchase/profile/' . $this->encryptStringArray($dt->order_id)),
                'className' => "bg-primary"
            );

        }
        echo json_encode($booking_data);
    }
    public function all_invoices()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->invoice->get_invoice_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                '<a href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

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
                number_format($r->sub_total, 2),

                '<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" type="button" data-bs-toggle="dropdown"><span class="fs--1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                                    <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                                </g>
                            </svg></span></button>
                    <div class="dropdown-menu dropdown-menu-end border py-0">
                        <div class="py-2">
                            <a class="dropdown-item" href="'.site_url('invoice/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('invoice/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_invoice("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->invoice->invoice_count(),
            "recordsFiltered" => $this->invoice->count_invoice_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }


}