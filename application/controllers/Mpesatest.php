<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mpesatest extends CI_Controller
{

    public $navigation = array();
    var $data;

    function __construct()
    {
        parent::__construct();
    	$this->load->model('Majorselects');
        $this->load->model('Inserts');
    }

    // make online payment
    public function stk_push () {
    	$amount = $_GET['amount'];
    	$phone1 = $_GET['phone'];
        $ref = $_GET['ref'];
        
        // convert to int to remove the first zero
        try {
        	$phone2 = (int)$phone1;
        	$phone2 = '254'.$phone2; #concat to add the 254

       		// make amount be round figure
       		$amount = (int)$amount;
        } catch (Exception $e) {
            echo 'Caught exception: ',  $e->getMessage(), "\n";
            exit();
		}
        
        date_default_timezone_set('Africa/Nairobi');

        // access token
        $consumer_key = 'oTzRcZZOI1pZju9Qcfjr3f25mPAkdJA6';
        $consumer_secret = 'SA9Ih6Hnq4ZzA9wo';

        $access_token_url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'; 
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $access_token_url);
        $credentials = base64_encode($consumer_key.':'.$consumer_secret);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials)); //setting a custom header
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $curl_response = curl_exec($curl);
        
        $access_token = json_decode($curl_response)->access_token;

        curl_close($curl);
        // initiating the transaction
        $initiate_url = 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

        $stkHeader = array('Content-Type:application/json','Authorization:Bearer '.$access_token);
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $initiate_url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $stkHeader); //setting custom header
        
        $BusinessShortCode = '208004';
        $Timestamp = date('YmdHis');
        // $Timestamp = date('YYYYMMDDHHis');
        $PartyA = $phone2;
        $Amount = $amount;
        $CallBackURL = 'https://portal2.tnhlab.org/chudo/rudi';
        $AccountReference = $ref;
        $TransactionDesc = 'PoS Sale ';
        $Passkey = '17f3656231090d1b81f2ae91d7e10313d6d138de1a9db64659fa369511217d62';
        $Password = base64_encode($BusinessShortCode.$Passkey.$Timestamp);
        
        $curl_post_data = array(
            // Fill in the request parameters with valid values
            'BusinessShortCode' => $BusinessShortCode,
            'Password' => $Password,
            'Timestamp' => $Timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => $Amount,
            'PartyA' => $PartyA,
            'PartyB' => $BusinessShortCode,
            'PhoneNumber' => $PartyA,
            'CallBackURL' => $CallBackURL,
            'AccountReference' => $AccountReference,
            'TransactionDesc' => $TransactionDesc
        );
        
        $data_string = json_encode($curl_post_data);
        
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
        
        $curl_response = curl_exec($curl);        
        print_r($curl_response); //print response       
        curl_close($curl);
		
    	// store feedback start
    	$resp_data = json_decode($curl_response);
        $MerchantRequestID = $resp_data->MerchantRequestID;
        $CheckoutRequestID = $resp_data->CheckoutRequestID;
        $ResponseCode = $resp_data->ResponseCode;

        try {
            // get response and store the details in the order table/ledger_header tbl
            $update_data = array(
                "MerchantRequestID" => $MerchantRequestID,
                "CheckoutRequestID" => $CheckoutRequestID,
                "ResponseCode" => $ResponseCode
            );
            $condition = array(
                "bill_no" => $ref
            );
            $this->db->update('orders', $update_data, $condition);        	

        } catch (Exception $ex) {
            echo "ERROR!!! ".$ex;
        }
    	// store feedback end
    

    }


}
