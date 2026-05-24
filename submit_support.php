<?php
session_start();
header('Content-Type: application/json');

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = json_decode(file_get_contents('php://input'), true);

if(!$data) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$issue = $data['issue'] ?? '';
$message = $data['message'] ?? '';
$user_id = $data['user_id'] ?? 0;

// Validate required fields
if(empty($name) || empty($email) || empty($issue) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
    exit;
}

// Connect to database
include 'db.php';

// Insert support request into database
$stmt = mysqli_prepare($conn, "INSERT INTO support_requests (user_id, name, email, issue_type, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
mysqli_stmt_bind_param($stmt, "issss", $user_id, $name, $email, $issue, $message);

if(mysqli_stmt_execute($stmt)) {
    // Also send email notification to admin (optional)
    $to = "support@aicoldmailer.com";
    $subject = "Payment Support Request - $issue";
    $body = "Support Request Details:\n\n";
    $body .= "User ID: $user_id\n";
    $body .= "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Issue Type: $issue\n";
    $body .= "Message:\n$message\n";
    $body .= "\n---\nSubmitted from AI Cold Mailer Platform";
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    // Try to send email (may fail on localhost)
    @mail($to, $subject, $body, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Support request submitted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
?>