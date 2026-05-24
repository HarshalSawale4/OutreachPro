<?php
session_start();
require_once __DIR__ . '/config/razorpay.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$input = json_decode(file_get_contents('php://input'), true);
$orderId    = $input['razorpay_order_id'] ?? '';
$paymentId  = $input['razorpay_payment_id'] ?? '';
$signature  = $input['razorpay_signature'] ?? '';
$plan       = $input['plan'] ?? '';
$cycle      = $input['cycle'] ?? 'monthly';

if (!$orderId || !$paymentId || !$signature || !$plan) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

// Monthly limits and prices
$limits = [
    'micro'      => 500,
    'basic'      => 1000,
    'pro'        => 2500,
    'business'   => 5000,
    'enterprise' => 10000
];

// Prices in rupees (actual amount charged)
$prices = [
    'micro'      => 99,
    'basic'      => 199,
    'pro'        => 499,
    'business'   => 999,
    'enterprise' => 1999
];

if (!isset($limits[$plan])) {
    echo json_encode(['success' => false, 'message' => 'Invalid plan']);
    exit;
}

$monthlyLimit = $limits[$plan];
$amountPaid = $prices[$plan];

try {
    // 1. Verify payment signature
    $attributes = [
        'razorpay_order_id'   => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature'  => $signature
    ];
    $api->utility->verifyPaymentSignature($attributes);

    // 2. Fetch payment to double-check status
    $payment = $api->payment->fetch($paymentId);
    if ($payment->status !== 'captured') {
        throw new Exception('Payment not captured');
    }

    // 3. Get user ID from session
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('User not logged in');
    }
    $userId = (int)$_SESSION['user_id'];

    // 4. Update user's plan and monthly limit
    $query = "UPDATE users SET 
        plan = '$plan',
        monthly_limit = $monthlyLimit,
        subscription_status = 'active',
        billing_cycle = '$cycle',
        updated_at = NOW()
        WHERE id = $userId";
    
    if (!mysqli_query($conn, $query)) {
        throw new Exception('Database update failed: ' . mysqli_error($conn));
    }

    // 5. RECORD PAYMENT IN PAYMENTS TABLE (This adds to revenue)
    $insertPayment = "INSERT INTO payments (user_id, plan, amount, payment_id, status, created_at) 
                      VALUES ($userId, '$plan', $amountPaid, '$paymentId', 'success', NOW())";
    
    if (!mysqli_query($conn, $insertPayment)) {
        error_log("Failed to record payment: " . mysqli_error($conn));
        // Don't throw exception - payment already processed
    }

    // Update session
    $_SESSION['plan'] = $plan;
    $_SESSION['monthly_limit'] = $monthlyLimit;
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>