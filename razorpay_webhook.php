<?php
// razorpay_webhook.php
$webhookSecret = 'YOUR_WEBHOOK_SECRET';   // Set the same secret in Razorpay Dashboard
$payload = @file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

$computedSignature = hash_hmac('sha256', $payload, $webhookSecret);
if (!hash_equals($computedSignature, $signature)) {
    http_response_code(400);
    exit('Invalid signature');
}

$event = json_decode($payload, true);
if ($event['event'] === 'payment.captured') {
    $notes = $event['payload']['payment']['entity']['notes'];
    $userId = $notes['user_id'] ?? null;
    $plan   = $notes['plan_name'] ?? null;

    if ($userId && $plan) {
        include 'db.php';
        $limits = ['basic' => 500, 'pro' => 2000, 'business' => 10000];
        $dailyLimit = $limits[$plan] ?? 500;
        mysqli_query($conn, "UPDATE users SET 
            plan = '$plan',
            daily_limit = $dailyLimit,
            subscription_status = 'active'
            WHERE id = $userId");
    }
}
http_response_code(200);