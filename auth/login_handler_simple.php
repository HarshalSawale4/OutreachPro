<?php
session_start();
header('Content-Type: application/json');

include __DIR__ . '/../db.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// For debugging - log request
file_put_contents(__DIR__ . '/login_debug.log', date('Y-m-d H:i:s') . " - Login attempt: $email\n", FILE_APPEND);

if(empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$user) {
    file_put_contents(__DIR__ . '/login_debug.log', date('Y-m-d H:i:s') . " - User not found: $email\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
    exit;
}

if(password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    file_put_contents(__DIR__ . '/login_debug.log', date('Y-m-d H:i:s') . " - Login successful: $email\n", FILE_APPEND);
    echo json_encode(['success' => true, 'message' => 'Login successful']);
} else {
    file_put_contents(__DIR__ . '/login_debug.log', date('Y-m-d H:i:s') . " - Password mismatch: $email\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
}
?>