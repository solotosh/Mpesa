<?php


$merchant_request_id = $_GET['MerchantRequestID'];
$checkout_request_id = $_GET['CheckoutRequestID'];
$response_code = $_GET['ResponseCode'];
$response_description = $_GET['ResponseDescription'];


?>



<!DOCTYPE html>
<html>
<head>
    <title>Transaction Successful</title>
</head>
<body>
    <h1>Transaction Successful!</h1>
    <p>Thank you for your payment. Your payment details are:</p>
    <ul>
        <li>Merchant Request ID: <?php echo $_GET['MerchantRequestID']; ?></li>
        <li>Checkout Request ID: <?php echo $_GET['CheckoutRequestID']; ?></li>
        <li>Response Code: <?php echo $_GET['ResponseCode']; ?></li>
        <li>Response Description: <?php echo $_GET['ResponseDescription']; ?></li>
    </ul>
</body>
</html>


