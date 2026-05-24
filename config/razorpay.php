<?php
// config/razorpay.php
require_once __DIR__ . '/../vendor/autoload.php';

use Razorpay\Api\Api;

// Replace with your actual Razorpay Test Keys (from dashboard)
$keyId     = 'rzp_test_SsW5o9VJUAvViN';   // Your Key ID
$keySecret = 'PhWS3RUrhxzHSUp1Wf1ekeyo';   // Your Key Secret

$api = new Api($keyId, $keySecret);
?>