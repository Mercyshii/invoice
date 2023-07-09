<?php

class Billing_Model extends CI_Model
{
    var $data;

    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }
    public function daraja ($phone, $amount, $reference, $subscription_id = null) {      
        $consumer_key = '7B7Fcz12S8zhvZtq1nga3LoDOGrYb2OB';
        $consumer_secret = 'AHWUOo10pq8EKsAQ';
        $access_token_url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'; 
        $initiate_url  = 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
        $callback = 'https://invoice.iosoftsolutions.co/py/billing/daraja_rudi';

        $phone1 = $phone;
        $amount = (int)$amount;

        // $amount = 1;
        $ref = $reference;
        
        #convert to int to remove the first zero
        try {
        	$phone2 = (int)$phone1;
        	$phone2 = '254'.$phone2; #concat to add the 254

       		#make amount be round figure
       		$amount = (int)$amount;
        } catch (Exception $e) {
            echo 'Caught exception: ',  $e->getMessage(), "\n";
            exit();
		}
        
        date_default_timezone_set('Africa/Nairobi');

        #access token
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
        #initiating the transaction

        $stkHeader = array('Content-Type:application/json','Authorization:Bearer '.$access_token);
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $initiate_url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $stkHeader); //setting custom header
        
        $BusinessShortCode = '4096539'; // iosoft
        $Timestamp = date('YmdHis');
        //$Timestamp = date('YYYYMMDDHHis');
        $PartyA = $phone2;
        $Amount = $amount;
        $CallBackURL = $callback;
        $AccountReference = $ref;
        $TransactionDesc = 'Invoice SaSa';
        $Passkey = 'c9709b1046bb3beb5e27d0248404c0a6175c7bd6eaec64734beab71b00369db7';
        $Password = base64_encode($BusinessShortCode.$Passkey.$Timestamp);
        
        $curl_post_data = array(
            //Fill in the request parameters with valid values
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
        
        curl_close($curl);

        $resp = array('resp' => 0, 'message' => 'Do Not Try This!');
		
    	#store feedback start
    	$resp_data = json_decode($curl_response);
        $MerchantRequestID = $resp_data->MerchantRequestID;
        $CheckoutRequestID = $resp_data->CheckoutRequestID;
        $ResponseCode = $resp_data->ResponseCode;
        $CustomerMessage = $resp_data->CustomerMessage;        

        $update_data = array(
            "merchantrequestid" => $MerchantRequestID,
            "checkoutrequestid" => $CheckoutRequestID,
            "responsecode" => $ResponseCode,
            "api_response_message" => $CustomerMessage,
        );
        $condition = array( "id" => $subscription_id );
        
        $this->db->update('subscriptions', $update_data, $condition); 

        if(isset($ResponseCode)) {
            if($ResponseCode == 0) {
                $resp = array('resp' => 1, 'message' => $CustomerMessage . '. Check your phone and insert PIN');
            } else {
                // delete subscription
                $this->db->delete('subscriptions', $condition);
                $resp = array('resp' => 0, 'message' => $CustomerMessage);
            }
        } else {
            // failed
            // delete subscription
            $this->db->delete('subscriptions', $condition);
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
        }

        return json_encode($resp);

    }

}










