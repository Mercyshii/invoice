<?php
$con = mysqli_connect('localhost', 'root', 'Jiwani@1');
$db = mysqli_select_db($con, 'jiproperty');

if(!$db || !$con) { echo "<h1>No Connection</h1>"; exit(); }

// $insert = "INSERT into user_group (user_id, group_id) VALUES ('1','2')";
// mysqli_query($con,$insert);
// mysqli_close($con);
// exit();

// Get SMS Balance
$balance = 0;
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://127.0.0.1/jiproperty/data/get_balance',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
));
$balance = curl_exec($curl);
curl_close($curl);
// ------
// SMS Balance End


$phone = $message = null;
$rate = 0.95;
$ch = curl_init('http://127.0.0.1/jiproperty/data/send_sms');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$select = "SELECT sms_id, phone, message FROM sms WHERE sent = 0 LIMIT 10 ";
$execute = mysqli_query($con,$select);
while($row = mysqli_fetch_array($execute)) {

    // get the sms balance all the time
    // $credit = mysqli_query($con, "SELECT * FROM sms_credit WHERE id = 1");
    // $credit_row = mysqli_fetch_assoc($credit);
    // $credo = $credit_row['credit_balance'];
    $credo = $balance;

    if($row['phone'] == '' || $row['phone'] == null) continue;
    
    if($credo < $rate) break;
    // reduce the credo balance
    $balance -= $rate;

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