<?php
header("Content-Type:application/json");
$data = file_get_contents("php://input");
$response = json_decode($data, true);

// Retrieve the values from the response
$MerchantRequestID = $response['Body']['stkCallback']['MerchantRequestID'];
$CheckoutRequestID = $response['Body']['stkCallback']['CheckoutRequestID'];
$ResultCode = $response['Body']['stkCallback']['ResultCode'];
$ResultDesc = $response['Body']['stkCallback']['ResultDesc'];

// You can use the MerchantRequestID and CheckoutRequestID to identify the transaction in your system
// You can also use the ResultCode and ResultDesc to determine if the transaction was successful or not

// Your code logic here to update the transaction status in your system based on the response values

// Create an Mpesastkresponse.json file in the wiyetagirls server
$file_path = $_SERVER['DOCUMENT_ROOT'] . "/APA/Mpesastkresponse.json";
$file_content = json_encode($response, JSON_PRETTY_PRINT);
file_put_contents($file_path, $file_content);

// Return a response to Safaricom indicating that you have received the callback
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'The service was accepted'], JSON_PRETTY_PRINT);

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
