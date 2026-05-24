<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';

if(isset($_POST['send_response'])) {
    $request_id = (int)$_POST['request_id'];
    $user_email = $_POST['user_email'];
    $response = mysqli_real_escape_string($conn, $_POST['response_message']);
    $new_status = $_POST['new_status'];
    
    // Update support request status
    mysqli_query($conn, "UPDATE support_requests SET status='$new_status', admin_response='$response', updated_at=NOW() WHERE id=$request_id");
    
    // Send email to user
    $subject = "Support Request #$request_id - Update from AI Cold Mailer";
    $message = "Dear Customer,\n\n";
    $message .= "Thank you for contacting us. Here's our response to your support request:\n\n";
    $message .= "---\n";
    $message .= $response . "\n";
    $message .= "---\n\n";
    $message .= "Status: " . ucfirst($new_status) . "\n\n";
    $message .= "If you have any further questions, please reply to this email.\n\n";
    $message .= "Best regards,\nAI Cold Mailer Support Team";
    
    $headers = "From: support@aicoldmailer.com\r\n";
    $headers .= "Reply-To: support@aicoldmailer.com\r\n";
    
    @mail($user_email, $subject, $message, $headers);
    
    $_SESSION['admin_message'] = "Response sent to user!";
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php#support');
    exit;
}
?>