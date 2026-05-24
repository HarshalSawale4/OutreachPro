<?php
header('Content-Type: application/json');

include __DIR__ . '/../db.php';

$data = json_decode(file_get_contents('php://input'), true);
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$mobile = $data['mobile'] ?? '';
$password = $data['password'] ?? '';
$company = $data['company'] ?? '';

if(empty($name) || empty($email) || empty($mobile) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

if(strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Check if email exists
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if(mysqli_stmt_num_rows($stmt) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    mysqli_stmt_close($stmt);
    exit;
}
mysqli_stmt_close($stmt);

// Check if mobile exists
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE mobile = ?");
mysqli_stmt_bind_param($stmt, "s", $mobile);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if(mysqli_stmt_num_rows($stmt) > 0) {
    echo json_encode(['success' => false, 'message' => 'Mobile number already registered']);
    mysqli_stmt_close($stmt);
    exit;
}
mysqli_stmt_close($stmt);

// Create user with 30 email limit
$hashed = password_hash($password, PASSWORD_DEFAULT);
$firstOfMonth = date('Y-m-01');
$monthly_limit = 30;  // Default limit for new users

$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, mobile, company_name, password, plan, monthly_limit, monthly_sent, monthly_reset_date, subscription_status, created_at) VALUES (?, ?, ?, ?, ?, 'free', ?, 0, ?, 'active', NOW())");
mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $mobile, $company, $hashed, $monthly_limit, $firstOfMonth);

if(mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Registration successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
mysqli_stmt_close($stmt);
?>