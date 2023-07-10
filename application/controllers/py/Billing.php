<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Billing extends MY_Controller
{

    public $role;
    public $username;
    var $data;
    var $consumer_key;
    var $consumer_secret;
    var $access_token_url;
    var $initiate_url;
    var $callback;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Sms_Model', 'sms');
        $this->load->model('Mailing');

        $this->consumer_key = '1JfAeplq5yh0OVHNTbfelP1PinVCWdx7';
        $this->consumer_secret = 'GVj4fcBW9gLxytrt';
        $this->access_token_url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'; 
        // $this->access_token_url = 'https://api.safaricom.co.ke/oauth/v1/generate'; 
        $this->initiate_url  = 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
        $this->callback = 'https://www.zurulife.africa/py/zurupay/rudi';
    }

    function card()
    {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if (!isset($_SESSION['username'])) {
            echo json_encode($resp);
            exit();
        }

        if (isset($_GET)) {
            // get payment parameters
            echo json_encode($resp);
            exit();
        }

        $card_number = $expiry_month = $expiry_year = $cvc = $listcode = $days = $amount = $ref = null;
        $listcode =  (isset($_GET['listcode'])) ? $_GET['listcode'] : null;

        $user = (isset($_SESSION['clientid'])) ? $this->db->where('id', $_SESSION['clientid'])->get('clients')->row() : array();
        $listid = $this->CI->decryptStringArray($listcode);
        $list = $this->db->select('place_name, reference, place_price')->from('listings')->where('id', $listid)->get()->row();

        $card_number = (isset($_GET['cardnumber'])) ? $_GET['cardnumber'] : null;
        $expiry_month = (isset($_GET['expirymonth'])) ? $_GET['expirymonth'] : null;
        $expiry_year = (isset($_GET['expiryyear'])) ? $_GET['expiryyear'] : null;
        $cvc = (isset($_GET['cvc'])) ? $_GET['cvc'] : null;
        $days =  (isset($_GET['period'])) ? $_GET['period'] : 1;
        $amount =  (isset($_GET['amount'])) ? $_GET['amount'] : $list->place_price;

        $ref = $this->db->select_max('booking_id')->get('bookings')->row();
        $ref = strtoupper(uniqid() . $ref);
        $ref = substr(str_shuffle($ref), 0, 9);
        $ref =  uniqid('Z') . $ref;

        if ($card_number == null) {
            $resp = array('resp' => 2, 'message' => 'Card Number is required');
            echo json_encode($resp);
            exit();
        }
        if ($expiry_month == null) {
            $resp = array('resp' => 2, 'message' => 'Card Expiry Month is required');
            echo json_encode($resp);
            exit();
        }
        if ($expiry_year == null) {
            $resp = array('resp' => 2, 'message' => 'Card Expiry Year is required');
            echo json_encode($resp);
            exit();
        }
        if ($cvc == null) {
            $resp = array('resp' => 2, 'message' => 'Card CVC is required');
            echo json_encode($resp);
            exit();
        }
        if (strlen($card_number) != 16) {
            $resp = array('resp' => 2, 'message' => 'Card number must be 16 digits');
            echo json_encode($resp);
            exit();
        }
        $today = strtotime(date('m-Y'));
        $carddate = strtotime($expiry_month . '-' . $expiry_year);
        if ($carddate < $today) {
            $resp = array('resp' => 2, 'message' => 'Card expired');
            echo json_encode($resp);
            exit();
        }

        $phonecode = str_replace('+', '', $user->phone_code);
        $phone = $phonecode . (int)$user->phone;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://chpter.co/api/payment/payment-initiate-callback/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
                                        "customer_details": {
                                            "payment_method": "CARD",
                                            "full_name": "' . $user->first_name . ' ' . $user->last_name . '",
                                            "location": "' . $user->address . '",
                                            "phone_number": "' . $phone . '",
                                            "email": "' . $user->email . '"
                                        },
                                        "products": [
                                            {
                                            "product_name": "' . $list->place_name . '",
                                            "quantity": ' . $days . ',
                                            "unit_price": ' . $list->place_price . '
                                            }
                                        ],
                                        "amount": {
                                            "currency": "kes",
                                            "delivery_fee": 0,
                                            "discount_fee": 0,
                                            "total": ' . $amount . '
                                        },
                                        "card_details": {
                                            "card_number": "' . $card_number . '",
                                            "expiry_month": "' . $expiry_month . '",
                                            "expiry_year": "' . $expiry_year . '",
                                            "cvc": "' . $cvc . '"
                                        },
                                        "callback_details": {
                                            "transaction_reference": "' . $ref . '",
                                            "callback_url": "https://www.zurulife.africa/py/zurupay/rudi/"
                                        }
                                    }',
            CURLOPT_HTTPHEADER => array(
                'domain: zurulife.africa',
                'Authorization: Token chpter_pk_2b4037c1c8510a764057f34219eae3cc6873b51b5ee9d95a92952699f02630638b760dfb5d3dcd56',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }
    function mpesa()
    {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if (!isset($_SESSION['username'])) {
            echo json_encode($resp);
            exit();
        }

        if (isset($_GET)) {
            // get payment parameters
            echo json_encode($resp);
            exit();
        }

        $phone = $listcode = $days = $amount = $ref = null;
        $listcode =  (isset($_GET['listcode'])) ? $_GET['listcode'] : null;

        $user = (isset($_SESSION['clientid'])) ? $this->db->where('id', $_SESSION['clientid'])->get('clients')->row() : array();
        $listid = $this->CI->decryptStringArray($listcode);
        $list = $this->db->select('place_name, reference, place_price')->from('listings')->where('id', $listid)->get()->row();

        $phone = (isset($_GET['phone'])) ? $_GET['phone'] : $user->phone;
        $days =  (isset($_GET['period'])) ? $_GET['period'] : 1;
        $amount =  (isset($_GET['amount'])) ? $_GET['amount'] : $list->place_price;

        $ref = $this->db->select_max('booking_id')->get('bookings')->row();
        $ref = strtoupper(uniqid() . $ref);
        $ref = substr(str_shuffle($ref), 0, 9);
        $ref =  uniqid('Z') . $ref;

        if ($phone == null) {
            $resp = array('resp' => 2, 'message' => 'Phone number is required');
            echo json_encode($resp);
            exit();
        }

        $phonecode = str_replace('+', '', $user->phone_code);
        $phone = $phonecode . (int)$phone;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://chpter.co/api/payment/payment-initiate-callback/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
                                        "customer_details": {
                                            "payment_method": "MPesa",
                                            "full_name": "' . $user->first_name . ' ' . $user->last_name . '",
                                            "location": "' . $user->address . '",
                                            "phone_number": "' . $phone . '",
                                            "email": "' . $user->email . '"
                                        },
                                        "products": [
                                            {
                                            "product_name": "' . $list->place_name . '",
                                            "quantity": ' . $days . ',
                                            "unit_price": ' . $list->place_price . '
                                            }
                                        ],
                                        "amount": {
                                            "currency": "kes",
                                            "delivery_fee": 0,
                                            "discount_fee": 0,
                                            "total": ' . $amount . '
                                        },
                                        "callback_details": {
                                            "transaction_reference": "123456789123",
                                            "callback_url": "https://www.zurulife.africa/py/zurupay/rudi/"
                                        }
                                    }',
            CURLOPT_HTTPHEADER => array(
                'domain: zurulife.africa',
                'Authorization: Token chpter_pk_2b4037c1c8510a764057f34219eae3cc6873b51b5ee9d95a92952699f02630638b760dfb5d3dcd56',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }
    public function daraja_rudi()
    {
        $data = file_get_contents('php://input');
        if($data != null) {
            #some transaction took place
            echo "Data is available";
        } else {
            #no transaction
            echo "Data is null";
        }
        
        #whole data
        if ($this->db->insert("callbacks", array("narrative"  => $data))) {
            $insertID = $this->db->insert_id();
            echo "Data Inserted Successfully";
        } else {
            echo "Data Not Inserted";
        }
        
        $data = json_decode($data);
        
        $stkCallback = $data->Body->stkCallback;

        echo "One /<br/>";

        $MerchantRequestID = $stkCallback->MerchantRequestID;
        $CheckoutRequestID = $stkCallback->CheckoutRequestID;
        $ResultCode        = $stkCallback->ResultCode;
        $ResultDesc        = $stkCallback->ResultDesc;
        $CallbackMetadata  = (isset($stkCallback->CallbackMetadata)) ? $stkCallback->CallbackMetadata : null;
        #$item              = $CallbackMetadata->item;

        echo "Two /<br/>";

        $Amount = null; $MpesaReceiptNumber = null; $Balance = null; $TransactionDate = null; $PhoneNumber = null;

        if(is_array($CallbackMetadata)) {
            foreach($CallbackMetadata as $dt) {
                foreach($dt as $k) {
                    $j = 0;
                    $key = null;
                    foreach($k as $x) {
                        #echo " // ";
                        if($j == 0) {
                            $key = $x;
                        }
                        elseif($j == 1) {
                            if($key == "Amount") $Amount = $x;
                            if($key == "MpesaReceiptNumber") $MpesaReceiptNumber = $x;
                            if($key == "Balance") $Balance = $x;
                            if($key == "TransactionDate") $TransactionDate = $x;
                            if($key == "PhoneNumber") $PhoneNumber = $x;
                        }
                        $j++;
                    }
                }
            }
        }

        $subscription_data = $this->db->where('merchantrequestid', $MerchantRequestID)->get('subscriptions')->row();

        // vunja data
        // $data = json_decode($data, true);
        $respdata = array();
        if ($ResultCode == 0) {
            // success
            $this->success_booking($subscription_data->reference);
            $respdata = array(
                'callback_reference' => $MerchantRequestID,
                'merchantrequestid' => $MerchantRequestID,
                'checkoutrequestid' => $CheckoutRequestID,
                'response_status' => $ResultCode,
                'payment_method' => 'Mpesa',
                'message' => $ResultDesc,
                'amount' => $Amount,
                'amount_captured' => $Amount,
                'payment_status' => 'Paid',
                'transaction_id' => $subscription_data->reference,
                'transaction_id2' => $MpesaReceiptNumber,
                'transactiondate' => $TransactionDate,
                'paid' => 'True',
            );
        } else {
            $respdata = array(
                'callback_reference' => $MerchantRequestID,
                'response_status' => $ResultCode,
                'message' => $ResultDesc,
                'amount' => 0,
                'payment_status' => 'Unpaid',
                'transaction_id' => $subscription_data->reference,
                'paid' => 'False',
            );
            $this->db->delete('subscriptions', array('id' => $subscription_data->id));
        } 
        if (count($respdata) > 0) {
            if (!$this->db->update('callbacks', $respdata, array('id' => $insertID))) {
                $this->db->update('callbacks', $respdata, array('message' => $this->db->last_query));
            }
        } else {
            echo 'No broken data';
            // $this->sms->send('0707866136', 'New payment: ' . $data['amount']); // sends the sms automatically
        }
    }

    public function success_booking($subscription_code = null)
    {
        if ($subscription_code == null || $subscription_code == '') {
            exit;
        }
        // get subscription and send sms
        $subscription = $this->db->where('reference', $subscription_code)->get('subscriptions')->row();
        $org = $this->db->where('org_id', $subscription->org_id)->get('orgs')->row();
        $user = $this->db->select('phone, firstname, email')->from('entitys')->where('org_id', $subscription->org_id)->get()->row();
        // mark as paid & status to 2
        $this->db->update('subscriptions', array('status' => 2, 'paid' => 1), array('reference' => $subscription_code));

        $admin_sms = 'New subscription #' . $subscription_code;
        $this->sms->send('0707866136', $admin_sms); // sends the sms automatically
        // SMS End

        // Email Start
        $email_body = '<div style="background-color: #edece9;">
                            <p style="background-color: #fff; padding: 10px; margin: 10% 20% 20% 20%;">
                            Cheers ' . $user->firstname . '. <br/><br/>
                            Your subscription is successful. The subscription code is ' . $subscription_code . ', expiring on '.$subscription->expiry.'. <br/><br/>
                            Regards.<br/>
                            Bot. <br/>
                            <b>Invoice SaSa<sup>TM</sup> </b>
                            </p>
                        </div>';
        $email_data = array(
            array( // host
                "org_id"            => 0,
                "sys_email_id"      => 1,
                "table_id"          => $subscription->id,
                "table_name"        => 'subscriptions',
                "emailed"           => false,
                "email_recipient"   => $user->email,
                "email_cc"          => null,
                "email_subject"     => 'Successful! - ' . $subscription_code,
                "email_body"        => $email_body
            )
        );
        $this->db->insert_batch('sys_emailed', $email_data);
        $this->Mailing->send_email($user->email, 'Successful! - ' . $subscription_code, $email_body, null);
        // Email END
    }

    public function sms()
    {
        $this->sms->send('0707866136', 'Hello world');
        // $user = (isset($_SESSION['clientid'])) ? $this->db->where('id', $_SESSION['clientid'])->get('clients')->row() : array();
        // $phonecode = trim(str_replace('+', '', $user->phone_code));
        // $phone = '0707866136';
        // $phone = trim($phonecode.(int)$phone);
        // echo $phone;
    }

}
