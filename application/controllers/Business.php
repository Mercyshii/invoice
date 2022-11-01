<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Business extends MY_Controller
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
            $this->load->model('Business_Model');
            $this->load->model('Users_Model');
            $this->load->model('Sms_Model', 'sms');
            $this->load->model('Debt_Model', 'debt');
            $this->load->model('Mpesa_Model', 'mpesa');

            $this->data['active_user'] = $this->Majorselects->get_user();

            date_default_timezone_set('Africa/Nairobi');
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

    /** Sales Start */
    public function sales()
    {
        $this->data['page'] = 'Sales';
        $this->session->set_userdata('referred_from', current_url());

        //$this->data['sales'] = $this->Business_Model->sales();  //user datatables below

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/sales', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_sales()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->Business_Model->sales();
        $org = $this->db->where('org_id', 1)->get('orgs')->row();
        $data = array();
        foreach ($sales as $r) {
            // $narrative = $r->narrative;
            $current=date("Y-m-d");
            // $active = ($r->active == 1 ? "True" : "False");
            if ($r->paid_status == 1) $paid = '<label <i class="fas fa-check-double" style="color:#99cc33"></a> Paid</label>';
            elseif ($r->paid_status == 0 && $r->date_due<$current) $paid = '<label "><i class="fas fa-clock-o"  style="color:red"></a> Overdue</label>';
            elseif ($r->paid_status == 0 && $r->date_due>$current) $paid = '<label "><i class="fa fa-close" style="color:#ff9966"></a> Unpaid</label>';
            elseif ($r->paid_status == 2) $paid = 'Cancelled';

            $url = site_url('business/sales_receipt_only/' . $r->order_id);
            $url2 = site_url('business/sales_receipt_captain/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=350')";
            $action2 = "window.open('" . $url2 . "','receipt','width=350')";
            $void_sale = null;
            $this->permissions('void_sale');
            $discount = 0;
            if ($r->discount != null || $r->discount != '') $discount = $r->discount;

            $delete = null;
            if ($_SESSION['userid'] < 3) $delete = '<li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete Invoice</a></li>';
            $captain = null;
            // $captain = '<li><a href="#" onclick="' . $action2 . '" > Print Captain Order</a></li>';

            $data[] = array(
                '<a href="' . site_url('posale/sale_edit/'. $r->order_id) . '" style="color:dodgerblue"> ' . $r->bill_no . ' </a>',
                '<a href="' . site_url('users/profile/' .$r->customer_supplier_id) . '"> ' . $r->customer_supplier_name . ' </a>',
            
                'KSH'.' ' .number_format((float)$r->net_amount, 2),
                'KSH'.' ' .number_format((float)$r->paying_balance, 2),
               
                // $r->eating_table_name,
                $r->date_time,
              
             
                // number_format((float)$r->paid_amount, 2),
                // number_format((float)$r->paying_balance, 2),
                // number_format((float)$discount, 2),
                // $paid,
                //$narrative,
                //$active,
                // <li ><a href="' . site_url('business/sale_invoice/' . $r->order_id) . '"> View Invoice</a></li>
                $r->date_due,
                $paid,
                // <li ><a href="' . site_url('business/sale_invoice_print/' . $r->order_id) . '"> Print invoice 1 </a></li>
                // <li ><a href="' . site_url('business/sale_invoice_print2/' . $r->order_id) . '"> Print invoice 2</a></li>

                '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu p-2">
        
                        <li ><a href="#" data-toggle="modal" data-target="#addPayment'.$r->order_id.'">Receive Payment</a></li >
                        <li ><a href="' . site_url('business/share_invoice/' . $r->order_id) . '">Share Via Email</a></li >
                        '.$delete.'
                       
                                 <div class="dropdown-divider"></div>
                                 <li ><a href="' . site_url('business/sale_invoice_print/' . $r->order_id) . '"> View Template 1 </a></li>
                                 <li ><a href="' . site_url('business/sale_invoice_print2/' . $r->order_id) . '">View Template 2 </a></li>
                              <li ><a href="' . site_url('business/sale_invoice/' . $r->order_id) . '">View   Template  3</a></li>
                 
                       
                </div>
                        </ul>



                     
<div class="modal fade" id="addPayment'.$r->order_id.'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                <h4 class="modal-title" id="myModalLabel">Add Payment</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form action="'.site_url('business/pay_invoice').'" method="post">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label for="">Pending Amount </label>
                                <input type="hidden" name="invoice_id" class="form-control" value='.$r->order_id.' readonly />
                                <input type="text" name="total_amount" class="form-control" value='.number_format($r->paying_balance).' readonly />
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <label for="">Amount Paying <span class="text text-danger">*</span> </label>
                                <input type="text" name="pay_amount" placeholder="Enter Amount" class="form-control" required />
                            </div>
                           
                          
                          
                        </div>

                        <div class="row">
                       
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary float-right">Make Payment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>  
<div class="modal fade" id="sendInvoice'.$r->order_id.'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                <h4 class="modal-title" id="myModalLabel">Add Payment</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form action="'.site_url('business/pay_invoice').'" method="post">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label for="">Subject </label>
                                <input type="hidden" name="invoice_id" class="form-control" value='.$r->order_id.' readonly />
                                <input type="text" name="subject" class="form-control" value="INVOICE[#00'.$r->order_id.']- Generated By '.$org->org_name.'" />
                            </div>
                            <div id="summernote">Hello Summernote</div>
                            
                           
                          
                          
                        </div>

                        <div class="row">
                       
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary float-right">Make Payment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>  '
                
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($sales),
            "recordsFiltered" => count($sales),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }
    public function share_invoice($orderID)
    {
        $this->data['page'] = 'Quotes';
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );
        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/share_invoice',$merger);
        $this->load->view('inc/footer');
    }
 
    

public function send_invoice(){

    $config = Array(
        'protocol' => 'smtp',
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 465, 
        'smtp_user' => 'georgemuemah@gmail.com', 
        'smtp_pass' => 'ererere',
        'mailtype' => 'html',
        'charset' => 'iso-8859-1',
        'wordwrap' => TRUE
      );
      $from_email = "georgemuemah@gmail.com";
      $to_email = "silamary904@gmail.com";
              $message = 'sdsdsdssds';
              $this->load->library('email', $config);
            $this->email->set_newline("\r\n");
            $this->email->from($from_email);
            $this->email->to($to_email);
            $this->email->subject('Resume from JobsBuddy for your Job posting');
            $this->email->message($message);
            if($this->email->send())
           {
            echo 'Email sent.';
           }
           else
          {
           show_error($this->email->print_debugger());
          }
  }   
    public function quotes()
    {
        $this->data['page'] = 'Quotes';
        $this->session->set_userdata('referred_from', current_url());

    
        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/quotes', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_quotes()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->Business_Model->quotes();

        $data = array();
        foreach ($sales as $r) {
            // $narrative = $r->narrative;
            // $active = ($r->active == 1 ? "True" : "False");
          $status= '<label class="btn btn-success btn-xs">Quoted</label>';
          
            $url = site_url('business/sales_receipt_only/' . $r->order_id);
            $url2 = site_url('business/sales_receipt_captain/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=350')";
            $action2 = "window.open('" . $url2 . "','receipt','width=350')";
            $void_sale = null;

            $this->permissions('void_sale');
           

            $discount = 0;
            if ($r->discount != null || $r->discount != '') $discount = $r->discount;

            $delete = null;
            if ($_SESSION['userid'] < 3) $delete = '<li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete Quote</a></li>';

            $captain = null;
            // $captain = '<li><a href="#" onclick="' . $action2 . '" > Print Captain Order</a></li>';

            $data[] = array(
                '<a href="' . site_url('posale/sale_edit/'. $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                '<a href="' . site_url('users/profile/' .$r->customer_supplier_id) . '"> ' . $r->customer_supplier_name . ' </a>',
            
                'KSH'.' ' .number_format((float)$r->net_amount, 2),
                'KSH'.' ' .number_format((float)$r->paying_balance, 2),
               
                // $r->eating_table_name,
                $r->date_time,
              
             
                // number_format((float)$r->paid_amount, 2),
                // number_format((float)$r->paying_balance, 2),
                // number_format((float)$discount, 2),
                // $paid,
                //$narrative,
                //$active,
                // <li ><a href="' . site_url('business/sale_invoice/' . $r->order_id) . '"> View Invoice</a></li>
                $r->date_due,
                $status,
                // <li ><a href="' . site_url('business/sale_invoice_print/' . $r->order_id) . '"> Print invoice 1 </a></li>
                // <li ><a href="' . site_url('business/sale_invoice_print2/' . $r->order_id) . '"> Print invoice 2</a></li>

                '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu p-2">
        
                                 '.$delete.'
                       
                                 <div class="dropdown-divider"></div>
                                 <li ><a href="' . site_url('business/sale_quote_print/' . $r->order_id) . '"> Print Quote </a></li>

                 
                       
                </div>
                        </ul>



                     
<div class="modal fade" id="addPayment'.$r->order_id.'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                <h4 class="modal-title" id="myModalLabel">Add Payment</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form action="'.site_url('business/pay_invoice').'" method="post">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label for="">Pending Amount </label>
                                <input type="hidden" name="invoice_id" class="form-control" value='.$r->order_id.' readonly />
                                <input type="text" name="total_amount" class="form-control" value='.number_format($r->paying_balance).' readonly />
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <label for="">Amount Paying <span class="text text-danger">*</span> </label>
                                <input type="text" name="pay_amount" placeholder="Enter Amount" class="form-control" required />
                            </div>
                           
                          
                          
                        </div>

                        <div class="row">
                       
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary float-right">Make Payment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>  '

                
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($sales),
            "recordsFiltered" => count($sales),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }
    public function complementary_sales () {
        $this->data['page'] = 'Complementary Sales';
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/complementary_sales', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_complementary_sales()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        // $sales = $this->Business_Model->sales();
        $sales = $this->Business_Model->complementary_sales();

        $data = array();
        foreach ($sales as $r) {
            // $narrative = $r->narrative;
            // $active = ($r->active == 1 ? "True" : "False");
            if ($r->paid_status == 1) $paid = 'Paid';
            elseif ($r->paid_status == 0) $paid = 'Pending';
            elseif ($r->paid_status == 2) $paid = 'Cancelled';

            $url = site_url('business/sales_receipt_only/' . $r->order_id);
            $url2 = site_url('business/sales_receipt_captain/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=350')";
            $action2 = "window.open('" . $url2 . "','receipt','width=350')";
            $void_sale = null;

            $this->permissions('void_sale');
            if($r->paying_balance > 0) {
                $void_sale = '<li><a href="#" onclick="void_sale(' . $r->order_id . ')" > Void Sale</a></li>';
            }

            $discount = 0;
            if ($r->discount != null || $r->discount != '') $discount = $r->discount;

            $delete = null;
            if ($_SESSION['userid'] < 3) $delete = '<li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete</a></li>';

            $data[] = array(
                '<a href="' . site_url('business/sale_profile/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                $r->eating_table_name,
                $r->date_time,
                $r->transaction_type_name,
                number_format((float)$r->net_amount, 2),
                number_format((float)$r->paid_amount, 2),
                number_format((float)$r->paying_balance, 2),
                number_format((float)$discount, 2),
                $paid,
                //$narrative,
                //$active,
                '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu p-2">
                        <li><a href="' . site_url('posale/sale_edit/' . $r->order_id) . '"> Edit</a></li>
                        <div class="dropdown-divider"></div>
                        <li><a href="' . site_url('business/sale_profile/' . $r->order_id) . '"> View</a></li>
                        <li><a href="' . site_url('business/sale_invoice/' . $r->order_id) . '"> Invoice</a></li>
                        <li><a href="' . site_url('business/sale_delivery_note/' . $r->order_id) . '">Delivery Note</a></li>
                        <li><a href="#" onclick="' . $action . '" > Print </a></li>
                        <li><a href="#" onclick="' . $action2 . '" > Print Captain Order</a></li>
                        '.$void_sale.'
                        <div class="dropdown-divider"></div>
                        ' . $delete . '
                    </ul>
                </div> '
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($sales),
            "recordsFiltered" => count($sales),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }

    public function voided_sales () {
        $this->data['page'] = 'Voided Sales';
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/voided_sales', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_voided_sales()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->Business_Model->voided_sales();

        $data = array();
        foreach ($sales as $r) {
            // $narrative = $r->narrative;
            // $active = ($r->active == 1 ? "True" : "False");
            if ($r->paid_status == 1) $paid = 'Paid';
            elseif ($r->paid_status == 0) $paid = 'Pending';
            elseif ($r->paid_status == 2) $paid = 'Cancelled';

            $url = site_url('business/sales_receipt_only/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=350')";
            $void_sale = null;

            $discount = 0;
            if ($r->discount != null || $r->discount != '') $discount = $r->discount;

            $delete = null;
            if ($_SESSION['userid'] < 3) $delete = '<li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete</a></li>';

            $data[] = array(
                '<a href="' . site_url('business/sale_profile/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                $r->eating_table_name,
                $r->date_time,
                $r->transaction_type_name,
                number_format((float)$r->net_amount, 2),
                number_format((float)$r->paid_amount, 2),
                number_format((float)$r->paying_balance, 2),
                number_format((float)$discount, 2),
                $paid,
                //$narrative,
                //$active,
                '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu p-2">
                        <li><a href="' . site_url('posale/sale_edit/' . $r->order_id) . '"> Edit</a></li>
                        <div class="dropdown-divider"></div>
                        <li><a href="' . site_url('business/sale_profile/' . $r->order_id) . '"> View</a></li>
                        <li><a href="' . site_url('business/sale_invoice/' . $r->order_id) . '"> Invoice</a></li>
                        <li><a href="#" onclick="' . $action . '" > Print</a></li>
                    </ul>
                </div> '
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($sales),
            "recordsFiltered" => count($sales),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }

    public function void_sale()
    {
        $orderid = $_POST['orderid'];
        $order = $this->db->where('order_id', $orderid)->get('orders')->row();
        $order_items = $this->db->where('order_id', $orderid)->get('order_items')->result();
        
        $item_ledger = array();

        foreach($order_items as $oi) {
            $this->db->query("UPDATE items_store SET available_qty = available_qty + $oi->qty WHERE store_id = '$order->org_id' AND item_id = '$oi->item_id' ");

            $item_ledger[] = array(
                "org_id" => $order->org_id,
                "item_id" => $oi->item_id,
                "qty" => $oi->qty,
                "entity_id" => $_SESSION['userid'],
                "username" => $_SESSION['username'],
                "ledger_type" => 'in',
                "table_id" => $oi->order_item_id,
                "table_name" => 'order_items',
                "narrative" => 'Voided sale. ' . $order->bill_no
            );
        }

        $this->db->insert_batch('item_ledger', $item_ledger);

        // first change order status
        $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row();
        $Sales    = $this->db->where('account_code', '700001')->get('accounts')->row(); 
        $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); 
        $Sales_tax_payable = $this->db->where('account_code', '600003')->get('accounts')->row();
        
        $credit_vouchers = array();

        // do journals of with the reduced order value(-ve and reverse)
        $credit_vouchers[] = array( // dr inventory
            "org_id"                => $_SESSION['orgid'],
            "account_id"            => $Inventory->account_id,
            "account_code"          => $Inventory->account_code,
            "account_type_id"       => $Inventory->account_type_id,
            "subaccount_type_id"    => $Inventory->subaccount_type_id,
            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
            "customer_supplier_id"  => $order->customer_supplier_id,
            "table_id"              => $order->order_id,
            "table_name"            => 'orders',
            "voucher_code"          => $order->bill_no,
            "reference"             => $order->bill_no,
            "voucher_amount"        => $order->net_amount,
            "voucher_type"          => 'dr',
            "transaction_date"      => date('Y-m-d'),
            "created_by"            => $_SESSION['userid'],
            "approved_by"           => '',
            "narrative"             => 'Voided Sale: ' . $order->bill_no,
        );
        $credit_vouchers[] = array( // dr Sales
            "org_id"                => $_SESSION['orgid'],
            "account_id"            => $Sales->account_id,
            "account_code"          => $Sales->account_code,
            "account_type_id"       => $Sales->account_type_id,
            "subaccount_type_id"    => $Sales->subaccount_type_id,
            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
            "customer_supplier_id"  => $order->customer_supplier_id,
            "table_id"              => $order->order_id,
            "table_name"            => 'orders',
            "voucher_code"          => $order->bill_no,
            "reference"             => $order->bill_no,
            "voucher_amount"        => $order->net_amount,
            "voucher_type"          => 'dr',
            "transaction_date"      => date('Y-m-d'),
            "created_by"            => $_SESSION['userid'],
            "approved_by"           => '',
            "narrative"             => 'Voided Sale: ' . $order->bill_no,
        );
        $credit_vouchers[] = array( // cr Sales_receivable
            "org_id"                => $_SESSION['orgid'],
            "account_id"            => $Sales_receivable->account_id,
            "account_code"          => $Sales_receivable->account_code,
            "account_type_id"       => $Sales_receivable->account_type_id,
            "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
            "customer_supplier_id"  => $order->customer_supplier_id,
            "table_id"              => $order->order_id,
            "table_name"            => 'orders',
            "voucher_code"          => $order->bill_no,
            "reference"             => $order->bill_no,
            "voucher_amount"        => $order->net_amount,
            "voucher_type"          => 'cr',
            "transaction_date"      => date('Y-m-d'),
            "created_by"            => $_SESSION['userid'],
            "approved_by"           => '',
            "narrative"             => 'Voided Sale: ' . $order->bill_no,
        );

        // now submit
        if (count($credit_vouchers) > 0) {
            if ($this->db->insert_batch('vouchers', $credit_vouchers)) {
                // change the order items
                $form_data = array(
                    "transaction_type_id" => 7,
                    "paying_balance" => 0,
                    "paid_status" => 1,
                    "narrative" => "Voided by " . $_SESSION['username'],
                );
                $this->db->update('orders', $form_data, array('order_id' => $orderid));

                #Trail Start
                date_default_timezone_set('Africa/Nairobi');
                $trail = array(
                    'event_name' => "void_sale",
                    'operator' => $_SESSION['userid'],
                    'username' => $_SESSION['username'],
                    'computer' => '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }',
                    'source' => 'orders',
                    'source_id' => $orderid,
                    'narrative' => json_encode($form_data),
                    'task' => json_encode($credit_vouchers),
                    "start_time" => date('Y-m-d H:m:s')
                );
                $this->db->insert('sys_logs', $trail);
            //Trail End

                $resp = array("resp" => 1, "message" => "Success");
            } else {
                $resp = array("resp" => 0, "message" => "Failed! Try again later");
            }
        } else {
            $resp = array("resp" => 2, "message" => "Failed! Data not found");
        }

        echo json_encode($resp);
    }

    public function sale_profile($orderID)
    {
        $this->data['page'] = 'Allocation Profile';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['order_payments'] = $this->Business_Model->order_payments($orderID);

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->business_users(4);

        $this->data['order_header'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);
        // $this->data['mpesa_payments'] = $this->db->where('used', 2)->get('sms_in')->result();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/sale_profile', $this->data);
        $this->load->view('inc/footer');
    }
    /** Sales End */

    /** New Sale Start */
    public function new_sale()
    {
        $this->data['page'] = 'New Sale';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();
        // $this->data['buyers'] = $this->Users_Model->business_users(4);
        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/new_sale', $this->data);
        $this->load->view('inc/footer');
    }
    /** New Sale End */


    /** New Purchase Start */
    public function new_purchase()
    {
        $this->permission_check('purchase_add');
        $this->data['page'] = 'New Purchase';
        $this->session->set_userdata('referred_from', current_url());

        // $this->data['buyers'] = $this->Users_Model->business_users(3);
        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->data['brands'] = $this->Majorselects->all_brands();
        // $this->data['payment_modes'] = $this->Majorselects->payment_modes();
        $this->data['all_attributes'] = $this->Majorselects->all_attributes();
        $this->data['all_tax_types'] = $this->Majorselects->all_tax_types();
        $this->data['all_units'] = $this->Majorselects->all_units();
        $this->data['all_items'] = $this->Business_Model->sale_purchase('purchase');

        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/new_purchase', $this->data);
        $this->load->view('inc/footer');
    }
    /** New Purchase End */

    // LPO start
    public function new_lpo()
    {
        $this->permission_check('lpo_add');
        $this->data['page'] = 'New LPO';
        $this->session->set_userdata('referred_from', current_url());

        // $this->data['buyers'] = $this->Users_Model->business_users(3);
        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->data['all_tax_types'] = $this->Majorselects->all_tax_types();
        $this->data['all_items'] = $this->Business_Model->sale_purchase('purchase');

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/new_lpo', $this->data);
        $this->load->view('inc/footer');
    }
    public function lpo_profile($orderID)
    {
        $this->data['page'] = 'LPO Profile';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        if($this->data['order_profile']->transaction_type_id != 9) redirect('business/lpos');

        $this->data['order_payments'] = $this->Business_Model->order_payments($orderID);

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        // $this->data['buyers'] = $this->Users_Model->business_users(3);
        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/lpo_profile', $this->data);
        $this->load->view('inc/footer');
    }
    public function lpos()
    {
        $this->data['page'] = 'LPOs';
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/lpos', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_lpos()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $lpos = $this->Business_Model->lpos();

        $data = array();
        foreach ($lpos as $r) {

            $url = site_url('business/sales_receipt/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=400')";

            $data[] = array(
                '<a href="' . site_url('business/lpo_profile/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                //$r->eating_table_name,
                date('d-m-Y', strtotime($r->date_time)),
                $r->transaction_type_name,
                number_format($r->net_amount, 2),
                '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                        <span class="caret"></span></button>
                        <ul class="dropdown-menu p-2">
                            <li><a href="' . site_url('business/lpo_profile/' . $r->order_id) . '">View</a></li>
                            <li><a href="#" onclick="' . $action . '" >Print</a></li>
                            <div class="dropdown-divider"></div>
                            <li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete</a></li>
                        </ul>
                    </div> 
                '
            );
        }
        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($lpos),
            "recordsFiltered" => count($lpos),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }
    // LOP end

    // Quotations Start
    public function new_quote()
    {
        $this->permission_check('quote_add');
        $this->data['page'] = 'New Quote';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->data['all_tax_types'] = $this->Majorselects->all_tax_types();
        $this->data['all_items'] = $this->Business_Model->sale_purchase('sale');

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/new_quote', $this->data);
        $this->load->view('inc/footer');
    }
    public function quote_profile($orderID)
    {
        $this->data['page'] = 'Quote Profile';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        if($this->data['order_profile']->transaction_type_id != 10) redirect('business/quotations');

        $this->data['order_payments'] = $this->Business_Model->order_payments($orderID);

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->customer_suppliers();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/quote_profile', $this->data);
        $this->load->view('inc/footer');
    }
    public function quotations()
    {
        $this->data['page'] = 'Quotations';
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/quotations', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_quotations()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $quotations = $this->Business_Model->quotations();

        $data = array();
        foreach ($quotations as $r) {

            $url = site_url('business/sales_receipt/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=400')";

            $data[] = array(
                '<a href="' . site_url('business/quote_profile/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                //$r->eating_table_name,
                date('d-m-Y', strtotime($r->date_time)),
                $r->transaction_type_name,
                number_format($r->net_amount, 2),
                '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                        <span class="caret"></span></button>
                        <ul class="dropdown-menu p-2">
                            <li><a href="' . site_url('business/lpo_profile/' . $r->order_id) . '">View</a></li>
                            <li><a href="#" onclick="' . $action . '" >Print</a></li>
                            <div class="dropdown-divider"></div>
                            <li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete</a></li>
                        </ul>
                    </div> 
                '
            );
        }
        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($quotations),
            "recordsFiltered" => count($quotations),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }
    // Quotations End

    /** Payments Start */
    public function payments()
    {
        $this->permission_check('payment_add');
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Payments';

        $this->data['payments'] = $this->Business_Model->payments();
        #var_dump($this->data['payments']); exit();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/payments', $this->data);
        $this->load->view('inc/footer');
    }
    /** Payments End */

    /* Purchase Start */
    public function purchases()
    {
        $this->data['page'] = 'Purchases';
        $this->session->set_userdata('referred_from', current_url());

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/purchases', $this->data);
        $this->load->view('inc/footer');
    }
    public function all_purchases()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $purchases = $this->Business_Model->purchases();

        $data = array();
        foreach ($purchases as $r) {
            // $narrative = $r->narrative;
            // $active = ($r->active == 1 ? "True" : "False");
            if ($r->paid_status == 1) $paid = 'Paid';
            elseif ($r->paid_status == 0) $paid = 'Pending';
            elseif ($r->paid_status == 2) $paid = 'Cancelled';

            $paid_amount = 0;
            $paid_amount = $this->db->select_sum('payment_amount')->where('order_id', $r->order_id)->get('order_payments')->row('payment_amount');

            $url = site_url('business/sales_receipt/' . $r->order_id);
            $action = "window.open('" . $url . "','receipt','width=400')";

            $data[] = array(
                '<a href="' . site_url('business/purchase_profile/' . $r->order_id) . '"> ' . $r->bill_no . ' </a>',
                $r->customer_supplier_name,
                //$r->eating_table_name,
                date('d-m-Y', strtotime($r->date_time)),
                $r->transaction_type_name,
                number_format($r->net_amount, 2),
                number_format($paid_amount, 2),
                number_format($r->paying_balance, 2),
                $paid,
                //$narrative,
                //$active,
                '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                        <span class="caret"></span></button>
                        <ul class="dropdown-menu p-2">
                            <li><a href="' . site_url('business/purchase_profile/' . $r->order_id) . '">View</a></li>
                            <li><a href="#" onclick="' . $action . '" >Print</a></li>
                            <div class="dropdown-divider"></div>
                            <li><a href="' . site_url('delete/order/' . $r->order_id) . '"> Delete</a></li>
                        </ul>
                    </div> 
                '
            );
        }
        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($purchases),
            "recordsFiltered" => count($purchases),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }
    public function purchase_profile($orderID)
    {
        $this->data['page'] = 'Purchase Profile';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        $this->data['order_payments'] = $this->Business_Model->order_payments($orderID);

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->business_users(3);

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/purchase_profile', $this->data);
        $this->load->view('inc/footer');
    }
    /* Purchase End */

    /** Cash Purchase Start */
    public function cash_purchase()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['brands_models'] = $this->Majorselects->brands_models();
        $this->data['payment_modes'] = $this->Majorselects->payment_modes();
        $this->data['buyers'] = $this->Users_Model->business_users(4);

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/cash_purchase', $this->data);
        $this->load->view('inc/footer');
    }
    /** Cash Purchase End */
    
    /** Credit Purchase Start */
    public function credit_purchase()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['brands_models'] = $this->Majorselects->brands_models();
        $this->data['payment_modes'] = $this->Majorselects->payment_modes();
        $this->data['buyers'] = $this->Users_Model->business_users(4);

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/credit_purchase', $this->data);
        $this->load->view('inc/footer');
    }
    /** Credit Purchase End */
    #===========================================================================


    ##request items start
    public function item_request()
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Item Request';

        $this->data['item_request_list'] = $this->Business_Model->item_request_list();
        $this->data['orgs'] = $this->Majorselects->all_orgs();

        if ($_SESSION['superuser'] == 1 || $_SESSION['userrole'] == 1) {
            $this->data['all_items'] = $this->Business_Model->sale_purchase('all');

            $this->load->view('inc/admin_header', $this->data);
            $this->load->view('business/item_request', $this->data);
            $this->load->view('inc/footer');
        } else {
            $this->data['all_items'] = $this->Business_Model->sale_purchase('bar');

            $this->load->view('inc/pos_header', $this->data);
            $this->load->view('business/item_request', $this->data);
            $this->load->view('inc/footer');
        }
    }
    ##request items end
    public function add_item_request()
    {
        $itemd = $this->db->where('item_store_id', $_POST['item_store_id'])->get('items_store')->row();

        $form_data = array(
            "entity_id"         => $_SESSION['userid'],
            "item_store_id"     => $this->input->post("item_store_id"),
            "item_id"           => $itemd->item_id,
            "store_id"          => $itemd->store_id,
            "qty"               => $this->input->post("qty"),
            "request_date"      => $this->input->post("request_date"),
            "active"            => 0,
            "narrative"         => $this->input->post("narrative")
        );
        if ($this->Inserts->insert_data('item_requests', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Request successfully made.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Item request failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function update_item_request($id)
    {
        $form_data = array(
            "entity_id"         => $_SESSION['userid'],
            "item_id"           => $this->input->post("item_id"),
            "qty"               => $this->input->post("qty"),
            "request_date"      => $this->input->post("request_date"),
            "active"            => 0,
            "narrative"         => $this->input->post("narrative")
        );
        $condition = array("item_request_id" => $id);

        if ($this->Inserts->update_data('item_requests', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function approve_item_request($id)
    {
        $form_data = array(
            "active" => 1,
            "approver_id" => $_SESSION['userid']
        );
        $condition = array("item_request_id" => $id);

        if ($this->db->update('item_requests', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully approved. You can move the stock now below.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            //redirect($this->session->userdata('referred_from'));
            redirect(site_url('business/item_request'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function delete_itemrequest($id)
    {
        if ($this->db->query("DELETE FROM item_requests WHERE item_request_id = '$id' ")) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully deleted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Deletion failed. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    #===========================================================================

    ## Place order start
    public function place_order()
    {
        $resp = null;
        $lastID = null;
        $message = null;        
        $print_option = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row('print_option');
        $org = $this->db->where('org_id',1)->get('orgs')->row();

        // purchase /sale order type
        $order_type = $_POST['order_type'];
       

        // customer id
        $customer_supplier_id = 0; //walk-in customer by default

        // get shift
        $shiftid = null;
        $shift = $this->db->where('active',1)->get('work_shifts')->row();
        if($shift) $shiftid = $shift->id;

        // get room
        $roomid = null;
        if(isset($_POST['room_id'])) $roomid = $_POST['room_id'];
        // get room booking
        $bookingid = null; // this is just the orderid with the transaction type of 'Room Bookings'
        if(isset($_POST['booking_id'])) {
            $bookingid = $_POST['booking_id'];
            // get customerid
            $customer_supplier_id = $this->db->where('order_id', $bookingid)->get('orders')->row('customer_supplier_id');
        }

        if(isset($_POST['complementary_sale'])) $complementary_sale = $_POST['complementary_sale'];

        date_default_timezone_set('Africa/Nairobi');
        $paidStatus = 0; #defult is: not paid
        $transactionType = trim($this->input->post('transaction_type_id'));
        $c_id = trim($this->input->post('customer_id'));
        $payment_mode_id = (isset($_POST['payment_mode_id'])) ? $_POST['payment_mode_id'] : null;
        $other_reference = (isset($_POST['reference'])) ? $this->input->post('reference') : null;
        $tt_tax = $this->input->post('itemstax');
        $total_order = $this->input->post('total');
        $paid_amount = (isset($_POST['paid_amount'])) ? $_POST['paid_amount'] : 0;        
        $change_return = (isset($_POST['change_return'])) ? $_POST['change_return'] : 0;
        $paying_balance = (isset($_POST['paying_balance'])) ? $_POST['paying_balance'] : $_POST['total'];
        $discount = (isset($_POST['discount'])) ? $_POST['discount'] : 0;
        if ($discount == null || $discount == '') $discount = 0;
        $total_order = $total_order - $discount;

        // if($transactionType == 1) $paidStatus = 1;
        if (($total_order - $paid_amount) <= 0) {
            $paidStatus = 0;
        }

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


        if ($this->input->post('customer_id') != 0) {
            //assign the ID appropriately
            $customer_supplier_id = trim($this->input->post('customer_id'));
        } else{
            $customer_supplier_id = 0;  
        }

        // do the loyalty points
        $points = floor($total_order / 100);

        if($complementary_sale == 'complementary_sale') {
            $transactionType = 8;
            $paidStatus = 1;
            $discount = $change_return = $paying_balance = 0;
            $paid_amount = $total_order;
        }

        $form_data = array(
            "bill_no"             => $code,
            "shift_id"            => $shiftid,
            "type"             =>$this->input->post('type'), 
            "customer_id"             =>$c_id,
            "date_due"             =>$this->input->post('date_due'), 
            "customer_id"             =>$c_id,
            "org_id"              => $this->input->post('store_id'), //defaulrt
            "entity_id"           => $_SESSION['userid'],
            "transaction_type_id" => $transactionType,
            "customer_supplier_id" =>$customer_supplier_id,
            "eating_table_id"     => $eating_table_id,
            "tax_charge"          => $tt_tax,
            "service_charge"      => 0,
            "reference"           => $other_reference,
            "date_time"           => $this->input->post('invoice_date'), 
            "payment_mode_id"     => $payment_mode_id,
            "paid_amount"         => $paid_amount,
            "paying_balance"      => $paying_balance,
            "change_return"       => $change_return,
            "discount"            => $discount,
            "net_amount"          => $total_order,
            "paid_status"         => $paidStatus,
            "points"              => $points,
            "narrative"             =>$this->input->post('narrative'), 
        );

        $this->db->trans_start();
        $tt_buying_price = 0;
        if ($this->db->insert('orders', $form_data)) {
            $lastID = $this->db->insert_id();
            $order_id = $lastID;

            if ($paying_balance > 0) {
                if($org->table_option == 'Restricted') {
                    // mark the table as inactive/booked to avoid rebooking before the bill is cleared
                    $this->db->update('eating_tables', array('active' => 0), array('eating_table_id' => $eating_table_id));
                }
            }

            $arrLength = COUNT($_POST['item']);
            $order_data = array();
            $item_ledger = array();
            $batch_items = array();
            $total_discount = 0;
            $batch_codes = $expiry_dates = null;
            for ($lp = 0; $lp < $arrLength; $lp++) {
                $discount = $discount_percentage = 0;

                $tt_buying_price += $_POST['amount'][$lp];

                $tType = $this->db->where('transaction_type_id', $transactionType)->get('transaction_types')->row();

                // item ledger
                if($transactionType == 1 || $transactionType == 3 || $transactionType == 8) {
                    //sale
                    // get discount
                    if(isset($_POST['disc'][$lp])) {
                        $discount_percentage = $_POST['disc'][$lp];
                        $actual_price = $_POST['rateb'][$lp];
                        $discount = $actual_price * ($discount_percentage/100);
                        $total_discount += $discount;
                    }

                    $item_ledger[] = array(
                        "org_id" => $_POST['store_id'],
                        "item_id" => $_POST['item'][$lp],
                        "qty" => $_POST['qty'][$lp],
                        "entity_id" => $_SESSION['userid'],
                        "username" => $_SESSION['username'],
                        "ledger_type" => 'out',
                        "table_id" => $order_id,
                        "table_name" => 'orders',
                        "narrative" => $tType->transaction_type_name,
                    );

                    // get and reduce the batch balances
                    $batches = $this->db->select('id, batch_balance, batch_code, expiry_date')
                                        ->from('item_batches')
                                        ->where('item_id', $_POST['item'][$lp])
                                        ->where('batch_balance > 0')
                                        ->order_by('time_stamp asc')
                                        ->get()->result();

                    $batch_balance = 0;
                    $item_qty = $_POST['qty'][$lp];
                    $batch_codes = $expiry_dates = null;
                    foreach($batches as $batch) {                        
                        $batch_balance = $batch->batch_balance;
                        if($batch_balance == $item_qty) {
                            // reduce to 0 and break
                            $this->db->query("UPDATE item_batches SET batch_balance = 0 WHERE id = '$batch->id' ");
                            $batch_codes .= $batch->batch_code . ',';
                            $expiry_dates .= $batch->expiry_dates . ',';
                            break;
                        } elseif($batch_balance > $item_qty) {
                            // reduce item_qty to 0 and break
                            $this->db->query("UPDATE item_batches SET batch_balance = (batch_balance - $item_qty) WHERE id = '$batch->id' ");
                            $batch_codes .= $batch->batch_code . ',';
                            $expiry_dates .= $batch->expiry_date . ',';
                            break;
                        } elseif($batch_balance < $item_qty) {
                            // reduce batch balance to 0
                            $this->db->query("UPDATE item_batches SET batch_balance = 0 WHERE id = '$batch->id' ");
                            $batch_codes .= $batch->batch_code . ',';
                            $expiry_dates .= $batch->expiry_dates . ',';
                            // reduce item_qty and continue with the new item_qty
                            $item_qty = $item_qty - $batch_balance;
                        }                        
                    }

                } elseif ($transactionType == 2 || $transactionType == 4) {
                    //purchase
                    $item_ledger[] = array(
                        "org_id" => $_POST['store_id'],
                        "item_id" => $_POST['item'][$lp],
                        "qty" => $_POST['qty'][$lp],
                        "entity_id" => $_SESSION['userid'],
                        "username" => $_SESSION['username'],
                        "ledger_type" => 'in',
                        "table_id" => $order_id,
                        "table_name" => 'orders',
                        "narrative" => $tType->transaction_type_name
                    );

                    $batch_items[] = array(
                        "org_id" => $_SESSION['orgid'],
                        "store_id" => $_POST['store_id'],
                        "item_id" => $_POST['item'][$lp],
                        "batch_code" => $code,
                        "batch_qty" => $_POST['qty'][$lp],
                        "batch_balance" => $_POST['qty'][$lp],
                        "expiry_date" => $_POST['expiry'][$lp],
                    );
                } elseif ($transactionType == 10) {
                    // new quote
                    // get discount
                    if(isset($_POST['disc'][$lp])) {
                        $discount_percentage = $_POST['disc'][$lp];
                        $actual_price = $_POST['rateb'][$lp];
                        $qty = $_POST['qty'][$lp];
                        $discount = $qty * $actual_price * ($discount_percentage/100);
                        $total_discount += $discount;
                    }
                } else {
                    // no item ledger
                }
                
                // ******************************************************* //
                $order_data[] = array(
                    "order_id" => $order_id,
                    "store_id" => $_POST['store_id'],
                    "transaction_type_id" => $transactionType,
                    "item_id" => $_POST['item'][$lp],

                    "qty" => $_POST['qty'][$lp],
                    "tax_id" => $_POST['tax'][$lp],
                    "tax_rate" => (isset($_POST['taxid'][$lp])) ? $_POST['taxid'][$lp] : null,
                    "buying_price" => (isset($_POST['buying_price'][$lp])) ? $_POST['buying_price'][$lp] : $_POST['rate'][$lp],
                    "rate" => $_POST['rate'][$lp],
                    "amount" => $_POST['amount'][$lp],
                    "expiry_date" => ($transactionType == 2 || $transactionType == 4) ? $_POST['expiry'][$lp] : null, // applies for only purchases
                    "entity_id" => $_SESSION['userid'],

                    "expiry_date" => $expiry_dates,
                    "batch_codes" => $batch_codes,

                    "discount" => $discount,
                    "discount_percentage" => $discount_percentage,
                );

            }

            if ($this->db->insert_batch('order_items', $order_data)) {
                // insert batch 
                if(count($batch_items) > 0) {
                    $this->db->insert_batch('item_batches', $batch_items);
                }
                // do the item ledger
                if(count($item_ledger) > 0) {
                    $this->db->insert_batch('item_ledger', $item_ledger);
                }
                // update total discount
                $this->db->where('order_id', $order_id)->update('orders', array('discount' => $total_discount));
                
                $resp = 1;
                $message = 'Transaction Completed';
            } else {
                // delete the transactions
                $cond = array("order_id" => $order_id);
                $this->db->delete('orders', $cond);
                $this->db->delete('order_items', $cond);
                $resp = 3;
                $message = json_encode($this->db->error());
            }

            #Trail Start
            $trail_data = array(
                "order" => $form_data,
                "order_items" => $order_data,
            );
            date_default_timezone_set('Africa/Nairobi');
            $trail = array(
                'event_name' => "add_sale_order",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }',
                'source' => 'orders',
                'source_id' => $order_id,
                'narrative' => json_encode($trail_data),
                'task' => json_encode($trail_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);
            //Trail End

            $thisDate = date('Y-m-d');

            // accounting start  *************************************
            $credit_vouchers = array();

            $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row();

            if ($order_type == 'purchase') {
                // Raise the transaction if purchase
                $Purchase_Tax_Receivable = $this->db->where('account_code', '500003')->get('accounts')->row(); //dr
                $Purchases    = $this->db->where('account_code', '800001')->get('accounts')->row(); //dr
                $Purchase_payable = $this->db->where('account_code', '600001')->get('accounts')->row(); //cr

                $credit_vouchers[] = array( // dr inventory
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Inventory->account_id,
                    "account_code"          => $Inventory->account_code,
                    "account_type_id"       => $Inventory->account_type_id,
                    "subaccount_type_id"    => $Inventory->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $order_id,
                    "table_name"            => 'orders',
                    "voucher_code"          => $code,
                    "reference"             => $other_reference,
                    "voucher_amount"        => $tt_buying_price,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase: ' . $code,
                );
                $credit_vouchers[] = array( // dr Purchases
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Purchases->account_id,
                    "account_code"          => $Purchases->account_code,
                    "account_type_id"       => $Purchases->account_type_id,
                    "subaccount_type_id"    => $Purchases->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $order_id,
                    "table_name"            => 'orders',
                    "voucher_code"          => $code,
                    "reference"             => $other_reference,
                    "voucher_amount"        => $tt_buying_price,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase: ' . $code,
                );
                $credit_vouchers[] = array( // cr Purchase_payable
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Purchase_payable->account_id,
                    "account_code"          => $Purchase_payable->account_code,
                    "account_type_id"       => $Purchase_payable->account_type_id,
                    "subaccount_type_id"    => $Purchase_payable->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $order_id,
                    "table_name"            => 'orders',
                    "voucher_code"          => $code,
                    "reference"             => $other_reference,
                    "voucher_amount"        => $tt_buying_price,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase: ' . $code,
                );
                $this->db->insert_batch('vouchers', $credit_vouchers);
            } elseif ($order_type == 'sale') {
                // save loyalty points iff a sale
                $this->db->query(" UPDATE entitys SET loyalty_points = loyalty_points + $points WHERE entity_id = $customer_supplier_id ");

                // Raise the transaction if sale
                $Sales = $this->db->where('account_code', '700001')->get('accounts')->row(); //cr
                $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); //dr
                $Sales_tax_payable = $this->db->where('account_code', '600003')->get('accounts')->row(); //cr
                $Sales_discount = $this->db->where('account_code', '800005')->get('accounts')->row(); //dr

                $credit_vouchers[] = array( // cr inventory
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Inventory->account_id,
                    "account_code"          => $Inventory->account_code,
                    "account_type_id"       => $Inventory->account_type_id,
                    "subaccount_type_id"    => $Inventory->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $order_id,
                    "table_name"            => 'orders',
                    "voucher_code"          => $code,
                    "reference"             => $other_reference,
                    "voucher_amount"        => $tt_buying_price - $discount,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Sale: ' . $code,
                );

                if($complementary_sale == 'complementary_sale') {
                    $complementary = $this->db->where('account_code', '800007')->get('accounts')->row();
                    $credit_vouchers[] = array( // dr Complementary Order (Expense)
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $complementary->account_id,
                        "account_code"          => $complementary->account_code,
                        "account_type_id"       => $complementary->account_type_id,
                        "subaccount_type_id"    => $complementary->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "shift_id"              => $shiftid,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $tt_buying_price - $discount,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'New Complementary Order: ' . $code,
                    );
                } else {
                    // just do the normal postings if this is an ordinary sale
                    $credit_vouchers[] = array( // cr Sales
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Sales->account_id,
                        "account_code"          => $Sales->account_code,
                        "account_type_id"       => $Sales->account_type_id,
                        "subaccount_type_id"    => $Sales->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "shift_id"              => $shiftid,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $tt_buying_price - $discount,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'New Sale: ' . $code,
                    );
                    $credit_vouchers[] = array( // dr Sales_receivable
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Sales_receivable->account_id,
                        "account_code"          => $Sales_receivable->account_code,
                        "account_type_id"       => $Sales_receivable->account_type_id,
                        "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "shift_id"              => $shiftid,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $tt_buying_price - $discount,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'New Sale: ' . $code,
                    );
                    if ($tt_tax > 0) {
                        // only apply if there exist tax
                        $credit_vouchers[] = array( // cr Sales_tax_payable
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Sales_tax_payable->account_id,
                            "account_code"          => $Sales_tax_payable->account_code,
                            "account_type_id"       => $Sales_tax_payable->account_type_id,
                            "subaccount_type_id"    => $Sales_tax_payable->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "shift_id"              => $shiftid,
                            "table_id"              => $order_id,
                            "table_name"            => 'orders',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $tt_tax,
                            "voucher_type"          => 'cr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Sale: ' . $code,
                        );
                    }
                    if ($discount > 0) {
                        // only apply if there exist discount
                        $credit_vouchers[] = array( // dr Sales Discount
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Sales_discount->account_id,
                            "account_code"          => $Sales_discount->account_code,
                            "account_type_id"       => $Sales_discount->account_type_id,
                            "subaccount_type_id"    => $Sales_discount->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "shift_id"              => $shiftid,
                            "table_id"              => $order_id,
                            "table_name"            => 'orders',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $total_discount,
                            "voucher_type"          => 'dr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Sale: ' . $code,
                        );
                    }
                }

                $this->db->insert_batch('vouchers', $credit_vouchers);
            }

            // if payment is done, then record the transaction
            if ($paid_amount > 0 && $payment_mode_id != null) {
                $sale_vouchers = array();
                $Paying_Account = $this->db->where('account_id', $payment_mode_id)->get('accounts')->row(); // receiving/expensing account

                // post this to order_payments table
                $order_payments = array(
                    "entity_id"             => $_SESSION['userid'],
                    "order_id"              => $order_id,
                    "account_id"            => $payment_mode_id,
                    "payment_amount"        => $paid_amount,
                    "payment_date"          => $thisDate,
                    "transaction_code"      => $code,
                    "other_reference"       => $other_reference,
                    "bank_account_number"   => '',
                    "check_number"          => '',
                    "check_maturity_date"   => '',
                    "paid_by"               => $customer_supplier_id,
                    "narrative"             => ($order_type == 'purchase') ? 'Purchase payment; cash.' : 'Sale payment; cash.'
                );
                if ($this->db->insert('order_payments', $order_payments)) {
                    $payment_id = $this->db->insert_id();

                    if ($order_type == 'purchase') {
                        // now do the dr cr
                        if ($Paying_Account) :
                            $sale_vouchers[] = array( // cr Paying_Account
                                "org_id"                => $_SESSION['orgid'],
                                "account_id"            => $Paying_Account->account_id,
                                "account_code"          => $Paying_Account->account_code,
                                "account_type_id"       => $Paying_Account->account_type_id,
                                "subaccount_type_id"    => $Inventory->subaccount_type_id,
                                "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                                "customer_supplier_id"  => $customer_supplier_id,
                                "table_id"              => $payment_id,
                                "table_name"            => 'order_payments',
                                "voucher_code"          => $code,
                                "reference"             => $other_reference,
                                "voucher_amount"        => $paid_amount,
                                "voucher_type"          => 'cr',
                                "transaction_date"      => $thisDate,
                                "created_by"            => $_SESSION['userid'],
                                "approved_by"           => '',
                                "narrative"             => 'New Purchase Payment: ' . $code,
                            );
                        endif;
                        $sale_vouchers[] = array( // cr Purchases
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Purchases->account_id,
                            "account_code"          => $Purchases->account_code,
                            "account_type_id"       => $Purchases->account_type_id,
                            "subaccount_type_id"    => $Purchases->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "table_id"              => $payment_id,
                            "table_name"            => 'order_payments',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $paid_amount,
                            "voucher_type"          => 'cr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Purchase Payment: ' . $code,
                        );
                        $sale_vouchers[] = array( // dr Purchase_payable
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Purchase_payable->account_id,
                            "account_code"          => $Purchase_payable->account_code,
                            "account_type_id"       => $Purchase_payable->account_type_id,
                            "subaccount_type_id"    => $Purchase_payable->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "table_id"              => $payment_id,
                            "table_name"            => 'order_payments',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $paid_amount,
                            "voucher_type"          => 'dr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Purchase Payment: ' . $code,
                        );
                    } elseif ($order_type == 'sale') {
                        if ($Paying_Account) :
                            $sale_vouchers[] = array( // dr Paying_Account
                                "org_id"                => $_SESSION['orgid'],
                                "account_id"            => $Paying_Account->account_id,
                                "account_code"          => $Paying_Account->account_code,
                                "account_type_id"       => $Paying_Account->account_type_id,
                                "subaccount_type_id"    => $Inventory->subaccount_type_id,
                                "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                                "customer_supplier_id"  => $customer_supplier_id,
                                "shift_id"              => $shiftid,
                                "table_id"              => $payment_id,
                                "table_name"            => 'order_payments',
                                "voucher_code"          => $code,
                                "reference"             => $other_reference,
                                "voucher_amount"        => $paid_amount,
                                "voucher_type"          => 'dr',
                                "transaction_date"      => $thisDate,
                                "created_by"            => $_SESSION['userid'],
                                "approved_by"           => '',
                                "narrative"             => 'New Sale Payment: ' . $code,
                            );
                        endif;
                        $sale_vouchers[] = array( // dr Sales
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Sales->account_id,
                            "account_code"          => $Sales->account_code,
                            "account_type_id"       => $Sales->account_type_id,
                            "subaccount_type_id"    => $Sales->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "shift_id"              => $shiftid,
                            "table_id"              => $order_id,
                            "table_name"            => 'orders',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $tt_buying_price,
                            "voucher_type"          => 'dr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Sale: ' . $code,
                        );
                        $sale_vouchers[] = array( // cr Sales_receivable
                            "org_id"                => $_SESSION['orgid'],
                            "account_id"            => $Sales_receivable->account_id,
                            "account_code"          => $Sales_receivable->account_code,
                            "account_type_id"       => $Sales_receivable->account_type_id,
                            "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                            "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                            "customer_supplier_id"  => $customer_supplier_id,
                            "shift_id"              => $shiftid,
                            "table_id"              => $order_id,
                            "table_name"            => 'orders',
                            "voucher_code"          => $code,
                            "reference"             => $other_reference,
                            "voucher_amount"        => $tt_buying_price,
                            "voucher_type"          => 'cr',
                            "transaction_date"      => $thisDate,
                            "created_by"            => $_SESSION['userid'],
                            "approved_by"           => '',
                            "narrative"             => 'New Sale: ' . $code,
                        );
                    }

                    $this->db->insert_batch('vouchers', $sale_vouchers);
                } else {
                    // payment not received
                }
            }

            if ($customer_supplier_id != 0 && $transactionType != 10) {
                // send sms only if not walk-in
                $phone = $this->db->where('entity_id', $customer_supplier_id)->get('entitys')->row('phone');
                $sent = 0;
                $smsmessage = null;
                if ($order_type == 'purchase') {
                    $smsmessage = $code . '. Purchase has been made successfully.';
                } elseif ($order_type == 'sale') {
                    $diff_x = $total_order - $paid_amount;
                    $smsmessage = $code . '. Order amount ' . $total_order . ', balance ' . $diff_x;
                } elseif ($order_type == 'quote') {
                    $diff_x = $total_order;
                    // get quote items
                    $quote_items = $this->db->select('a.order_item_id, a.rate, a.qty, a.amount, b.barcode, b.item_name')
                                            ->from('order_items as a')
                                            ->join('items as b', 'a.item_id = b.item_id')
                                            ->where('a.order_id', $order_id)
                                            ->get()->result();
                    $items_list = null;
                    foreach($quote_items as $qi) {
                        $items_list .= $qi->item_name . ' QTY:' . $qi->qty . 'Amount:' . $qi->amount.'. ';
                    }
                    $smsmessage = $code . '. Qoute Amount:' . $total_order . '. ' . $items_list;
                }

                // if($this->data['credo'] > 0) 
                $sent = 0;
                $sms_data = array(
                    "org_id" => $_SESSION['orgid'],
                    "entity_id" => $_SESSION['userid'],
                    "template_id" => 1,
                    "table_id" => $order_id,
                    "table_name" => 'orders',
                    "code" => $code,
                    "phone" => $phone,
                    "message" => $smsmessage,
                    "sent" => $sent,
                    "narrative" => $order_type,
                );
                $this->db->insert('sms', $sms_data);
            }
            // accounting end *************************************            

        } else {
            #order not created
            $resp = 2;
            $message = json_encode($this->db->error());
            //$message = json_encode($this->db->last_query());
        }

        $respose = array(
            "resp" => $resp,
            "message" => $message,
            "last_id" => $lastID,
            "print_option" => $print_option,
        );

        $this->db->trans_complete(); 

        echo json_encode($respose);
    }
    ## Place order end
 ## Place order start
 public function pay_invoice()
 {
     $resp = null;
     $message = null; 
    
     $or = $this->db->where('order_id', $this->input->post('invoice_id'))->get('orders')->row();
$paid_am=$or->paid_amount;
     $total=$or->paying_balance;
     $i_id =$this->input->post('invoice_id');

     $io = $this->input->post('pay_amount');
     $paid =$paid_am+$io;
     $balance=$total-$io;
     if($balance==0){
        $status=1;
     }else{
        $status=0;   
     }
   
     $this->db->update('orders', array('paid_amount' => $paid,'paying_balance' => $balance,'paid_status' => $status), array('order_id' =>$i_id));
        
     $this->session->set_flashdata('alert', '<div class="alert alert-success">Payment Made<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
     redirect('business/sales');
    }
    ## Update sale order start
    public function update_sale_order($id)
    {

        $resp = null;
        $lastID = null;
        $message = null;
        $print_option = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row('print_option');

        $order = $this->db->where('order_id', $id)->get('orders')->row();

        date_default_timezone_set('Africa/Nairobi');

        $tt_tax = $this->input->post('itemstax');
        $total_order = $this->input->post('total');
        $initial_order_value = $order->net_amount;

        $eating_table_id = $this->input->post('eating_table_id');
        $code = $order->bill_no;
        $other_reference = $order->reference;
        $customer_supplier_id = $order->customer_supplier_id;

        $total_paid = 0;
        $total_paid = $this->db->select_sum('payment_amount')->where('order_id', $id)->get('order_payments')->row('payment_amount');

        $paying_balance = $total_order - $total_paid;

        $form_data = array(
            "bill_no"             => $code,
            "org_id"              => $order->org_id, //defaulrt
            "entity_id"           => $_SESSION['userid'],
            "customer_supplier_id" => $customer_supplier_id,
            "eating_table_id"     => $eating_table_id,
            "tax_charge"          => $tt_tax,
            "service_charge"      => 0,
            "paying_balance"      => $paying_balance,
            // "change_return"       => $this->input->post('change_return'),
            // "discount"            => $this->input->post('discount'),
            "net_amount"          => $total_order,
            "narrative"           => $this->input->post('narrative'),
        );

        $tt_buying_price = 0;
        if ($this->db->update('orders', $form_data, array('order_id' => $id))) {
            $order_id = $id;

            #Trail Start
            date_default_timezone_set('Africa/Nairobi');
            $trail = array(
                'event_name' => "update_sale_order",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }',
                'source' => 'orders',
                'source_id' => $id,
                'narrative' => json_encode($form_data),
                'task' => json_encode($form_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);
            //Trail End

            // delete initial order items
            // $this->db->delete('order_items', array('order_id'=>$id));
            // just add these new items

            $arrLength = COUNT($_POST['item']);
            $order_data = array();
            for ($lp = 0; $lp < $arrLength; $lp++) {

                // skip if old items
                if ($_POST['is_editted'][$lp] == 0) continue;

                // assing session new print_session
                $_SESSION['print_session'] = $_POST['print_session'][$lp];

                $order_data[] = array(
                    "order_id" => $order_id,
                    "store_id" => $order->org_id,
                    "transaction_type_id" => $order->transaction_type_id,
                    "item_id" => $_POST['item'][$lp],

                    "qty" => $_POST['qty'][$lp],
                    "tax_id" => $_POST['tax'][$lp],
                    "buying_price" => (isset($_POST['buying_price'][$lp])) ? $_POST['buying_price'][$lp] : $_POST['rate'][$lp],
                    "rate" => $_POST['rate'][$lp],
                    "amount" => $_POST['amount'][$lp],

                    "is_editted" => $_POST['is_editted'][$lp],
                    "print_session" => $_POST['print_session'][$lp],
                    "entity_id" => $_SESSION['userid'],
                );

                $tt_buying_price += $_POST['amount'][$lp];
            }

            if(count($order_data) > 0) {
                if ($this->db->insert_batch('order_items', $order_data)) {
                    $resp = 1;
                    $message = 'Transaction Completed';
                } else {
                    // delete the transactions
                    $cond = array("order_id" => $order_id);
                    $this->db->delete('orders', $cond);
                    $this->db->delete('order_items', $cond);
                    $resp = 3;
                    $message = json_encode($this->db->error());
                }
    
                $thisDate = date('Y-m-d');
    
                // accounting start  *************************************
                $total_order = $this->input->post('total');
                $initial_order_value = $order->net_amount;
                $order_difference = $total_order - $initial_order_value;
    
                $credit_vouchers = array();
    
                $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row();
                $Sales    = $this->db->where('account_code', '700001')->get('accounts')->row(); //cr
                $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); //dr
                $Sales_tax_payable = $this->db->where('account_code', '600003')->get('accounts')->row(); //cr
    
                if ($order_difference == 0) {
                    // do not do the journals
                } elseif ($order_difference > 0) {
                    // do journals of with the increased order value(+ve and straight forward)
                    $credit_vouchers[] = array( // cr inventory
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Inventory->account_id,
                        "account_code"          => $Inventory->account_code,
                        "account_type_id"       => $Inventory->account_type_id,
                        "subaccount_type_id"    => $Inventory->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $order_difference,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                    $credit_vouchers[] = array( // cr Sales
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Sales->account_id,
                        "account_code"          => $Sales->account_code,
                        "account_type_id"       => $Sales->account_type_id,
                        "subaccount_type_id"    => $Sales->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => $order_difference,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                    $credit_vouchers[] = array( // dr Sales_receivable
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
                        "voucher_amount"        => $order_difference,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                } elseif ($order_difference < 0) {
                    // do journals of with the reduced order value(-ve and reverse)
                    $credit_vouchers[] = array( // dr inventory
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Inventory->account_id,
                        "account_code"          => $Inventory->account_code,
                        "account_type_id"       => $Inventory->account_type_id,
                        "subaccount_type_id"    => $Inventory->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => -1 * $order_difference,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                    $credit_vouchers[] = array( // dr Sales
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Sales->account_id,
                        "account_code"          => $Sales->account_code,
                        "account_type_id"       => $Sales->account_type_id,
                        "subaccount_type_id"    => $Sales->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $customer_supplier_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $code,
                        "reference"             => $other_reference,
                        "voucher_amount"        => -1 * $order_difference,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                    $credit_vouchers[] = array( // cr Sales_receivable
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
                        "voucher_amount"        => -1 * $order_difference,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Editted Sale: ' . $code,
                    );
                }
    
                // now submit
                if (count($credit_vouchers) > 0){
                    $this->db->insert_batch('vouchers', $credit_vouchers);
                }
                // accounting end *************************************   
            } else {
                // no new item available in array
            }
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Order Successfuly Updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
        } else {
            #order not created
            $resp = 2;
            $message = json_encode($this->db->error());
            //$message = json_encode($this->db->last_query());
        }
        $respose = array(
            "resp" => $resp,
            "message" => $message,
            "last_id" => $lastID,
            "print_option" => $print_option,
        );

        // echo '{ "resp" : "' . $resp . '", "message" : "' . $message . '", "last_id" : "' . $lastID . '" }';
        echo json_encode($respose);
    }
    ## Update sale order end

    ## Create Invoice start
    public function create_invoice()
    {
        #get the person making the order

        $resp = null;
        $lastID = null;
        $message = null;

        $paidStatus = trim($this->input->post('paidStatus'));
        $transactionType = 5;

        #generate the code
        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        #get last order id
        $data['last_order'] = $this->Majorselects->last_order();
        $last_order = null;
        foreach ($data['last_order'] as $lh_id) $last_order = $lh_id->order_id;

        $code = 'P' . $day . 'B' . $last_order . $random_code;

        $code = substr($code, 0, 10); #get the final code to a string of 10 characters
        #End of code generation

        $customer_supplier_id = 0; //walk-in customer by default

        if ($this->input->post('cutomer_supplier_id') !== null) {
            //assign the ID appropriately
            $customer_supplier_id = trim($this->input->post('cutomer_supplier_id'));
        }

        $form_data = array(
            "bill_no"             => $code,
            "org_id"              => $_SESSION['orgid'],
            "entity_id"           => $_SESSION['userid'],
            "transaction_type_id" => $transactionType,
            "customer_supplier_id" => $customer_supplier_id,
            #"customer_supplier_id"=> trim($this->input->post('cutomer_supplier_id')),
            #"tax_charge"          => $this->input->post('itemstax'),
            "date_time"           => $this->input->post('date_time'),
            "payment_due"         => $this->input->post('payment_due'),
            "payment_mode_id"     => $this->input->post('payment_mode_id'),
            "paid_amount"         => $this->input->post('paid_amount'),
            "paying_balance"      => $this->input->post('paying_balance'),
            #"change_return"       => $this->input->post('change_return'),
            #"net_amount"          => $this->input->post('total'),
            "net_amount"          => $this->input->post('paid_amount'),
            "narrative"           => $this->input->post('narrative'),
            "paid_status"         => $paidStatus
        );

        if ($this->Inserts->insert_data('orders', $form_data)) {
            #get the order id
            $lastID = $this->db->insert_id(); #get last inserted id in order table

            $resp = 1;
            $message = 'Transaction Completed';
        } else {
            #order not created
            #$this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Order not created. Please try again. Thank you.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            #redirect($this->session->userdata('referred_from'));
            $resp = 2;
            $message = 'Sorry!!! Order not created. Please try again. Thank you.';
        }

        echo '{ "resp" : "' . $resp . '", "message" : "' . $message . '", "last_id" : "' . $lastID . '" }';
    }
    ## Create Invoice end

    ## Update order start 
    public function update_order($id)
    {
        #get the person updating the order
        $resp = null;
        $lastID = null;
        $message = null;
        $move_transaction = null;
        if(isset($_POST['move_transaction'])) $move_transaction = $_POST['move_transaction'];

        $order = $this->db->where('order_id', $id)->get('orders')->row();

        $paidStatus = 0; #defult is: not paid
        $transactionType = trim($this->input->post('transaction_type_id'));
        if ($transactionType == 1 || $transactionType == 3) $paidStatus = 1;

        if($move_transaction == 'Yes') {
            $transactionType = 4; // credit purchase which will increase stock in trigger
        }
        $tt_buying_price = $total_discount = 0;

        $form_data = array(
            "entity_id"           => $_SESSION['userid'],
            "transaction_type_id" => $transactionType,
            "customer_supplier_id" => trim($this->input->post('cutomer_supplier_id')),
            "tax_charge"          => $this->input->post('itemstax'),
            "date_time"           => $this->input->post('date_time'),
            "payment_mode_id"     => (isset($_POST['payment_mode_id'])) ? $_POST['payment_mode_id'] : null,
            "net_amount"          => $this->input->post('total'),
            "paid_amount"         => (isset($_POST['paid_amount'])) ? $_POST['paid_amount'] : 0,
            "paying_balance"      => (isset($_POST['paying_balance'])) ? $_POST['paying_balance'] : $_POST['total'],
            "change_return"       => (isset($_POST['change_return'])) ? $_POST['change_return'] : 0,
            "discount"            => (isset($_POST['discount'])) ? $_POST['discount'] : 0,
            
            "paid_status"         => $paidStatus,
            // "narrative"           => $narrative
        );

        $condition = array("order_id" => $id);

        $tType = $this->db->where('transaction_type_id', $transactionType)->get('transaction_types')->row();

        $this->db->trans_start();
        if ($this->db->update('orders', $form_data, $condition)) {
            #get the order id
            $order_id = $id;
            $arrLength = COUNT($_POST['item']);
            $order_data = array();
            $item_ledger = array();
            $batch_items = array();
            $batch_codes = $expiry_dates = null;
            

            if ($transactionType == 1 || $transactionType == 3 || $transactionType == 10) {
                #delete all items then readd them again into the table
                $this->db->query("DELETE FROM order_items WHERE order_id = $id");

                #cash/credit sales
                for ($lp = 0; $lp < $arrLength; $lp++) {
                    $order_id = $order_id;
                    $item_id  = $_POST['item'][$lp];
                    $qty      = $_POST['qty'][$lp];
                    $tax      = $_POST['tax'][$lp];
                    $rate     = $_POST['rate'][$lp];
                    $tax_rate = $_POST['taxid'][$lp];
                    $amount   = $_POST['amount'][$lp];

                    if(isset($_POST['disc'][$lp])) {
                        $discount_percentage = $_POST['disc'][$lp];
                        $actual_price = $_POST['rateb'][$lp];
                        $this_discount = $qty * $actual_price * ($discount_percentage/100);
                        $total_discount += $this_discount;
                    }

                    $order_data = array(
                        "order_id" => $order_id,
                        "item_id" => $item_id, 
                        "qty" => $qty,
                        "tax_id" => $tax,
                        "rate" => $rate,
                        "amount" => $amount,
                        "tax_rate" => $tax_rate,
                        "discount" => $this_discount,
                        "discount_percentage" => $discount_percentage,
                    );

                    $item_ledger = array(
                        "org_id" => $order->org_id,
                        "item_id" => $item_id, 
                        "qty" => $qty,
                        "entity_id" => $_SESSION['userid'],
                        "username" => $_SESSION['username'],
                        "ledger_type" => 'out',
                        "table_id" => $order_id,
                        "table_name" => 'orders',
                        "narrative" => $tType->transaction_type_name,
                    );
                    $this->db->insert('item_ledger', $item_ledger);

                    if (!$this->db->insert('order_items', $order_data)) {
                        #first delete the initial header inserted
                        $delete1 = array("order_id" => $id);
                        $this->Deletes->delete_data('orders', $delete1);
                        $this->Deletes->delete_data('order_items', $delete1);
                        #$this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! The transaction has failed. Please try again.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                        #redirect($this->session->userdata('referred_from'));
                        $resp = 3;
                        $message = 'Sorry!!! The transaction has failed. Please try again.';
                        break;
                    }
                }
                $this->db->update('orders', array('discount' => $total_discount), array('order_id' => $order_id));
                
            } elseif ($transactionType == 2 || $transactionType == 4 || $transactionType == 9) {

                #delete all items then readd them again into the table
                $this->db->query("DELETE FROM order_items WHERE order_id = $id");

                #cash/credit purchase
                for ($lp = 0; $lp < $arrLength; $lp++) {
                    $order_id = $order_id;
                    $item_id  = $_POST['item'][$lp];
                    $qty      = $_POST['qty'][$lp];
                    $tax_rate = $_POST['tax'][$lp];
                    $rate     = $_POST['rate'][$lp];
                    $amount   = $_POST['amount'][$lp];
                    
                    $tax      = $qty * $rate * ($tax_rate/100);

                    $order_data = array(
                        "order_id" => $order_id,
                        "item_id" => $item_id, 
                        "qty" => $qty,
                        "tax_id" => $tax,
                        "rate" => $rate,
                        "amount" => $amount,
                        "tax_rate" => $tax_rate,
                    );

                    $item_ledger = array(
                        "org_id" => $order->org_id,
                        "item_id" => $item_id, 
                        "qty" => $qty,
                        "entity_id" => $_SESSION['userid'],
                        "username" => $_SESSION['username'],
                        "ledger_type" => 'in',
                        "table_id" => $order_id,
                        "table_name" => 'orders',
                        "narrative" => $tType->transaction_type_name,
                    );
                    $this->db->insert('item_ledger', $item_ledger);

                    if (!$this->db->insert('order_items', $order_data)) {
                        #first delete the initial header inserted
                        $delete1 = array("order_id" => $id);
                        $this->Deletes->delete_data('orders', $delete1);
                        $this->Deletes->delete_data('order_purchases', $delete1);
                        #$this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! The transaction has failed. Please try again.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                        #redirect($this->session->userdata('referred_from'));
                        $resp = 3;
                        $message = 'Sorry!!! The transaction has failed. Please try again.';
                        break;
                    }

                    $tt_buying_price += $_POST['amount'][$lp];
                }
                
                $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row();

                if ($transactionType == 2 || $transactionType == 4) {
                    // Remove the Redo the transactions if purchase
                    $this->db->delete('vouchers', array('voucher_code' => $order->bill_no));

                    $Purchase_Tax_Receivable = $this->db->where('account_code', '500003')->get('accounts')->row(); //dr
                    $Purchases    = $this->db->where('account_code', '800001')->get('accounts')->row(); //dr
                    $Purchase_payable = $this->db->where('account_code', '600001')->get('accounts')->row(); //cr
                    $credit_vouchers = array();

                    $credit_vouchers[] = array( // dr inventory
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Inventory->account_id,
                        "account_code"          => $Inventory->account_code,
                        "account_type_id"       => $Inventory->account_type_id,
                        "subaccount_type_id"    => $Inventory->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $order->customer_supplier_id,
                        "shift_id"              => $order->shift_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $order->bill_no,
                        "reference"             => $order->reference,
                        "voucher_amount"        => $tt_buying_price,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $order->date_time,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Purchase update: ' . $order->bill_no,
                    );
                    $credit_vouchers[] = array( // dr Purchases
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Purchases->account_id,
                        "account_code"          => $Purchases->account_code,
                        "account_type_id"       => $Purchases->account_type_id,
                        "subaccount_type_id"    => $Purchases->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                       "customer_supplier_id"  => $order->customer_supplier_id,
                        "shift_id"              => $order->shift_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $order->bill_no,
                        "reference"             => $order->reference,
                        "voucher_amount"        => $tt_buying_price,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $order->date_time,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Purchase update: ' . $order->bill_no,
                    );
                    $credit_vouchers[] = array( // cr Purchase_payable
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Purchase_payable->account_id,
                        "account_code"          => $Purchase_payable->account_code,
                        "account_type_id"       => $Purchase_payable->account_type_id,
                        "subaccount_type_id"    => $Purchase_payable->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $order->customer_supplier_id,
                        "shift_id"              => $order->shift_id,
                        "table_id"              => $order_id,
                        "table_name"            => 'orders',
                        "voucher_code"          => $order->bill_no,
                        "reference"             => $order->reference,
                        "voucher_amount"        => $tt_buying_price,
                        "voucher_type"          => 'cr',
                        "transaction_date"      => $order->date_time,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Purchase update: ' . $order->bill_no,
                    );
                    $this->db->insert_batch('vouchers', $credit_vouchers);
                }
            } else {
                // no item ledger
            }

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

        $this->db->trans_complete(); 

        echo '{ "resp" : "' . $resp . '", "message" : "' . $message . '", "last_id" : "' . $lastID . '" }';
    }
    ## Update order end 

    public function print_voucher($id)
    {
        $this->data['payment'] = $this->Business_Model->payment_details($id);

        $this->load->view('reports/order_payment_voucher', $this->data);
    }
    #====================================================================================
    ## Item Return Start

    /** Purchase Sale Return Start */
    public function item_return()
    {
        #purhased/sales items that needs to be returned
        $this->permission_check('returns_view');
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Item Return';

        $this->data['item_returned'] = $this->Business_Model->item_returned();
        $this->data['item_status'] = $this->Majorselects->item_status();

        if ($_SESSION['superuser'] == 1 || $_SESSION['userrole'] == 1) {
            $this->load->view('inc/admin_header', $this->data);
            $this->load->view('business/item_return', $this->data);
            $this->load->view('inc/footer');
        } else {
            $this->load->view('inc/pos_header', $this->data);
            $this->load->view('business/item_return', $this->data);
            $this->load->view('inc/footer');
        }
    }

    public function add_return()
    {
        $this->permission_check('returns_add');

        $entityid = $storeid = $return_condition = $item_status_id = $qty = $itemid = null;
        $qty = $_POST['qty'];
        $order_id = $_POST['order_id'];
        $return_condition = trim($_POST['return_condition']);
        $item_status_id = $this->input->post("item_status_id");
        $orderitemid = $this->input->post("order_item_id");

        // echo $order_id;
        // exit();

        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        $orderitem = $this->db->where('order_item_id', $orderitemid)->get('order_items')->row();

        $entityid = $order->entity_id;
        $storeid = $order->org_id;
        $itemid = $orderitem->item_id;

        if ($qty > $orderitem->qty) {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Quantity exceeds the ordered quantity.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }

        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        $code = 'J' . $day . 'T' . $random_code;

        $balance_qty = $orderitem->qty - $qty;

        $form_data = array(
            "reference"         => $code,
            "entity_id"         => $entityid,
            "item_id"           => $itemid,
            "item_status_id"    => $item_status_id,

            "store_id"          => $storeid,
            "order_id"          => $order_id,
            "order_item_id"     => $this->input->post("order_item_id"),
            "created_by"        => $_SESSION['userid'],
            "return_condition"  => $return_condition,
            "return_date"       => date('Y-m-d'),
            "qty"               => $qty,

            "active"            => 1,
            "narrative"         => $this->input->post("narrative")
        );
        if ($this->db->insert('item_returned', $form_data)) {
            $return_id = $this->db->insert_id();

            #Trail Start
            date_default_timezone_set('Africa/Nairobi');
            $trail = array(
                'event_name' => "item_return",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }',
                'source' => 'item_returned',
                'source_id' => $return_id,
                'narrative' => json_encode($form_data),
                'task' => json_encode($form_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);
            //Trail End

            if ($return_condition == 'Good') {
                // update the item qty depending on the transaction type
                if ($order->transaction_type_id == 1 || $order->transaction_type_id == 3) {
                    // Sale: Increase stock
                    $this->db->query("UPDATE items_store SET available_qty = available_qty + $qty WHERE store_id = '$storeid' AND item_id = '$itemid' ");
                } elseif ($order->transaction_type_id == 2 || $order->transaction_type_id == 4) {
                    // Purchase: Decrease stock
                    $this->db->query("UPDATE items_store SET available_qty = available_qty - $qty WHERE store_id = '$storeid' AND item_id = '$itemid' ");
                }

                // reduce the qty from order_items            
                $this->db->query("UPDATE order_items SET qty_returned = $qty, qty = $balance_qty, amount = (rate  * $balance_qty) WHERE order_item_id = '$_POST[order_item_id]' AND item_id = '$itemid' ");
                // update total order value
                $total_order_value = $this->db->where('order_id', $order_id)->select_sum('amount')->from('order_items')->get()->row('amount');
                $total_paid_value = $this->db->where('order_id', $order_id)->get('order_items')->row('paid_amount');
                $p_balance = $total_order_value - $total_paid_value;
                $this->db->update('orders', array('net_amount'=>$total_order_value, 'paying_balance'=>$p_balance), array('order_id'=> $order_id));

            } else {
               // update the item qty depending on the transaction type
                if ($order->transaction_type_id == 2 || $order->transaction_type_id == 4) {
                    // Purchase: Decrease stock
                    $this->db->query("UPDATE items_store SET available_qty = available_qty - $qty WHERE store_id = '$storeid' AND item_id = '$itemid' ");
                }

                // reduce the qty from order_items            
                $this->db->query("UPDATE order_items SET qty_returned = $qty, qty = $balance_qty, amount = (rate  * $balance_qty) WHERE order_item_id = '$_POST[order_item_id]' AND item_id = '$itemid' ");
                // update total order value
                $total_order_value = $this->db->where('order_id', $order_id)->select_sum('amount')->from('order_items')->get()->row('amount');
                $total_paid_value = $this->db->where('order_id', $order_id)->get('order_items')->row('paid_amount');
                $p_balance = $total_order_value - $total_paid_value;
                $this->db->update('orders', array('net_amount'=>$total_order_value, 'paying_balance'=>$p_balance), array('order_id'=> $order_id));
            }

            // now do the voucher balancing;
            $this->return_accounting($order_id, $return_id);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Transaction Completed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Transaction Failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }

    public function return_accounting($order_id, $return_id)
    {
        // accounting start  *************************************
        // get shift
        $shiftid = null;
        $shift = $this->db->where('active',1)->get('work_shifts')->row();
        if($shift) $shiftid = $shift->id;

        $return = $this->db->where('item_return_id', $return_id)->get('item_returned')->row();

        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        $order_items = $this->db->where('order_id', $order_id)->get('order_items')->row();
        $transaction_type_id = $order->transaction_type_id;

        $total_order = $this->db->select_sum('amount')->where('order_id', $order_id)->get('order_items')->row('amount');

        $initial_order_value = $order->net_amount;
        $order_difference = $total_order - $initial_order_value;

        $credit_vouchers = array();

        $thisDate = date('Y-m-d');
        $code = $return->reference;

        $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row();
        $Damages = $this->db->where('account_code', '800008')->get('accounts')->row(); // expense

        if ($transaction_type_id == 1 || $transaction_type_id == 3) {
            // cash/credit sale
            $Sales    = $this->db->where('account_code', '700001')->get('accounts')->row(); //cr
            $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); //dr
            $Sales_tax_payable = $this->db->where('account_code', '600003')->get('accounts')->row(); //cr

            if ($order_difference == 0) {
                // do not do the journals
            } elseif ($order_difference > 0) {
                // do journals of with the increased order value(+ve and straight forward)
                $credit_vouchers[] = array( // cr inventory
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Inventory->account_id,
                    "account_code"          => $Inventory->account_code,
                    "account_type_id"       => $Inventory->account_type_id,
                    "subaccount_type_id"    => $Inventory->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order_id->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $return_id,
                    "table_name"            => 'item_returned',
                    "voucher_code"          => $code,
                    "reference"             => $order->bill_no,
                    "voucher_amount"        => $order_difference,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'Returned Sale: ' . $code,
                );
                $credit_vouchers[] = array( // cr Sales
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales->account_id,
                    "account_code"          => $Sales->account_code,
                    "account_type_id"       => $Sales->account_type_id,
                    "subaccount_type_id"    => $Sales->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order_id->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $return_id,
                    "table_name"            => 'item_returned',
                    "voucher_code"          => $code,
                    "reference"             => $order->bill_no,
                    "voucher_amount"        => $order_difference,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'Returned Sale: ' . $code,
                );
                $credit_vouchers[] = array( // dr Sales_receivable
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales_receivable->account_id,
                    "account_code"          => $Sales_receivable->account_code,
                    "account_type_id"       => $Sales_receivable->account_type_id,
                    "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order_id->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $return_id,
                    "table_name"            => 'item_returned',
                    "voucher_code"          => $code,
                    "reference"             => $order->bill_no,
                    "voucher_amount"        => $order_difference,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'Returned Sale: ' . $code,
                );
            } elseif ($order_difference < 0) {
                // do journals of with the reduced order value(-ve and reverse)
                if($return->return_condition == 'Good') {
                    // only increase inventory if not damaged
                    $credit_vouchers[] = array( // dr inventory
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Inventory->account_id,
                        "account_code"          => $Inventory->account_code,
                        "account_type_id"       => $Inventory->account_type_id,
                        "subaccount_type_id"    => $Inventory->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $order_id->customer_supplier_id,
                        "shift_id"              => $shiftid,
                        "table_id"              => $return_id,
                        "table_name"            => 'item_returned',
                        "voucher_code"          => $code,
                        "reference"             => $order->bill_no,
                        "voucher_amount"        => -1 * $order_difference,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Returned Sale: ' . $code,
                    );
                } else {
                    // record damage expense
                    $credit_vouchers[] = array( // dr damages
                        "org_id"                => $_SESSION['orgid'],
                        "account_id"            => $Damages->account_id,
                        "account_code"          => $Damages->account_code,
                        "account_type_id"       => $Damages->account_type_id,
                        "subaccount_type_id"    => $Damages->subaccount_type_id,
                        "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                        "customer_supplier_id"  => $order_id->customer_supplier_id,
                        "shift_id"              => $shiftid,
                        "table_id"              => $return_id,
                        "table_name"            => 'item_returned',
                        "voucher_code"          => $code,
                        "reference"             => $order->bill_no,
                        "voucher_amount"        => -1 * $order_difference,
                        "voucher_type"          => 'dr',
                        "transaction_date"      => $thisDate,
                        "created_by"            => $_SESSION['userid'],
                        "approved_by"           => '',
                        "narrative"             => 'Returned Sale Damage: ' . $code,
                    );
                }
                
                $credit_vouchers[] = array( // dr Sales
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales->account_id,
                    "account_code"          => $Sales->account_code,
                    "account_type_id"       => $Sales->account_type_id,
                    "subaccount_type_id"    => $Sales->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order_id->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $return_id,
                    "table_name"            => 'item_returned',
                    "voucher_code"          => $code,
                    "reference"             => $order->bill_no,
                    "voucher_amount"        => -1 * $order_difference,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'Returned Sale: ' . $code,
                );
                $credit_vouchers[] = array( // cr Sales_receivable
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales_receivable->account_id,
                    "account_code"          => $Sales_receivable->account_code,
                    "account_type_id"       => $Sales_receivable->account_type_id,
                    "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order_id->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $return_id,
                    "table_name"            => 'item_returned',
                    "voucher_code"          => $code,
                    "reference"             => $order->bill_no,
                    "voucher_amount"        => -1 * $order_difference,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'Returned Sale: ' . $code,
                );
            }
        } else {
            // cash/credit purchase
        }

        // now submit
        if (count($credit_vouchers) > 0) {
            if ($this->db->insert_batch('vouchers', $credit_vouchers)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }

        // accounting end ************************************* 
    }

    public function update_return($id)
    {
        exit();
        $form_data = array(
            "entity_id"         => $_SESSION['userid'],
            "item_id"           => $this->input->post("item_id"),
            "item_status_id"    => $this->input->post("item_status_id"),
            "active"            => 1,
            "narrative"         => $this->input->post("narrative")
        );
        $condition = array("item_return_id");

        if ($this->Inserts->update_data('item_returned', $form_data, $condition)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Successfully updated.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Updation failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    /** Purchase Sale Return End */

    ## Item Return End
    #=====================================================================================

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

        // get shift
        $shiftid = null;
        $shift = $this->db->where('active',1)->get('work_shifts')->row();
        if($shift) $shiftid = $shift->id;

        $code = 'J' . $day . 'T' . $last_order . $random_code;

        // get order details
        $order_type = $_POST['order_type'];
        $order = $this->db->where('order_id', $orderID)->get('orders')->row();
        $thisDate = date('Y-m-d');

        // Raise the transaction
        // $Inventory = $this->db->where('account_code', '500001')->get('accounts')->row(); 
        $Paying_Account = $this->db->where('account_id', $_POST['account_id'])->get('accounts')->row();

        $payment_amount = $this->input->post("payment_amount");
        $form_data = array(
            "entity_id"             => $_SESSION['userid'],
            "order_id"              => $orderID,
            "shift_id"              => $shiftid,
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
            #deduct this paid amount from the balance existing in the orders table
            $updateQuery = 'UPDATE orders SET paying_balance = paying_balance - ' . $payment_amount . ' WHERE order_id = ' . $orderID . ' ';
            $this->db->query($updateQuery);
            // confirm if balance is settled
            $order_details = $this->db->where('order_id', $orderID)->get('orders')->row();
            if ($order_details->paying_balance == 0) {
                // mark order as complete
                $this->db->update(
                    "orders",
                    array('paid_status' => 1),
                    array('order_id' => $orderID)
                );

                // make the table available now
                $this->db->update('eating_tables', array('active' => 1), array('eating_table_id' => $order_details->eating_table_id));
            }

            $sale_vouchers = array();
            // do the vouchers here
            if ($order_type == 'purchase') {
                // $Purchase_Tax_Receivable = $this->db->where('account_code', '500003')->get('accounts')->row(); 
                $Purchases    = $this->db->where('account_code', '800001')->get('accounts')->row();
                $Purchase_payable = $this->db->where('account_code', '600001')->get('accounts')->row();

                $sale_vouchers[] = array( // cr Paying_Account
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Paying_Account->account_id,
                    "account_code"          => $Paying_Account->account_code,
                    "account_type_id"       => $Paying_Account->account_type_id,
                    "subaccount_type_id"    => $Paying_Account->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase Payment: ' . $code,
                );
                $sale_vouchers[] = array( // cr Purchases
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Purchases->account_id,
                    "account_code"          => $Purchases->account_code,
                    "account_type_id"       => $Purchases->account_type_id,
                    "subaccount_type_id"    => $Purchases->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase Payment: ' . $code,
                );
                $sale_vouchers[] = array( // dr Purchase_payable
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Purchase_payable->account_id,
                    "account_code"          => $Purchase_payable->account_code,
                    "account_type_id"       => $Purchase_payable->account_type_id,
                    "subaccount_type_id"    => $Purchase_payable->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Purchase Payment: ' . $code,
                );
            } elseif ($order_type == 'sale') {
                // Raise the transaction if sale
                $Sales    = $this->db->where('account_code', '700001')->get('accounts')->row(); //cr
                $Sales_receivable = $this->db->where('account_code', '500002')->get('accounts')->row(); //dr
                $Sales_tax_payable = $this->db->where('account_code', '600003')->get('accounts')->row(); //cr

                $sale_vouchers[] = array( // dr Paying_Account
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Paying_Account->account_id,
                    "account_code"          => $Paying_Account->account_code,
                    "account_type_id"       => $Paying_Account->account_type_id,
                    "subaccount_type_id"    => $Paying_Account->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Sale Payment: ' . $code,
                );
                $sale_vouchers[] = array( // dr Sales
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales->account_id,
                    "account_code"          => $Sales->account_code,
                    "account_type_id"       => $Sales->account_type_id,
                    "subaccount_type_id"    => $Sales->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'dr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Sale Payment: ' . $code,
                );
                $sale_vouchers[] = array( // cr Sales_receivable
                    "org_id"                => $_SESSION['orgid'],
                    "account_id"            => $Sales_receivable->account_id,
                    "account_code"          => $Sales_receivable->account_code,
                    "account_type_id"       => $Sales_receivable->account_type_id,
                    "subaccount_type_id"    => $Sales_receivable->subaccount_type_id,
                    "fiscal_year_id"        => $_SESSION['fiscalyearid'],
                    "customer_supplier_id"  => $order->customer_supplier_id,
                    "shift_id"              => $shiftid,
                    "table_id"              => $payment_id,
                    "table_name"            => 'order_payments',
                    "voucher_code"          => $code,
                    "reference"             => $_POST['reference'],
                    "voucher_amount"        => $payment_amount,
                    "voucher_type"          => 'cr',
                    "transaction_date"      => $thisDate,
                    "created_by"            => $_SESSION['userid'],
                    "approved_by"           => '',
                    "narrative"             => 'New Sale Payment: ' . $code,
                );
            }

            $this->db->insert_batch('vouchers', $sale_vouchers);

            #Trail Start
            date_default_timezone_set('Africa/Nairobi');
            $trail = array(
                'event_name' => "order_payment",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "' . gethostname() . '" , "os" : "' . php_uname() . '" }',
                'source' => 'order_payments',
                'source_id' => $payment_id,
                'narrative' => json_encode($form_data),
                'task' => json_encode($sale_vouchers),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);
            //Trail End

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Transaction Completed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Level Two Transaction Failed.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    ##Order Payments End
    ##================================================================================

    ##User Section Start
    public function user_orders($userID)
    {
        #get user orders
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'User Orders';

        $this->data['user_orders'] = $this->Business_Model->user_orders($userID);
        $this->data['user_debt'] = $this->debt->customer_debt($userID);
        $this->data['this_user'] = $this->Majorselects->entitys($userID);

        #var_dump($this->data['this_user']); exit();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/user_orders', $this->data);
        $this->load->view('inc/footer');
    }
    ##User Section End

    #######################################Reports start################################
    public function testr()
    {
        $id = 1;
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($id);
        $this->my_data['order_items'] = $this->Majorselects->order_items($id);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('reports/test', $merger);
    }

    public function sales_receipt($orderID)
    {
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);

        if (isset($_POST['item']))
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID, $_POST['item']);
        else
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        #var_dump($this->my_data);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('reports/sales_receipt', $merger);
    }
    
    public function sales_receipt_only($orderID)
    {
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);

        if (isset($_POST['item']))
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID, $_POST['item']);
        else
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);


        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('reports/sales_receipt_only', $merger);
    }

    public function sales_receipt_captain($orderID)
    {
        $org = $this->db->where('org_id', 1)->get('orgs')->row();
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);

        if (isset($_POST['item']))
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID, $_POST['item']);
        else
            $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        #var_dump($this->my_data);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('reports/sales_receipt_captain', $merger);

    }

    public function sales_etr()
    {
        $this->load->view('reports/sales_etr');
    }

    public function purchase_invoice($orderID)
    {
        $this->data['page'] = 'Purchase Invoice';

        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        #$this->my_data['order_purchases'] = $this->Majorselects->order_purchases($orderID);
        $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            #"order_items"  => $this->my_data['order_purchases']
            "order_items"  => $this->my_data['order_items']
        );


        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('reports/purchase_invoice', $merger);
        $this->load->view('inc/footer');
    }

    public function purchase_receipt($orderID)
    {
        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        #var_dump($this->my_data);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            #"order_items"  => $this->my_data['order_purchases']
            "order_items"  => $this->my_data['order_items']
        );

        $receipt = $this->db->where('org_id',1)->get('orgs')->row('print_option');

        if ($receipt == 'Both') {
            $this->load->view('reports/sales_receipt', $merger);
        } elseif ($receipt == 'Captain Only') {
            $this->load->view('reports/sales_receipt_captain', $merger);
        } elseif ($receipt == 'Receipt Only') {
            $this->load->view('reports/sales_receipt_only', $merger);
        } else {
            $this->load->view('reports/sales_receipt', $merger);
        }
        // $this->load->view('reports/sales_receipt', $merger);
    }

    public function sale_invoice($orderID)
    {
        $this->data['page'] = 'Sale Invoice';

        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('reports/sale_invoice', $merger);
        $this->load->view('inc/footer');
    }

    public function sale_invoice_print($orderID)
    {
        $this->data['page'] = 'Invoice';

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        $this->load->view('reports/sale_invoice_print', $this->data);
    }
    public function sale_invoice_print2($orderID)
    {
        $this->data['page'] = 'Invoice';

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        $this->load->view('reports/sale_invoice_print2', $this->data);
    }
    public function sale_invoice_print3($orderID)
    {
        $this->data['page'] = 'Invoice';

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        $this->load->view('reports/sale_invoice_print3', $this->data);
    }

    public function lpo_print($orderID)
    {
        $this->data['page'] = 'LPO';

        $this->data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->data['order_items'] = $this->Majorselects->order_items($orderID);

        $this->load->view('reports/lpo_print', $this->data);
    }

    public function sale_quote_print($orderID)
    {
        $this->data['page'] = 'Quote';

        $this->my_data['order_profile'] = $this->Majorselects->order_profile($orderID);
        $this->my_data['order_items'] = $this->Majorselects->order_items($orderID);

        $merger = array(
            "order_header" => $this->my_data['order_profile'],
            "order_items"  => $this->my_data['order_items']
        );

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('reports/sale_quote_print', $merger);
        $this->load->view('inc/footer');
    }
    public function quote_to_invoice()
    {
        $oid = $_POST['id'];
       
                $this->db->update('orders', array('type' => 'Invoice'), array('order_id' => $oid));
                redirect('Business/quotes');
            }

         
    // Asset allocation Start ...............................
    public function internal_allocations () {
        $this->data['page'] = 'Internal Allocations';
        $this->session->set_userdata('referred_from', current_url());

        //$this->data['sales'] = $this->Business_Model->sales();  //user datatables below

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/internal_allocations', $this->data);
        $this->load->view('inc/footer');
    }
    public function add_internal_allocations () {
        $employeeID = $_POST['employee_id'];
        $employee = $this->db->where('employee_id', $employeeID)->get('employees')->row();

        $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = substr(str_shuffle($permitted_chars), 0, 6);

        $form_data = array(
            "reference"       => $code,
            "item_id"         => $_POST['item_id'],
            "allocation_date" => $_POST['allocation_date'],
            "qty"             => $_POST['qty'],
            "employee_id"     => $_POST['employee_id'],
            "secondary_employee_id"  => $_POST['secondary_employee_id'],
            "issued_by"        => $_SESSION['userid'],
            "item_condition"   => $_POST['item_condition'],
            "department_id"    => $employee->department_id,
            "station_id"       => $employee->station_id,
            "status_id"        => 3,
            "narrative"        => $_POST['narrative']
        );
        if ($this->db->insert('asset_allocations', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Data successfully added. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    public function all_allocations()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->Business_Model->internal_allocations();

        $data = array();
        foreach ($sales as $r) {

            $data[] = array(
                '<a href="#" onclick="view_allocation('.$r->id.')" > ' .$r->reference . '</a>',
                $r->item_name,
                $r->barcode,
                $r->serial_number,
                $r->allocation_date,
                $r->first_name.' '.$r->second_name.' '.$r->last_name,
                $r->allocated_by,
                $r->item_condition,
                $r->status_name,
                $r->station_name,
                $r->department_name,
                $r->narrative,
                '<div class="dropdown">
                    <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu p-2">
                        <li><a href="#" onclick="view_allocation('.$r->id.')" > View</a></li>
                        <li><a href="#" onclick="delete_allocation('.$r->id.')" > Delete </a></li>
                    </ul>
                </div> '
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($sales),
            "recordsFiltered" => count($sales),
            "data" => $data
        );
        echo json_encode($output);
        exit();
    }

    public function delete_allocation () {
        $id = $_POST['id'];
        $resp = array('resp'=>0, 'message'=>'Action not allowed');

        $form_data = $this->db->where('id', $id)->get('asset_allocations')->row();
        if($this->db->delete('asset_allocations', array('id' => $id))) {
            $resp = array('resp'=>1, 'message'=>'Allocation deleted');

            // Log Some Trail Data
            $trail = array(
                'event_name' => "delete_allocation",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "'.gethostname().'" , "os" : "'.php_uname().'" }',
                'source' => 'asset_allocations',
                'source_id' => $id,
                'narrative' => json_encode($form_data),
                'task' => json_encode($form_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);

        } else {
            $resp = array('resp'=>0, 'message'=>'Failed! Try again later');
        }

        echo json_encode($resp);
        exit();        
    }

    public function get_allocation () {
        $id = $_POST['id'];
        $dt = $this->Business_Model->internal_allocation_profile($id);
        ?>
        <div class="modal" id="viewAllocation">
            <div class="modal-dialog">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Internal Allocation Profile</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-hover table-sm table-strpped">
                                    <tbody>
                                        <tr> <th>Reference </th> <td><?=$dt->reference?></td> </tr>
                                        <tr> <th>Item Name </th> <td><?=$dt->item_name?></td> </tr>
                                        <tr> <th>Barcode </th> <td><?=$dt->barcode?></td> </tr>
                                        <tr> <th>Serial No. </th> <td><?=$dt->serial_number?></td> </tr>
                                        <tr> <th>Allocation Date </th> <td><?=$dt->allocation_date?></td> </tr>
                                        <tr> <th>Allocated To </th> <td><?=$dt->first_name.' '.$dt->second_name.' '.$dt->last_name?></td> </tr>
                                        <tr> <th>Alocated By </th> <td><?=$dt->allocated_by?></td> </tr>
                                        <tr> <th>Item Condition </th> <td><?=$dt->item_condition?></td> </tr>
                                        <tr> <th>Status </th> <td><?=$dt->status_name?></td> </tr>
                                        <tr> <th>Station </th> <td><?=$dt->station_name?></td> </tr>
                                        <tr> <th>Department </th> <td><?=$dt->department_name?></td> </tr>
                                        <tr> <th>Narrative </th> <td><?=$dt->narrative?></td> </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <form action="<?=site_url('business/update_allocation_status')?>" method="post">
                                <input type="hidden" required value="<?=$dt->id?>" name="id" />
                                    <div class="col-md-12">
                                        <label> Change allocation status</label>
                                        <select class="form-control" name="status_id" require >
                                            <option value="">~Change option~</option>
                                            <?php
                                                $status = $this->db->get('status')->result();
                                                foreach($status as $st) {
                                                    ?>
                                                    <option value="<?=$st->status_id?>"  <?=($st->status_id == $dt->status_id) ? 'selected' : ''?>  >  <?=$st->status_name?>  </option>
                                                    <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <br/>
                                        <button type="submit" class="btn btn-primary pull-right">Change status</button>
                                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <script> $(function() { $('#viewAllocation').modal('toggle') }); </script>
        <?php
    }

    public function update_allocation_status() {
        $id = $_POST['id'];
        $status_id = $_POST['status_id'];

        if($this->db->where('id', $id)->update('asset_allocations', array('status_id'=>$status_id))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Status updated successfully. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('business/internal_allocations'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('business/internal_allocations'));
        }
    }
    // Asset allocation End .................................



}
