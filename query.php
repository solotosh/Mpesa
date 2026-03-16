<?php
date_default_timezone_set('Africa/Nairobi');
$query_url='';
$Business_Code = '174379';
$Time_Stamp = date("Ymdhis");

$Passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$password = base64_encode($Business_Code . $Passkey . $Time_Stamp);

$CheckoutRequestID ='';
$query_header=['Content-Type:application/json', 'Authorization:Bearer '. $token'];


$curl =curl_init();
curl_setopt($curl_Tranfer, CURLOPT_URL, $Token_URL);
curl_setopt($curl_Tranfer, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $credentials));

$curl_Tranfer2_post_data = array(
    'BusinessShortCode' => $Business_Code,
    'Password' => $password,
    'Timestamp' =>$Time_Stamp,
    'TransactionType' =>$Type_of_Transaction,
    'Amount' => $total_amount,
    'PartyA' => $phone_number,
    'PartyB' => $Business_Code,
    'PhoneNumber' => $phone_number,
    'CallBackURL' => $CallBackURL,
    'AccountReference' => 'Solomon Gitonga testing',
    'TransactionDesc' => 'Test',
);
