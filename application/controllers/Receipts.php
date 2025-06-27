<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Receipts extends MY_Controller {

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
            $this->load->model('Receipt_Model', 'receipt');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }
        $this->load->library('pdf');
    }
    
    public function new () {
        #user profile
        $this->data['page'] = 'MAKE A SALE';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['payment_modes'] = $this->db->order_by('payment_mode_name asc')->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('receipts/new', $this->data);
        $this->load->view('inc/footer');
    }

    public function registration_form() {
        ?>
        <!-- REG Modal Start -->
        <div class="modal fade" id="addClient" data-bs-backdrop="static" data-bs-keyboard="false" >
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Register client/customer/supplier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="form" id="client_form" onsubmit="event.preventDefault(); save_client();" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Company name <i class="text-danger">*</i></label>
                                    <input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter company name" name="company_name">
                                </div>
                                <div class="col-md-6">
                                    <label>Company phone or tel <i class="text-danger">*</i></label>
                                    <input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter phone number" name="company_phone">
                                </div>
                                <div class="col-md-6">
                                    <label>Company email </label>
                                    <input type="email" maxlength="50" minlength="3" class="form-control" placeholder="enter email address" name="company_email">
                                </div>
                                <div class="col-md-3">
                                    <label>Zip Code </label>
                                    <input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter zip code" name="zip_code">
                                </div>
                                <div class="col-md-3">
                                    <label>City </label>
                                    <input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter city name" name="city">
                                </div>
                                <div class="col-md-6">
                                    <label>Full address <i class="text-danger">*</i></label>
                                    <input type="text" maxlength="140" minlength="10" required class="form-control" placeholder="enter full address" name="address">
                                </div>
                                <div class="col-md-6">
                                    <label>Country <i class="text-danger">*</i></label>
                                    <select class="form-control" name="country" required>
                                        <option value="">~Select country~</option>
                                        <?php
                                        $countries = $this->db->select('country_id, name')->from('countries')->get()->result();
                                        foreach ($countries as $cn) {
                                        ?>
                                            <option value="<?= $cn->country_id ?>"> <?= $cn->name ?> </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <br />
                                    <h4>Contact person details</h4>
                                </div>
                                <div class="col-md-6">
                                    <label>Full name <i class="text-danger">*</i> </label>
                                    <input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_name">
                                </div>
                                <div class="col-md-6">
                                    <label>Phone <i class="text-danger">*</i> </label>
                                    <input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_phone">
                                </div>
                                <div class="col-md-6">
                                    <label>Email </label>
                                    <input type="text" maxlength="50" minlength="3" class="form-control" name="contact_person_email">
                                </div>

                                <div class="col-md-12">
                                    <br />
                                    <button type="button" class="btn btn-danger light" onclick="close_modal()">Close</button>
                                    <button type="submit" id="save_client_btn" class="btn btn-primary float-end">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- RED Modal End -->
        <script>
            function close_modal() {
                $('#addClient').modal('hide');
                $('#reg_section').html('');
            }
            function save_client() {

                $('#save_client_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
                $("#save_client_btn").attr("disabled", true);

                $.ajax({
                    url: '<?php echo site_url(); ?>clients/add2', //this is the submit URL
                    type: 'POST',
                    data: $('#client_form').serialize(),
                    success: function(response) {
                        console.log(response);
                        var obj = JSON.parse(response);
                        if (obj.resp == '1') {
                            Swal.fire({
                                title: 'Success',
                                text: obj.message,
                                type: 'success',
                                icon: 'success',
                            });

                            setTimeout(function() {
                                $('#existing_customer').html('').html(obj.customer_list);
                                $('#addClient').modal('hide');
                                $('#reg_section').html('');
                            }, 3000);
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: obj.message,
                                type: 'warning',
                                icon: 'warning',
                            });

                            $('#save_client_btn').html('').html('<i class="las la-check-square"></i> Save');
                            $("#save_client_btn").removeAttr('disabled');
                        }
                        //action_buttons

                    }
                });
            }
        </script>
        <?php
    }
    public function list () {
        #user profile
        $this->data['page'] = 'Receipts';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('receipts/list', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function all_receipts()
    {
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $sales = $this->receipt->get_receipts_datatables();

        $data = array();
        $x = 0;
        foreach ($sales as $r) {
            $data[] = array(
                ++$x,
                '<a href="'.site_url('receipts/profile/' . $this->encryptStringArray($r->order_id, 2)).'">'.$r->bill_no.'</a>',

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
                            <a class="dropdown-item" href="'.site_url('receipts/profile/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-eye"></i> View</a>
                            <a class="dropdown-item" href="'.site_url('receipts/edit/' . $this->encryptStringArray($r->order_id, 2)).'"><i class="fa-solid fa-edit"></i> Edit</a>
                            <a class="dropdown-item text-danger" href="#!" onclick=delete_receipt("'.$this->encryptStringArray($r->order_id, 2).'")><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>'
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $this->receipt->receipts_count(),
            "recordsFiltered" => $this->receipt->count_receipts_filtered(),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

    public function profile ($code) {
        #user profile
        $this->data['page'] = 'Receipt profile';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->receipt->this_receipt($order_id);
        $this->data['payment_modes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('receipts/profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function print ($code) {
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->receipt->this_receipt($order_id);
        $this->data['items'] = $this->receipt->receipt_items($order_id);
        $this->data['page'] = 'Receipt';
        
        $this->data['order'] = $this->data['receipt_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('receipts/print', $this->data);
        elseif($this->data['org']->default_invoice_template == 2)
            $this->load->view('reports/template_one', $this->data);
        elseif($this->data['org']->default_invoice_template == 3)
            $this->load->view('reports/template_two', $this->data);
        elseif($this->data['org']->default_invoice_template == 4)
            $this->load->view('reports/template_three', $this->data);
        elseif($this->data['org']->default_invoice_template == 5)
            $this->load->view('reports/template_four', $this->data);
        elseif($this->data['org']->default_invoice_template == 6)
            $this->load->view('reports/template_five', $this->data);
        else
            $this->load->view('receipts/print', $this->data);
    }

    public function delivery_note ($code) {       
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->receipt->this_receipt($order_id);
        $this->data['items'] = $this->receipt->receipt_items($order_id);
        $this->data['page'] = 'DELIVERY NOTE';
        $this->data['page_tag'] = 'delivery_note';
        
        $this->data['order'] = $this->data['receipt_header'];
        if($this->data['org']->default_invoice_template == 1)
            $this->load->view('receipts/print', $this->data);
        elseif($this->data['org']->default_invoice_template == 2)
            $this->load->view('reports/template_one', $this->data);
        elseif($this->data['org']->default_invoice_template == 3)
            $this->load->view('reports/template_two', $this->data);
        elseif($this->data['org']->default_invoice_template == 4)
            $this->load->view('reports/template_three', $this->data);
        elseif($this->data['org']->default_invoice_template == 5)
            $this->load->view('reports/template_four', $this->data);
        elseif($this->data['org']->default_invoice_template == 6)
            $this->load->view('reports/template_five', $this->data);
        else
            $this->load->view('receipts/print', $this->data);
    }

    public function send_email ($code) {

        $id = $this->decryptStringArray($code, 2);
        $order_id = $id;
        $payment = $this->db->where('id', $id)->get('order_payments')->row();

        $order = $this->receipt->this_receipt($order_id);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->data['order'] = $order;
        $this->data['items'] = $this->receipt->receipt_items($order_id);
        $this->data['page'] = 'Receipt';
        $this->data['page_type'] = 'email';

        if(isset($_POST)) {
            $subject = $_POST['subject'];
            $body = $_POST['body'];
            $to = $_POST['to'];
            $from = $_POST['from'];

            if($this->data['org']->default_invoice_template == 1)
                $html = $this->load->view('receipts/print', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 2)
                $html = $this->load->view('reports/template_one', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 3)
                $html = $this->load->view('reports/template_two', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 4)
                $html = $this->load->view('reports/template_three', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 5)
                $html = $this->load->view('reports/template_four', $this->data, true);
            elseif($this->data['org']->default_invoice_template == 6)
                $html = $this->load->view('reports/template_five', $this->data, true);
            else
                $html = $this->load->view('receipts/print', $this->data, true);

            $this->pdf->createPDF($html, $order->bill_no, false);
    
            $attachment = 'assets/emails/' . $order->bill_no . '.pdf';
            if($this->Mailing->send_email2($to, $from, $subject, $body, $attachment)) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Email sent successfully!</div>');
                redirect(site_url('receipts/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later!</div>');
                redirect(site_url('receipts/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('receipts/profile/' . $code));
        }

    }

    
    public function thermal_print ($code) {
        #user profile
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->receipt->this_receipt($order_id);
        $this->data['page'] = 'Receipt ' . $this->data['receipt_header']->bill_no;
       
        $this->load->view('receipts/print_thermal', $this->data);
    }

    public function edit ($code) {
        #user profile
        $this->data['page'] = 'Edit Receipt';
        $this->session->set_userdata('referred_from', current_url());
        $order_id = $this->decryptStringArray($code);

        $this->data['org'] = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $this->data['receipt_header'] = $this->receipt->this_receipt($order_id);
        $this->data['clients'] = $this->db->where('org_id', $_SESSION['orgid'])->get('clients')->result();
        $this->data['items'] = $this->db->where('org_id', $_SESSION['orgid'])->where('active', 1)->get('items')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->order_by('tax_type_name asc')->get('tax_types')->result();
        $this->data['statuses'] = $this->db->where('status_id > 1')->get('status')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('receipts/edit', $this->data);
        $this->load->view('inc/footer');
    }

    public function add() {

        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $redirect_link = site_url('receipts/list');

        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $client_id = $_POST['client'];

        if($client_id == '' || $client_id == null || $client_id == 'new') {
            $resp = array('resp' => 0, 'message' => 'Select a customer to proceed.');
            echo json_encode($resp);
            exit();
        }

        $reference = $this->order_reference();

        if(isset($_POST)) {
            $order_subtotal = 0;
            $order_tax_total = 0;
            $order_items = array();
            for($x = 0; $x < count($_POST['item']); $x++) {
                $qty = floatval($_POST['qty'][$x]);
                $unit_price = floatval($_POST['unit_price'][$x]);
                $tax_type_id = $_POST['tax_type'][$x];
                $tax_type = $this->Majorselects->this_tax_type($tax_type_id);
                $tax_rate = 0;
                if ($tax_type && isset($tax_type[0]->tax_rate)) {
                    $tax_rate = floatval($tax_type[0]->tax_rate);
                }
                $item_subtotal = $qty * $unit_price;
                $item_tax = $item_subtotal * ($tax_rate / 100);
                $item_total = $item_subtotal + $item_tax;
                $order_subtotal += $item_subtotal;
                $order_tax_total += $item_tax;
                $order_items[] = array(
                    'transaction_type_id' => 1,
                    'org_id' => $_SESSION['orgid'],
                    'order_id' => null, // will set after order insert
                    'item_name' => $_POST['item'][$x],
                    'description' => $_POST['description'][$x],
                    'qty' => $qty,
                    'tax_type_id' => $tax_type_id,
                    'tax_amount' => $item_tax,
                    'unit_price' => $unit_price,
                    'total_amount' => $item_total,
                );
            }
            // Apply discount
            $discount = floatval($_POST['totaldiscount']);
            $discount_type = $_POST['discount_type'];
            $discount_val = floatval($_POST['discount_val']);
            $discount_amount = 0;
            if ($discount_type == 'percent' && $discount_val > 0) {
                $discount_amount = ($order_subtotal + $order_tax_total) * ($discount_val / 100);
            } else if ($discount_type == 'flat' && $discount_val > 0) {
                $discount_amount = $discount_val;
            }
            $grand_total = $order_subtotal + $order_tax_total - $discount_amount;
            $form_data = array(                
                'org_id' => $_SESSION['orgid'],
                'transaction_type_id' => 1,
                'user_id' => $_SESSION['userid'],
                'client_id' => $client_id,
                'status_id' => 3,
                'bill_no' => $reference,
                'reference' => null,
                'order_date' => $_POST['receipt_date'],
                'due_date' => $_POST['receipt_date'],
                'lpo_number' => $_POST['lpo_number'],
                'order_balance' => $grand_total,
                'sub_total' => $order_subtotal,
                'tax_amount' => $order_tax_total,
                'discount_amount' => $discount_amount,
                'discount_type' => $discount_type,
                'discount_field' => $discount_val,
                'narrative' => $_POST['narrative'],
            );
            if(isset($_POST['item'])) {
                if($this->db->insert('orders', $form_data)){
                    $insert_id = $this->db->insert_id();
                    $code = $this->encryptStringArray($insert_id);
                    // handle order items
                    foreach ($order_items as &$oi) {
                        $oi['order_id'] = $insert_id;
                    }
                    $result = $this->db->insert_batch('order_items', $order_items);
                    if (!$result) {
                        log_message('error', 'Order items insert failed: ' . print_r($this->db->error(), true));
                    }
                    // handle payments
                    $payments = array();
                    $total_paid = 0;
                    if(isset($_POST['paid_amount'])) {
                        for($x = 0; $x < count($_POST['paid_amount']); $x++) {
                            if((int)$_POST['paid_amount'][$x] > 0) {
                                $payments[] = array(
                                    'org_id' => $_SESSION['orgid'],
                                    'reference' => $_POST['reference'][$x],
                                    'order_id' => $insert_id,
                                    'payment_mode_id' => $_POST['payment_name'][$x],
                                    'user_id' => $_SESSION['userid'],
                                    'payment_date' => $_POST['receipt_date'],
                                    'due_date' => $_POST['receipt_date'],
                                    'payment_amount' => $_POST['paid_amount'][$x],
                                    'narrative' => 'Direct sale',
                                );
                                $total_paid += $_POST['paid_amount'][$x];
                            }
                        }
                        if($total_paid > 0) $this->db->insert_batch('order_payments', $payments);
                        // check to see the status of payment
                        $redirect_link = site_url('receipts/list');
                        $balance = $grand_total - $total_paid;
                        if($balance > 0) {
                            // some pending bill. Redirect this to invoices
                            $this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11, 'order_balance' => $balance), array('order_id' => $insert_id));
                            $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $insert_id));
                            $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($insert_id));
                            $this->session->set_flashdata('alert', '<div class="alert alert-info alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! This transaction has, however, been moved to <a href="'.site_url('invoice/list').'">INVOICES</a> because it has unsettled balance of '.number_format($balance, 2).'</div>');
                            $resp = array('resp' => 1, 'message' => 'Invoice created', 'code' => $code, 'whereto' => $redirect_link);
                        } else {
                            // bill cleared. Change status
                            $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $insert_id));
                            $redirect_link = site_url('receipts/profile/' . $this->encryptStringArray($insert_id));
                            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Receipt successfully created.</div>');
                            $resp = array('resp' => 1, 'message' => 'Receipt created', 'code' => $code, 'whereto' => $redirect_link);
                        }
                    } else {
                        $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($insert_id));
                        $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Invoice successfully created.</div>');
                        $resp = array('resp' => 1, 'message' => 'Receipt created', 'code' => $code, 'whereto' => $redirect_link);
                    }
                    
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }

        echo json_encode($resp);
    }

    public function update_receipt($code) {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        $client_id = $_POST['client'];
        if($client_id == '' || $client_id == null || $client_id == 'new') {
            $resp = array('resp' => 0, 'message' => 'Select a customer to proceed.');
            echo json_encode($resp);
            exit();
        }
        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();
        if(isset($_POST)) {
            $order_subtotal = 0;
            $order_tax_total = 0;
            $order_items = array();
            for($x = 0; $x < count($_POST['item']); $x++) {
                $qty = floatval($_POST['qty'][$x]);
                $unit_price = floatval($_POST['unit_price'][$x]);
                $tax_type_id = $_POST['tax_type'][$x];
                $tax_type = $this->Majorselects->this_tax_type($tax_type_id);
                $tax_rate = 0;
                if ($tax_type && isset($tax_type[0]->tax_rate)) {
                    $tax_rate = floatval($tax_type[0]->tax_rate);
                }
                $item_subtotal = $qty * $unit_price;
                $item_tax = $item_subtotal * ($tax_rate / 100);
                $item_total = $item_subtotal + $item_tax;
                $order_subtotal += $item_subtotal;
                $order_tax_total += $item_tax;
                $order_items[] = array(
                    'transaction_type_id' => $order->transaction_type_id,
                    'org_id' => $_SESSION['orgid'],
                    'order_id' => $order_id,
                    'item_name' => $_POST['item'][$x],
                    'description' => $_POST['description'][$x],
                    'qty' => $qty,
                    'tax_type_id' => $tax_type_id,
                    'tax_amount' => $item_tax,
                    'unit_price' => $unit_price,
                    'total_amount' => $item_total,
                );
            }
            // Apply discount
            $discount = floatval($_POST['totaldiscount']);
            $discount_type = $_POST['discount_type'];
            $discount_val = floatval($_POST['discount_val']);
            $discount_amount = 0;
            if ($discount_type == 'percent' && $discount_val > 0) {
                $discount_amount = ($order_subtotal + $order_tax_total) * ($discount_val / 100);
            } else if ($discount_type == 'flat' && $discount_val > 0) {
                $discount_amount = $discount_val;
            }
            $grand_total = $order_subtotal + $order_tax_total - $discount_amount;
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'client_id' => $client_id,
                'status_id' => $_POST['status'],
                'lpo_number' => $_POST['lpo_number'],
                'reference' => null,
                'order_date' => $_POST['receipt_date'],
                'due_date' => $_POST['due_date'],
                'currency_id' => $_POST['currency'],
                'sub_total' => $order_subtotal,
                'tax_amount' => $order_tax_total,
                'discount_amount' => $discount_amount,
                'discount_type' => $discount_type,
                'discount_field' => $discount_val,
                'narrative' => $_POST['narrative'],
            );
            if(isset($_POST['item'])) {
                if($this->db->update('orders', $form_data, array('order_id' => $order_id))){
                    $this->db->delete('order_items', array('order_id' => $order_id));
                    $result = $this->db->insert_batch('order_items', $order_items);
                    if (!$result) {
                        log_message('error', 'Order items insert failed: ' . print_r($this->db->error(), true));
                    }
                    $redirect_link = site_url('receipts/list');
                    $total_paid = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');
                    $balance = $grand_total - $total_paid;
                    if($balance > 0) {
                        // some pending bill. Redirect this to invoices
                        $this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11, 'order_balance' => $balance), array('order_id' => $order_id));
                        $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $order_id));
                        $redirect_link = site_url('receipts/profile/' . $this->encryptStringArray($order_id));
                    } else {
                        // bill cleared. Change status
                        $this->db->update('orders', array('status_id' => 1, 'order_balance' => 0), array('order_id' => $order_id));
                        $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($order_id));
                    }

                    $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> receipt successfully updated.</div>');
                    $resp = array('resp' => 1, 'message' => 'Receipt updated', 'code' => $code, 'whereto' => $redirect_link);
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'No items added to cart.');
            }
        } else {
            // $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            $resp = array('resp' => 0, 'message' => 'Action prohibited.');
        }

        echo json_encode($resp);
    }
    public function delete () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }

        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('orders', array('order_id' => $id))) {
            $this->db->delete('order_items', array('order_id' => $id));
            $resp = array('resp' => 1, 'message' => 'Receipt deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    // PAYMENTS START
    public function add_payment ($code) {
        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('receipts/profile/' . $code));
        }
        $order_id = $this->decryptStringArray($code);
        $order = $this->db->where('order_id', $order_id)->get('orders')->row();

        if(isset($_POST)) {
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'org_id' => $_SESSION['orgid'],
                'order_id' => $order_id,
                'payment_mode_id' => $_POST['payment_mode'],
                'payment_amount' => $_POST['amount_paying'],
                'reference' => $_POST['reference'],
                'payment_date' => $_POST['payment_date'],
                'due_date' => $_POST['due_date'],
                'paid_by' => $_POST['paid_by'],
                'narrative' => $_POST['narrative'],
            );
            if($this->db->insert('order_payments', $form_data)){

                $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');
                if($total_payment == $order->sub_total) {
                    // mark order as completed
                    $this->db->update('orders', array('status_id' => 1, 'transaction_type_id' => 1), array('order_id' => $order_id));
                    $this->db->update('order_items', array('transaction_type_id' => 1), array('order_id' => $order_id));
                }

                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Receipt payment received.</div>');
                redirect(site_url('receipts/profile/' . $code));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('receipts/profile/' . $code));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('receipts/profile/' . $code));
        }
    }

    public function delete_payment () {
        if(!$this->license()) {
            $resp = array('resp' => 0, 'message' => 'Renew your subscription first, under Billing.');
            echo json_encode($resp);
            exit();
        }
        
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        $payment = $this->db->where('id', $id)->get('order_payments')->row();
        if($this->db->delete('order_payments', array('id' => $id, 'org_id' => $_SESSION['orgid']))) {
            
            $redirect_link = site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id));
            $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $payment->order_id)->get('order_payments')->row('payment_amount');
            $order_total = $this->db->select_sum('sub_total')->where('order_id', $payment->order_id)->get('orders')->row('sub_total');
            if($total_payment == $order_total) {
                // mark order as completed
                $this->db->update('orders', array('status_id' => 1, 'transaction_type_id' => 1), array('order_id' => $payment->order_id));
                $this->db->update('order_items', array('transaction_type_id' => 1), array('order_id' => $payment->order_id));
                $resp = array('resp' => 1, 'message' => 'Payment deleted', 'whereto' => $redirect_link);
            } else {
                // mark order as approved but not complete
                $this->db->update('orders', array('status_id' => 2, 'transaction_type_id' => 11), array('order_id' => $payment->order_id));
                $this->db->update('order_items', array('transaction_type_id' => 11), array('order_id' => $payment->order_id));
                $redirect_link = site_url('invoice/profile/' . $this->encryptStringArray($payment->order_id));
                $resp = array('resp' => 1, 'message' => 'Payment deleted. This Receipt has been transfered to the Invoices.', 'whereto' => $redirect_link);
            }
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    public function get_payment () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $payment_modes = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
        $payment = $this->db->where('id', $id)->get('order_payments')->row();

        ?>
            <form class="form" action="<?= site_url('receipts/edit_payment/' . $code) ?>" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <label>Payment mode <i class="text-danger">*</i></label>
                        <select class="form-control" name="payment_mode" required>
                            <option value="">~Select payment mode~</option>
                            <?php
                            foreach ($payment_modes as $pm) {
                            ?>
                                <option value="<?= $pm->payment_mode_id ?>" <?=($pm->payment_mode_id == $payment->payment_mode_id) ? 'selected' : ''?> > <?= $pm->payment_mode_name ?> </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Amount receiving <i class="text-danger">*</i></label>
                        <input type="number" step="0.01" min="0" required class="form-control" value="<?= $payment->payment_amount?>" placeholder="enter paid amount" name="amount_paying">
                    </div>
                    <div class="col-md-6">
                        <label>Reference <small>(payment reference code)</small></label>
                        <input type="text" maxlength="30" minlength="2" class="form-control" placeholder="enter N/A if not available" name="reference" value="<?=$payment->reference?>">
                    </div>
                    <div class="col-md-6">
                        <label>Payment date  <i class="text-danger">*</i></label>
                        <input type="date" class="form-control" placeholder="enter date" name="payment_date" required value="<?=$payment->payment_date?>">
                    </div>
                    <div class="col-md-6">
                        <label>Due date <small><i>(especially cheques)</i></small></label>
                        <input type="date" class="form-control" placeholder="enter date" name="due_date" value="<?=$payment->due_date?>">
                    </div>
                    <div class="col-md-6">
                        <label>Paid by</label>
                        <input type="text" maxlength="20" minlength="2" class="form-control" placeholder="enter name of payer" name="paid_by" value="<?=$payment->paid_by?>">
                    </div>
                    <div class="col-md-12">
                        <label>Narrative </label>
                        <textarea class="form-control" name="narrative" placeholder="Write some description here..."><?=$payment->narrative?></textarea>
                    </div>

                    <div class="col-md-12">
                        <br />
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary float-end">Save</button>
                    </div>
                </div>
            </form>
        <?php
    }

    public function edit_payment ($code) {

        $id = $this->decryptStringArray($code, 2);
        $payment = $this->db->where('id', $id)->get('order_payments')->row();
        $order = $this->db->where('order_id', $payment->order_id)->get('orders')->row();

        if(!$this->license()) {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Renew your subscription first, under Billing.</div>');
            redirect(site_url('receipt/profile/' . $this->encryptStringArray($payment->order_id)));
        }

        if(isset($_POST)) {
            $form_data = array(                
                'user_id' => $_SESSION['userid'],
                'payment_mode_id' => $_POST['payment_mode'],
                'payment_amount' => $_POST['amount_paying'],
                'reference' => $_POST['reference'],
                'payment_date' => $_POST['payment_date'],
                'due_date' => $_POST['due_date'],
                'paid_by' => $_POST['paid_by'],
                'narrative' => $_POST['narrative'],
            );
            if($this->db->update('order_payments', $form_data, array('id' => $id))){

                $total_payment = $this->db->select_sum('payment_amount')->where('order_id', $payment->order_id)->get('order_payments')->row('payment_amount');
                if($total_payment == $order->sub_total) {
                    // mark order as completed
                    $this->db->update('orders', array('status_id' => 1), array('order_id' => $payment->order_id));
                } elseif($total_payment > $order->sub_total) {
                    // revert and tell notify that payments is in excess
                    $form_data = array(                
                        'payment_mode_id' => $payment->payment_mode,
                        'payment_amount' => $payment->payment_amount,
                        'reference' => $payment->reference,
                        'payment_date' => $payment->payment_date,
                        'due_date' => $payment->due_date,
                        'paid_by' => $payment->paid_by,
                        'narrative' => $payment->narrative,
                    );
                    $this->db->update('order_payments', $form_data, array('id' => $id));

                    $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Transaction undone because the balance is exceeded.</div>');
                    redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
                } elseif ($total_payment < $order->sub_total) {
                    $balance = $order->sub_total - $total_payment;
                    $this->db->update('orders', array('order_balance' => $balance), array('order_id' => $order->order_id));
                }

                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Receipt payment updated.</div>');
                redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited!</div>');
            redirect(site_url('receipts/profile/' . $this->encryptStringArray($payment->order_id)));
        }
        
    }
    // PAYMENTS END

}