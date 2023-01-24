<?php
$con = mysqli_connect('localhost', 'root', 'Jiwani@1');
$db = mysqli_select_db($con, 'jiproperty');

if(!$db || !$con) { echo "<h1>No Connection</h1>"; exit(); }


$phone = $message = null;
$ch = curl_init('http://127.0.0.1/jiproperty/data/send_sms');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$select = "SELECT sms_id, phone, message FROM sms WHERE sent = 0 LIMIT 10 ";
$execute = mysqli_query($con,$select);
while($row = mysqli_fetch_array($execute)) {

    // get the sms balance all the time
    $credit = mysqli_query($con, "SELECT * FROM sms_credit WHERE id = 1");
    $credit_row = mysqli_fetch_assoc($credit);
    $credo = $credit_row['credit_balance'];

    if($credo < 1) break;

    $phone = $row['phone'];
    $message = $row['message'];
    $smsid = $row['sms_id'];

    $post = array(
        'phone' => $phone,
        'message' => $message,
    );
    var_dump($post);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    // execute!
    $response = curl_exec($ch);
    // update status in the database
    $update = "UPDATE sms SET sent = 1 WHERE sms_id = '$smsid' ";
    mysqli_query($con,$update);
    var_dump($response);
}

// close the connection, release resources used
curl_close($ch);
mysqli_close($con);

exit();