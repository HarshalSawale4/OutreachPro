<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please login');
}

require_once __DIR__ . '/config/razorpay.php';

$plan = $_GET['plan'] ?? '';
$cycle = $_GET['cycle'] ?? 'monthly';

// Plan amounts in paise (INR)
// Monthly prices: Micro ₹99, Basic ₹199, Pro ₹499, Business ₹999, Enterprise ₹1,999
// Annual prices: 20% discount on 12 months
$plans = [
    'micro' => [
        'monthly' => 9900,      // ₹99
        'annual'  => 95040      // ₹950 (20% off)
    ],
    'basic' => [
        'monthly' => 19900,     // ₹199
        'annual'  => 191040     // ₹1,910
    ],
    'pro' => [
        'monthly' => 49900,     // ₹499
        'annual'  => 479040     // ₹4,790
    ],
    'business' => [
        'monthly' => 99900,     // ₹999
        'annual'  => 959040     // ₹9,590
    ],
    'enterprise' => [
        'monthly' => 199900,    // ₹1,999
        'annual'  => 1919040    // ₹19,190
    ]
];

if (!isset($plans[$plan][$cycle])) {
    http_response_code(400);
    exit('Invalid plan or billing cycle');
}

$amount = $plans[$plan][$cycle];
$userId = $_SESSION['user_id'];

// Create Razorpay Order
$orderData = [
    'receipt'   => 'order_rcpt_' . $userId . '_' . time(),
    'amount'    => $amount,
    'currency'  => 'INR',
    'payment_capture' => 1,
    'notes' => [
        'user_id'   => $userId,
        'plan_name' => $plan,
        'billing_cycle' => $cycle
    ]
];

$razorpayOrder = $api->order->create($orderData);
$_SESSION['razorpay_order_id'] = $razorpayOrder['id'];

header('Content-Type: application/json');
echo json_encode([
    'order_id' => $razorpayOrder['id'],
    'amount'   => $amount,
    'key'      => $keyId
]);
?>