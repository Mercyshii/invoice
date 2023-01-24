<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Activation extends MY_Controller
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

    /*** Start Index ***/
    public function home()
    {
        $this->data['page'] = 'Activation';
        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('admin/activation', $this->data);
        $this->load->view('inc/footer');
    }
    /*** End Index ***/

     // make online payment
     public function pay () {
    	$amount = $_POST['amount'];
    	$pay_phone = $_POST['phone'];
       $ref='IOS00'.$_SESSION['orgid'];
        try {
        	$phone = '254'.((int)$pay_phone);
       		$amount = (int)$amount;
        } catch (Exception $e) {
            echo 'Caught exception: ',  $e->getMessage(), "\n";
            exit();
		}
        
        date_default_timezone_set('Africa/Nairobi');

        // access token
        $consumer_key = '7B7Fcz12S8zhvZtq1nga3LoDOGrYb2OB';
        $consumer_secret = 'AHWUOo10pq8EKsAQ';
       

  $access_token_url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
  $initiate_url ='https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

  # callback url
   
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
        
        $BusinessShortCode = '4096539';
        $Timestamp = date('YmdHis');
        // $Timestamp = date('YYYYMMDDHHis');
        $PartyA = $phone;
        $Amount = $amount;
        $CallBackURL = 'https://site_url.com/call/callback';
         
    
        $AccountReference = $ref;
        $TransactionDesc = 'Activate';
        $Passkey = 'c9709b1046bb3beb5e27d0248404c0a6175c7bd6eaec64734beab71b00369db7';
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
            $expr=$this->db->where('org_id',$_SESSION['orgid'])->get('subscriptions')->row('expiry');
            $d=Date("Y-m-d h:i:sa");
            if(strtotime($expr) >= strtotime($d)){
                $expiry= date('Y-m-d h:i:sa', strtotime($expr. ' + 30 days'));
            }else{
                $expiry= date('Y-m-d h:i:sa', strtotime($d. ' + 30 days'));
          
            }
              // get response and store the details in the order table/ledger_header tbl
            $update_data = array(

                "org_id" => $_SESSION['orgid'],
                "amount" => 0,
                "start" => $d,
                "expiry" =>  $expiry,
                 "reference" =>  $MerchantRequestID,
                "status" => 0,
            );
            $condition = array(
                "org_id" => $_SESSION['orgid']
            );
            // print_r($_SESSION['orgid']);
            $this->db->update('subscriptions', $update_data, $condition);        	

        } catch (Exception $ex) {
            echo "ERROR!!! ".$ex;
        }

}

public function reconcile()
{
$callbackJSONData = file_get_contents('php://input');
  $logFile = "jiistkPushCallbackResponse.json";
  $log = fopen($logFile, "a");
  fwrite($log, $callbackJSONData);
  fclose($log);
 
  $callbackData= json_decode($callbackJSONData);
    $MerchantRequestID=$callbackData->Body->stkCallback->MerchantRequestID;
    $CheckoutRequestID=$callbackData->Body->stkCallback->CheckoutRequestID;
    $ResultCode = $callbackData->Body->stkCallback->ResultCode;
    $ResultDesc= $callbackData->Body->stkCallback->ResultDesc;
    $Amount    = $callbackData->Body->stkCallback->CallbackMetadata->Item[0]->Value;
    $MpesaReceiptNumber = $callbackData->Body->stkCallback->CallbackMetadata->Item[1]->Value;
   $Balance = $callbackData->stkCallback->Body->CallbackMetadata->Item[2]->Value;
    $TransactionDate = $callbackData->Body->stkCallback->CallbackMetadata->Item[3]->Value;;
   $PhoneNumber   = $callbackData->Body->stkCallback->CallbackMetadata->Item[4]->Value;

// $sql="INSERT INTO callback_push(MerchantRequestID,CheckoutRequestID,ResultCode,ResultDesc,Amount,MpesaReceiptNumber,Balance,TransactionDate,PhoneNumber
// )
//     VALUES('$MerchantRequestID','$CheckoutRequestID','$ResultCode','$ResultDesc','$Amount','$MpesaReceiptNumber','$Balance','$TransactionDate','$PhoneNumber')";
//     if($conn->query($sql)===TRUE);
// {
// echo "<script>alert('Your Registration Request has been sent.Wait for Approval'); window.location='affiliate-logn.php'</script>";    

// }
//         if(isset($response['stkCallback']['CallbackMetadata'])){
//             $CallbackMetadata       = $response['stkCallback']['CallbackMetadata']['Item'];

//             $amount                 = $CallbackMetadata[0]['Value'];
//             $mpesaReceiptNumber     = $CallbackMetadata[1]['Value'];
//             $phone                  = $CallbackMetadata[4]['Value'];
//         }
//  $update_data = array(

//                 "org_id" => $_SESSION['orgid'],
//                 "amount" => $amount,
//                 "start" => $d,
//                 "expiry" =>  $expiry,
//                 "status" => 1,
//             );
//             $condition = array(
//                 "org_id" => $_SESSION['orgid']
//             );
       
//       $this->db->update('subscriptions', $update_data, $condition);

//         return true;
//     });

//     echo json_encode($result);
//     $callbackJSONData = file_get_contents('php://input');
//     $logFile = "stkPushCallbackResponse.json";
//     $log = fopen($logFile, "a");
//     fwrite($log, $callbackJSONData);
//     fclose($log);
}
 public function rudi()
    {
        #get content
        $data = file_get_contents('php://input');
        if($data != null) {
            #some transaction took place
            echo "Data is available";
        } else {
            #no transaction
            echo "Data is null";
        }
        
        #whole data
        if($this->db->insert("mpesa_callbacks", array ("callback_data"  => $data))) {
            echo "Data Inserted Successfully";
        } else {
            echo "Data Not Inserted";
        }

        
        $data = json_decode($data);
        
        $stkCallback = $data->Body->stkCallback;

        echo "One /";

        $MerchantRequestID = $stkCallback->MerchantRequestID;
        $CheckoutRequestID = $stkCallback->CheckoutRequestID;
        $ResultCode        = $stkCallback->ResultCode;
        $ResultDesc        = $stkCallback->ResultDesc;
        $CallbackMetadata  = $stkCallback->CallbackMetadata;
        #$item              = $CallbackMetadata->item;

        echo "Two /";

        $Amount = null; $MpesaReceiptNumber = null; $Balance = null; $TransactionDate = null; $PhoneNumber = null;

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

        $insert_data = array(
            "merchantrequestid"     => $MerchantRequestID,
            "checkoutrequestid"     => $CheckoutRequestID,
            "businessshortcode"     => '208004',
            "resultcode"            => $ResultCode,
            "resultdesc"            => $ResultDesc,
            #"item"                  => $item,
            "phonenumber"           => $PhoneNumber,
            "mpesareceiptnumber"    => $MpesaReceiptNumber,
            "balance"               => $Balance,
            "transactiondate"       => $TransactionDate,
            "amount"                => $Amount
        );

        echo ' // Amount:='.$Amount.' - MerchantRequestID:='.$MerchantRequestID.' - MpesaReceiptNumber:='.$MpesaReceiptNumber.' - Balance:='.$Balance.' - TransactionDate:='.$TransactionDate.' - PhoneNumber:='.$PhoneNumber;

        if($this->db->insert("mpesa_payments", $insert_data)) {
            
            echo "Data Inserted Successfully";
        } else {
            echo "Data Not Inserted";
        }

        

    }
    
}
