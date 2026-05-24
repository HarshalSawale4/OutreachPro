<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

session_start();
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false, 'message'=>'Not logged in']);
    exit;
}

include 'db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if(!$data) {
    echo json_encode(['success'=>false, 'message'=>'No data received']);
    exit;
}

$user_id = $_SESSION['user_id'];
$new_email = trim($data['email'] ?? '');
$company_name = mysqli_real_escape_string($conn, $data['company_name'] ?? '');
$offer = mysqli_real_escape_string($conn, $data['offer'] ?? '');
$description = mysqli_real_escape_string($conn, $data['description'] ?? '');
$benefits = mysqli_real_escape_string($conn, $data['benefits'] ?? '');
$portfolio_url = mysqli_real_escape_string($conn, $data['portfolio_url'] ?? '');
$linkedin_url = mysqli_real_escape_string($conn, $data['linkedin_url'] ?? '');

// Validate email format
if(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success'=>false, 'message'=>'Invalid email format']);
    exit;
}

// Check if email is already used by another user
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$new_email' AND id != $user_id");
if(mysqli_num_rows($check) > 0) {
    echo json_encode(['success'=>false, 'message'=>'Email already in use by another account']);
    exit;
}

// Update profile
$query = "UPDATE users SET 
    email = '$new_email',
    company_name = '$company_name',
    offer = '$offer',
    description = '$description',
    benefits = '$benefits',
    portfolio_url = '$portfolio_url',
    linkedin_url = '$linkedin_url'
    WHERE id = $user_id";

if(mysqli_query($conn, $query)) {
    // Update session data
    $_SESSION['user_email'] = $new_email;
    if(!empty($company_name)) $_SESSION['user_name'] = $company_name;
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>mysqli_error($conn)]);
}
?>