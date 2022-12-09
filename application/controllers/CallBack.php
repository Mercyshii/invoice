<?php
        $callbackJSONData = file_get_contents('php://input');
        $logFile = "stkPushCallbackResponse.json";
        $log = fopen($logFile, "a");
        fwrite($log, $callbackJSONData);
        fclose($log);
       
        $callbackData= json_decode($callbackJSONData);
        print_r($callbackData);
    //       $MerchantRequestID=$callbackData->Body->stkCallback->MerchantRequestID;
    //       $CheckoutRequestID=$callbackData->Body->stkCallback->CheckoutRequestID;
    //       $ResultCode = $callbackData->Body->stkCallback->ResultCode;
    //       $ResultDesc= $callbackData->Body->stkCallback->ResultDesc;
    //       $Amount    = $callbackData->Body->stkCallback->CallbackMetadata->Item[0]->Value;
    //       $MpesaReceiptNumber = $callbackData->Body->stkCallback->CallbackMetadata->Item[1]->Value;
    //      $Balance = $callbackData->stkCallback->Body->CallbackMetadata->Item[2]->Value;
    //       $TransactionDate = $callbackData->Body->stkCallback->CallbackMetadata->Item[3]->Value;;
    //      $PhoneNumber   = $callbackData->Body->stkCallback->CallbackMetadata->Item[4]->Value;
      
    //   $sql="INSERT INTO callback_push(MerchantRequestID,CheckoutRequestID,ResultCode,ResultDesc,Amount,MpesaReceiptNumber,Balance,TransactionDate,PhoneNumber
    //   )
    //       VALUES('$MerchantRequestID','$CheckoutRequestID','$ResultCode','$ResultDesc','$Amount','$MpesaReceiptNumber','$Balance','$TransactionDate','$PhoneNumber')";
    //       if($conn->query($sql)===TRUE);
    //   {
    //   echo "<script>alert('Your Registration Request has been sent.Wait for Approval'); window.location='affiliate-logn.php'</script>";    
      
    //   }
?>