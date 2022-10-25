<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rooms extends MY_Controller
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
            $this->load->model('Inserts');
            $this->load->model('Deletes');
            $this->load->model('Business_Model');
            $this->load->model('Room_Model');
            $this->load->model('Users_Model');

            $this->data['active_user'] = $this->Majorselects->get_user();
        }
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
    public function home()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['all_items'] = $this->Majorselects->all_items();

        $this->load->view('inc/admin_header', $this->data);
        #$this->load->view('pos/pos', $this->data);
        $this->load->view('inc/footer');
    }
    /*** End Index ***/

    ##room types start
    public function room_types()
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Room Types';

        $this->data['room_types'] = $this->Room_Model->room_types();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('rooms/room_types', $this->data);
        $this->load->view('inc/footer');
    }
    ##room types end

    ##CRUD room_types
    public function add_room_type()
    {
        $active = $this->input->post('active');
        if ($active == '') $active = 0;
        $form_data = array(
            "org_id"            => $_SESSION['orgid'],
            "room_type_name"    => $this->input->post("room_type_name"),
            "active"            => $active,
            "narrative"         => $this->input->post("narrative")
        );
        if ($this->Inserts->insert_data('room_types', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Success.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Transaction Failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function update_room_type($id)
    {
        $active = $this->input->post('active');
        if ($active == '') $active = 0;
        $form_data = array(
            "org_id"            => $_SESSION['orgid'],
            "room_type_name"      => $this->input->post("room_type_name"),
            "active"            => $active,
            "narrative"         => $this->input->post("narrative")
        );
        $condition = array("room_type_id" => $id);

        if ($this->Inserts->update_data('room_types', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function delete_room_type($id)
    {
        $condition = array("room_type_id" => $id);

        if ($this->Deletes->delete_data('room_types', $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully deleted.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }

    ##rooms start
    public function room()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Rooms';

        $this->data['room_types'] = $this->Room_Model->room_types();
        $this->data['rooms'] = $this->Room_Model->rooms();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('rooms/rooms', $this->data);
        $this->load->view('inc/footer');
    }
    public function book_room()
    {
        $this->data['page'] = 'Book Room';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['payment_modes'] = $this->Majorselects->payment_modes();
        $this->data['room_types'] = $this->Room_Model->room_types();
        $this->data['rooms'] = $this->Room_Model->rooms();

        $this->load->view('inc/pos_header', $this->data);
        $this->load->view('rooms/book_room', $this->data);
        $this->load->view('inc/footer');
    }
    ##CRUD rooms
    public function add_room()
    {
        $active = $this->input->post('active');
        if ($active == '') $active = 0;
        $form_data = array(
            "org_id"            => $_SESSION['orgid'],
            "room_name"         => $this->input->post("room_name"),
            "room_type_id"      => $this->input->post("room_type_id"),
            "room_rate"         => $this->input->post("room_rate"),
            "active"            => $active,
            "narrative"         => $this->input->post("narrative")
        );
        if ($this->Inserts->insert_data('rooms', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Success.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Transaction Failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function update_room($id)
    {
        $active = $this->input->post('active');
        if ($active == '') $active = 0;
        $form_data = array(
            "org_id"            => $_SESSION['orgid'],
            "room_name"         => $this->input->post("room_name"),
            "room_type_id"      => $this->input->post("room_type_id"),
            "room_rate"         => $this->input->post("room_rate"),
            "active"            => $active,
            "narrative"         => $this->input->post("narrative")
        );
        $condition = array("room_id" => $id);

        if ($this->Inserts->update_data('rooms', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function delete_room($id)
    {
        $condition = array("room_id" => $id);

        if ($this->Deletes->delete_data('rooms', $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully deleted.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    ##rooms end

    ## Book room start
    public function place_order()
    {
        #get the person making the order

        $resp = null;
        $lastID = null;
        $message = null;

        $vehicle_registration = $_POST['vehicle_registration'];

        $paidStatus = 0; #defult is: not paid
        $transactionType = trim($this->input->post('transaction_type_id'));
        if ($transactionType == 5) $paidStatus = 1;

        $eating_table_id = null;
        if ($transactionType == 1 || $transactionType == 3) $eating_table_id = $this->input->post('eating_table_id');

        #generate the code
        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        #get last order id
        $data['last_order'] = $this->Majorselects->last_order();
        $last_order = null;
        foreach ($data['last_order'] as $lh_id) $last_order = $lh_id->order_id;

        $code = 'J' . $day . 'T' . $last_order . $random_code;

        $code = substr($code, 0, 10); #get the final code to a string of 10 characters
        #End of code generation

        $customer_supplier_id = 0; //walk-in customer by default

        $phone = trim($this->input->post('customer_phone'));
        $name = trim($this->input->post('customer_name'));
        $email = trim($this->input->post('customer_email'));
        $id_passport = trim($this->input->post('id_passport'));
        $other_reference = $_POST['reference'];
        $paid_amount = $this->input->post('paid_amount');
        $days_booked = $_POST['days'];
        $payment_mode_id = $this->input->post('payment_mode_id');
        $contact_person_name1  = $this->input->post('kins_name');
        $contact_person_phone1 = $this->input->post('kins_phone');
        $nationality = $this->input->post('nationality');

        if (isset($_POST['customer_name']) || isset($_POST['customer_phone']) || isset($_POST['customer_email'])) {
            //verify if customer is already registered

            if ($name != '' || $phone != '' || $email != '' || $id_passport != '') {
                if ($phone != '')
                    $select = $this->db->where("phone = '$phone'")->get('entitys');
                elseif ($email != '')
                    $select = $this->db->where("email = '$email'")->get('entitys');
                elseif ($id_passport != '')
                    $select = $this->db->where("id_passport = '$id_passport'")->get('entitys');

                if ($select->num_rows() == 0) {
                    //register this new user/customer then get their entity_id
                    $fname = null;
                    $sname = null;
                    $lname = null;

                    $str1 = (explode(" ", $name));
                    for ($j = 0; $j < count($str1); $j++) {
                        if ($j == 0) $fname = $str1[0];
                        if ($j == 1) $sname = $str1[1];
                        if ($j == 2) $lname = $str1[2];
                    }

                    $regiterCustomer = $this->db->query(" INSERT INTO entitys (firstname, secondname, lastname, email, phone, org_id, sub_department_id, system_role, contact_person_name1, contact_person_phone1, nationality)
                            VALUES ('$fname', '$sname', '$lname', '$email', '$phone', '$_SESSION[orgid]', 1, 4, '$contact_person_name1', '$contact_person_phone1', '$nationality') ");
                    if (!$regiterCustomer) {
                        $resp = $this->db->error();
                        echo '{ "resp" : "0", "message" : "' . $resp . '" }';
                        exit();
                    } else {
                        //get last row id
                        $customer_supplier_id = $this->db->insert_id();
                        // echo 'Step1';
                    }
                } else {
                    $customer_supplier_id = $select->row('entity_id');
                    // echo 'Step2';
                }
            } else {
                $customer_supplier_id = 0;
                // echo 'Step3';
            }
        } else {
            $customer_supplier_id = 0;
            // echo 'Step3';
        }

        // exit();

        $form_data = array(
            "bill_no"             => $code,
            "org_id"              => $_SESSION['orgid'],
            "entity_id"           => $_SESSION['userid'],
            "transaction_type_id" => $transactionType,
            "customer_supplier_id" => $customer_supplier_id,
            "eating_table_id"     => $eating_table_id,

            "reference"           => $_POST['reference'],
            "date_time"           => date('Y-m-d'),

            "tax_charge"          => $this->input->post('itemstax'),
            "payment_mode_id"     => $this->input->post('payment_mode_id'),
            "paid_amount"         => $this->input->post('paid_amount'),
            "paying_balance"      => $this->input->post('paying_balance'),
            "change_return"       => $this->input->post('change_return'),
            "net_amount"          => $this->input->post('total'),
            "from_date"           => $this->input->post('from_date'),
            "to_date"             => $this->input->post('to_date'),
            "narrative"           => $this->input->post('narrative'),
            "paid_status"         => $paidStatus
        );

        $to_pay = 0;
        if ($this->db->insert('orders', $form_data)) {
            #get the order id
            $lastID = $this->db->insert_id(); #get last inserted id in order table

            $data['order_id'] = $lastID;
            $order_id = $lastID;

            $arrLength = COUNT($_POST['item']);
            $room_data = array();

            for ($lp = 0; $lp < $arrLength; $lp++) {
                $order_id  = $order_id;
                $room_id   = $_POST['item'][$lp];
                $tax       = $_POST['tax'][$lp];
                $room_rate = $_POST['rate'][$lp];
                $amount    = $_POST['amount'][$lp];

                $to_pay += $amount;

                $room_data[] = array(
                    "order_id" => $order_id,
                    "room_id" => $room_id,
                    "days_booked" => $days_booked,
                    "tax" => $tax,
                    "room_rate" => $room_rate,
                    "amount" => $amount,
                    "vehicle_registration" => $vehicle_registration
                );
            }

            if (!$this->db->insert_batch('rooms_booked', $room_data)) {
                #first delete the initial header inserted
                $delete1 = array("reference" => $code);
                $delete2 = array("order_id" => $order_id);
                $this->Deletes->delete_data('orders', $delete1);
                $this->Deletes->delete_data('order_items', $delete2);
                $resp = 3;
                $message = 'Sorry!!! The transaction has failed. Please try again.';
            }

            // do the accounting aspect
            $RoomSales = $this->db->where('account_code', '700002')->get('accounts')->row(); // income cr
            $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); // asset dr
            $account = $this->db->where('account_id', $_POST['payment_mode_id'])->get('accounts')->row(); // payment account dr

            $crdr[] = array( // dr sales receivable
                "org_id"                => $_SESSION['orgid'],
                "account_id"            => $Sales_receivable->account_id,
                "account_code"          => $Sales_receivable->account_code,
                "account_type_id"       => $Sales_receivable->account_type_id,
                "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                "customer_supplier_id"  => $customer_supplier_id,
                "table_id"              => $order_id,
                "table_name"            => 'orders',
                "voucher_code"          => $code,
                "reference"             => $other_reference,
                "voucher_amount"        => $to_pay,
                "voucher_type"          => 'dr',
                "transaction_date"      => date('Y-m-d'),
                "created_by"            => $_SESSION['userid'],
                "approved_by"           => '',
                "narrative"             => 'Room Sale: ' . $code,
            );
            $crdr[] = array( // cr RoomSales
                "org_id"                => $_SESSION['orgid'],
                "account_id"            => $RoomSales->account_id,
                "account_code"          => $RoomSales->account_code,
                "account_type_id"       => $RoomSales->account_type_id,
                "subaccount_type_id"    => $RoomSales->subaccount_type_id,
                "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                "customer_supplier_id"  => $customer_supplier_id,
                "table_id"              => $order_id,
                "table_name"            => 'orders',
                "voucher_code"          => $code,
                "reference"             => $other_reference,
                "voucher_amount"        => $to_pay,
                "voucher_type"          => 'cr',
                "transaction_date"      => date('Y-m-d'),
                "created_by"            => $_SESSION['userid'],
                "approved_by"           => '',
                "narrative"             => 'Room Sale: ' . $code,
            );
            if ($paid_amount > 0) {

                // post this to order_payments table
                $order_payments = array(
                    "entity_id"             => $_SESSION['userid'],
                    "order_id"              => $order_id,
                    "account_id"            => $payment_mode_id,
                    "payment_amount"        => $paid_amount,
                    "payment_date"          => date('Y-m-d'),
                    "transaction_code"      => $code,
                    "other_reference"       => $other_reference,
                    "bank_account_number"   => '',
                    "check_number"          => '',
                    "check_maturity_date"   => '',
                    "paid_by"               => $customer_supplier_id,
                    "narrative"             => 'Roomed Booked'
                );

                if ($this->db->insert('order_payments', $order_payments)) {
                    $payment_id = $this->db->insert_id();
                    // only apply if some amount has been paid
                    $crdr[] = array( // dr payment mode
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $account->account_id,
                        "account_code"          => $account->account_code,
                        "account_type_id"       => $account->account_type_id,
                        "subaccount_type_id"    => $account->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $payment_id,
                        "table_name"            => 'order_payments',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $paid_amount,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => date('Y-m-d'),
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Room Sale: ' . $code,
                    );
                    $crdr[] = array( // cr sales receivable
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Sales_receivable->account_id,
                        "account_code"          => $Sales_receivable->account_code,
                        "account_type_id"       => $Sales_receivable->account_type_id,
                        "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $payment_id,
                        "table_name"            => 'order_payments',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $paid_amount,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => date('Y-m-d'),
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Room Sale: ' . $code,
                    );
                    $crdr[] = array( // dr RoomSales
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $RoomSales->account_id,
                        "account_code"          => $RoomSales->account_code,
                        "account_type_id"       => $RoomSales->account_type_id,
                        "subaccount_type_id"    => $RoomSales->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $payment_id,
                        "table_name"            => 'order_payments',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $paid_amount,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => date('Y-m-d'),
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Room Sale: ' . $code,
                    );
                }
            }
            $this->db->insert_batch('vouchers', $crdr);

            //if the transaction did not break at any point then this was a successful transaction
            if ($resp != 3) {
                $resp = 1;
                $message = 'Transaction Completed';
            }
        } else {
            #order not created
            #$this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Order not created. Please try again. Thank you.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            #redirect($this->session->userdata('referred_from'));
            $resp = 2;
            $message = 'Sorry!!! Order not created. Please try again. Thank you.';
        }

        echo '{ "resp" : "' . $resp . '", "message" : "' . $message . '", "last_id" : "' . $lastID . '" }';
    }
    ## Book room end

    public function receipt($orderID)
    {
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->my_data['rooms_booked'] = $this->Room_Model->rooms_booked($orderID);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['rooms_booked']
        );
        $this->load->view('rooms/receipt', $merger);
    }

    public function invoice($id)
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['order_header'] = $this->Majorselects->order_profile($id);

        $this->data['rooms_booked'] = $this->Room_Model->rooms_booked($id);

        $this->load->view('rooms/invoice', $this->data);
    }

    public function bookings()
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Bookings';

        //$this->data['orders'] = $this->Room_Model->orders();

        $this->load->view('inc/pos_header', $this->data);
        $this->load->view('rooms/bookings', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_bookings()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $bookings = $this->Room_Model->orders();

        $data = array();
        foreach ($bookings as $r) {

            $meals = '<span class="badge badge-info">0</span>';
            $othersBookings  = $this->db->where('booking_id', $r->order_id)->get('orders')->num_rows();
            if ($othersBookings > 0) $meals = '<span class="badge badge-danger">' . $othersBookings . ' </span>';
            
            // $narrative = $r->narrative;
            // $active = ($r->active == 1 ? "True" : "False");
            if ($r->paid_status == 1) $paid = 'Paid';
            elseif ($r->paid_status == 0) $paid = 'Pending';
            elseif ($r->paid_status == 2) $paid = 'Cancelled';

            $url = site_url('rooms/receipt/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=400')";

            $action2 = null;
            if ($_SESSION['superuser'] == 1 || $_SESSION['userrole'] == 1) {
                $action2 = '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu">
                        <li><a href="' . site_url('rooms/booking_details/' . $r->order_id) . '"> View</a></li>
                        <li><a href="#" onclick="' . $action . '" >Print</a></li>
                        <li><a href="' . site_url('rooms/delete_booking/' . $r->order_id) . '"> Delete</a></li>
                    </ul>
                </div> ';
            }

            $data[] = array(
                '<a href="' . site_url('rooms/booking_details/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                //$r->eating_table_name,
                $r->date_time,
                //$r->transaction_type_name,
                $r->from_date . ' <b>to</b> ' . $r->to_date,
                $r->net_amount,
                //   $r->paid_amount,
                $r->paying_balance,
                $paid,
                $meals,
                //$narrative,
                //$active,
                $action2


            );
        }
        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($bookings),
            "recordsFiltered" => count($bookings),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }

    public function booking_details($id)
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'booking_details';

        $this->data['page'] = 'Booking Details';

        $this->data['order_header'] = $this->Majorselects->order_profile($id);
        $this->data['rooms_booked'] = $this->Room_Model->rooms_booked($id);

        $this->load->view('inc/pos_header', $this->data);
        $this->load->view('rooms/booking_profile', $this->data);
        $this->load->view('inc/footer');
    }


    public function activate_room($id)
    {
        $form_data = array("active" => 1);
        $condition = array("room_id" => $id);
        if ($this->Inserts->update_data('rooms', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function deactivate_room($id)
    {
        $form_data = array("active" => 0);
        $condition = array("room_id" => $id);
        if ($this->Inserts->update_data('rooms', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }

    public function delete_booking($id)
    {
        $q1 = $this->db->query("DELETE FROM rooms_booked WHERE order_id = '$id' ");
        if ($q1) {
            $q2 = $this->db->query("DELETE FROM orders WHERE order_id = '$id' ");
            if ($q2) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully deleted.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect($this->session->userdata('referred_from'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Deletion failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect($this->session->userdata('referred_from'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Deletion failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }


    ##Order Payments Start
    public function new_order_payment($orderID)
    {
        #generate the code
        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        #get last order id
        $data['last_order'] = $orderID;
        $last_order = $orderID;

        $others = $this->db->select('a.*')
            ->from('orders as a')
            // ->join('accounts as b', 'a.account_id = b.account_id')
            ->where('a.booking_id', $orderID)
            ->get()->result();
        $orderTotal = $orderPaid = $orderBalance = 0;
        foreach ($others as $other) {
            $orderTotal += $other->net_amount;
            $orderPaid += $other->paid_amount;
            $orderBalance += $other->paying_balance;
        }

        $code = 'J' . $day . 'T' . $last_order . $random_code;

        // get order details
        $order_type = $_POST['order_type'];
        $order = $this->db->where('order_id', $orderID)->get('orders')->row();
        $thisDate = date('Y-m-d');

        $payment_amount = $this->input->post("payment_amount");
        $form_data = array(
            "entity_id"             => $_SESSION['userid'],
            "order_id"              => $orderID,
            "account_id"            => $this->input->post("account_id"),
            "payment_amount"        => $payment_amount,
            "payment_date"          => $this->input->post("payment_date"),
            "transaction_code"      => $code,
            "other_reference"       => $this->input->post("reference"),
            "bank_account_number"   => $this->input->post("bank_account_number"),
            "check_number"          => $this->input->post("check_number"),
            "check_maturity_date"   => $this->input->post("check_maturity_date"),
            "paid_by"               => $this->input->post("paid_by"),
            "narrative"             => $this->input->post("narrative")
        );

        if ($this->db->insert('order_payments', $form_data)) {
            $payment_id = $this->db->insert_id();
            $updateQuery = 'UPDATE orders SET paying_balance = paying_balance - ' . $payment_amount . ' WHERE order_id = ' . $orderID . ' ';
            $this->db->query($updateQuery);
            // confirm if balance is settled
            $order_details = $this->db->where('order_id', $orderID)->get('orders')->row();
            if ($order_details->paying_balance == 0) {
                // mark order as complete
                $this->db->update("orders", array('paid_status' => 1), array('order_id' => $orderID));
            }

            $crdr = array();
            // do the vouchers here
            $RoomSales = $this->db->where('account_code', '700002')->get('accounts')->row(); // income 
            $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); // asset 
            $Paying_Account = $this->db->where('account_id', $_POST['account_id'])->get('accounts')->row();

            $crdr[] = array( // dr payment mode
                "org_id"                => $_SESSION['orgid'],
                "account_id"            => $Paying_Account->account_id,
                "account_code"          => $Paying_Account->account_code,
                "account_type_id"       => $Paying_Account->account_type_id,
                "subaccount_type_id"    => $Paying_Account->subaccount_type_id,
                "fiscal_year_id"        => $_SESSION['fiscalyearid'],

                "customer_supplier_id"  => $order->customer_supplier_id,
                "table_id"              => $payment_id,
                "table_name"            => 'order_payments',
                "voucher_code"          => $code,
                "reference"             => $_POST['reference'],
                "voucher_amount"        => $payment_amount,

                "voucher_type"          => 'dr',
                "transaction_date"      => date('Y-m-d'),
                "created_by"            => $_SESSION['userid'],
                "approved_by"           => '',
                "narrative"             => 'Room Sale: ' . $code,
            );
            $crdr[] = array( // cr sales receivable
                "org_id"                => $_SESSION['orgid'],
                "account_id"            => $Sales_receivable->account_id,
                "account_code"          => $Sales_receivable->account_code,
                "account_type_id"       => $Sales_receivable->account_type_id,
                "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                "fiscal_year_id"        => $_SESSION['fiscalyearid'],

                "customer_supplier_id"  => $order->customer_supplier_id,
                "table_id"              => $payment_id,
                "table_name"            => 'order_payments',
                "voucher_code"          => $code,
                "reference"             => $_POST['reference'],
                "voucher_amount"        => $payment_amount,

                "voucher_type"          => 'cr',
                "transaction_date"      => date('Y-m-d'),
                "created_by"            => $_SESSION['userid'],
                "approved_by"           => '',
                "narrative"             => 'Room Sale: ' . $code,
            );
            $crdr[] = array( // dr RoomSales
                "org_id"                => $_SESSION['orgid'],
                "account_id"            => $RoomSales->account_id,
                "account_code"          => $RoomSales->account_code,
                "account_type_id"       => $RoomSales->account_type_id,
                "subaccount_type_id"    => $RoomSales->subaccount_type_id,
                "fiscal_year_id"        => $_SESSION['fiscalyearid'],

                "customer_supplier_id"  => $order->customer_supplier_id,
                "table_id"              => $payment_id,
                "table_name"            => 'order_payments',
                "voucher_code"          => $code,
                "reference"             => $_POST['reference'],
                "voucher_amount"        => $payment_amount,

                "voucher_type"          => 'dr',
                "transaction_date"      => date('Y-m-d'),
                "created_by"            => $_SESSION['userid'],
                "approved_by"           => '',
                "narrative"             => 'Room Sale: ' . $code,
            );

            $this->db->insert_batch('vouchers', $crdr);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Transaction Completed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            // redirect($this->session->userdata('referred_from'));
            redirect(site_url('rooms/booking_details/' . $orderID));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Level Two Transaction Failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('rooms/booking_details/' . $orderID));
        }
    }
    ##Order Payments End







}
