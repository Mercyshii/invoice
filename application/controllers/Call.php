<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Call extends MY_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Majorselects');
        $this->load->model('Inserts');

    }
    

    public function callback()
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

$org=$this->db->where('reference',$MerchantRequestID)->get('subscriptions')->row('org_id');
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
            "amount"                => $Amount,
             "Org_id"                => $org,
        );

        echo ' // Amount:='.$Amount.' - MerchantRequestID:='.$MerchantRequestID.' - MpesaReceiptNumber:='.$MpesaReceiptNumber.' - Balance:='.$Balance.' - TransactionDate:='.$TransactionDate.' - PhoneNumber:='.$PhoneNumber;

        if($this->db->insert("mpesa_payments", $insert_data)) {
            if($Amount >0){
                  $update_data = array(
                "amount" =>$Amount,
                "status" => 1,
            );
            $condition = array(
                "reference" =>  $MerchantRequestID,
            ); 
            $this->db->update('subscriptions', $update_data, $condition); 
            }
        } 

        

    }
    


}
