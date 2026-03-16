<?php
date_default_timezone_set('Africa/Nairobi');
header('Content-Type: application/json');

$consumer_key = 'HC9I5k8omsG1IJPilbO7GpwJTNwCAGGq';
$consumer_secret = 'Swh1vNfXBmjsrNr9';
$Business_Code = '174379';
$Passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$Type_of_Transaction = 'CustomerPayBillOnline';
$Token_URL = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
$OnlinePayment = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$CallBackURL = 'https://wiyetagirls.sc.ke/APA/callback.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Use POST to initiate an STK push.',
    ], JSON_PRETTY_PRINT);
    exit;
}

$phone_number = preg_replace('/\D+/', '', $_POST['phone_number'] ?? '');
$total_amount = (int) ($_POST['total_amount'] ?? 0);

if ($phone_number === '' || $total_amount <= 0) {
    http_response_code(422);
    echo json_encode([
        'error' => 'phone_number and total_amount are required.',
    ], JSON_PRETTY_PRINT);
    exit;
}

if (strlen($phone_number) === 10 && substr($phone_number, 0, 1) === '0') {
    $phone_number = '254' . substr($phone_number, 1);
} elseif (strlen($phone_number) === 9 && substr($phone_number, 0, 1) === '7') {
    $phone_number = '254' . $phone_number;
}

$Time_Stamp = date('YmdHis');
$password = base64_encode($Business_Code . $Passkey . $Time_Stamp);

$curl_Tranfer = curl_init($Token_URL);
curl_setopt($curl_Tranfer, CURLOPT_HTTPHEADER, ['Content-Type:application/json; charset=utf-8']);
curl_setopt($curl_Tranfer, CURLOPT_HEADER, false);
curl_setopt($curl_Tranfer, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl_Tranfer, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl_Tranfer, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($curl_Tranfer, CURLOPT_USERPWD, $consumer_key . ':' . $consumer_secret);

$curl_Tranfer_response = curl_exec($curl_Tranfer);
$token_http_code = curl_getinfo($curl_Tranfer, CURLINFO_HTTP_CODE);
$token_curl_error = curl_error($curl_Tranfer);
curl_close($curl_Tranfer);

if ($curl_Tranfer_response === false) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Unable to contact the M-Pesa token endpoint.',
        'details' => $token_curl_error,
    ], JSON_PRETTY_PRINT);
    exit;
}

$token_payload = json_decode($curl_Tranfer_response, true);

if (json_last_error() !== JSON_ERROR_NONE || empty($token_payload['access_token'])) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Failed to retrieve a valid access token from M-Pesa.',
        'httpStatus' => $token_http_code,
        'response' => $token_payload ?? $curl_Tranfer_response,
    ], JSON_PRETTY_PRINT);
    exit;
}

$token = $token_payload['access_token'];

$curl_Tranfer2 = curl_init($OnlinePayment);
curl_setopt($curl_Tranfer2, CURLOPT_HTTPHEADER, [
    'Content-Type:application/json',
    'Authorization:Bearer ' . $token,
]);

$curl_Tranfer2_post_data = [
    'BusinessShortCode' => $Business_Code,
    'Password' => $password,
    'Timestamp' => $Time_Stamp,
    'TransactionType' => $Type_of_Transaction,
    'Amount' => $total_amount,
    'PartyA' => $phone_number,
    'PartyB' => $Business_Code,
    'PhoneNumber' => $phone_number,
    'CallBackURL' => $CallBackURL,
    'AccountReference' => 'Solomon Gitonga testing',
    'TransactionDesc' => 'Test',
];

$data2_string = json_encode($curl_Tranfer2_post_data);

curl_setopt($curl_Tranfer2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl_Tranfer2, CURLOPT_POST, true);
curl_setopt($curl_Tranfer2, CURLOPT_POSTFIELDS, $data2_string);
curl_setopt($curl_Tranfer2, CURLOPT_HEADER, false);
curl_setopt($curl_Tranfer2, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl_Tranfer2, CURLOPT_SSL_VERIFYHOST, 0);

$stk_response = curl_exec($curl_Tranfer2);
$stk_http_code = curl_getinfo($curl_Tranfer2, CURLINFO_HTTP_CODE);
$stk_curl_error = curl_error($curl_Tranfer2);
curl_close($curl_Tranfer2);

if ($stk_response === false) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Unable to contact the M-Pesa STK endpoint.',
        'details' => $stk_curl_error,
    ], JSON_PRETTY_PRINT);
    exit;
}

$curl_Tranfer2_response = json_decode($stk_response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Received a non-JSON response from the M-Pesa STK endpoint.',
        'httpStatus' => $stk_http_code,
        'response' => $stk_response,
    ], JSON_PRETTY_PRINT);
    exit;
}

if ($stk_http_code >= 400) {
    http_response_code(502);
}

echo json_encode($curl_Tranfer2_response, JSON_PRETTY_PRINT);
?>
