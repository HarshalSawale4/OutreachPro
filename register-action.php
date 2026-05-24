<?php
session_start();
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $company = mysqli_real_escape_string($conn, $_POST['company'] ?? '');
    
    // Validation
    if(strlen($password) < 6){
        $_SESSION['reg_error'] = 'Password must be at least 6 characters';
        header('Location: register.php');
        exit;
    }
    
    // Check if email exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $_SESSION['reg_error'] = 'Email already registered. Please login.';
        header('Location: register.php');
        exit;
    }
    
    // ========== GET DEFAULT MONTHLY LIMIT FROM SETTINGS ==========
    $default_limit = 100; // Default fallback
    
    // Check if settings table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'settings'");
    if(mysqli_num_rows($table_check) > 0) {
        $settings_result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'default_limit'");
        if($settings_result && mysqli_num_rows($settings_result) > 0) {
            $default_limit = (int)mysqli_fetch_assoc($settings_result)['setting_value'];
        }
    }
    // =============================================================
    
    // Get free plan limit from settings (for plan assignment)
    $free_limit = $default_limit;
    $settings_result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'free_limit'");
    if($settings_result && mysqli_num_rows($settings_result) > 0) {
        $free_limit = (int)mysqli_fetch_assoc($settings_result)['setting_value'];
    }
    
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $current_date = date('Y-m-d');
    $firstOfMonth = date('Y-m-01');
    
    // Insert user with all required columns
    $query = "INSERT INTO users (name, email, password, company_name, plan, monthly_limit, monthly_sent, monthly_reset_date, subscription_status, created_at) 
              VALUES ('$name', '$email', '$hashed', '$company', 'free', $default_limit, 0, '$firstOfMonth', 'inactive', NOW())";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['reg_success'] = 'Account created! Please login.';
        header('Location: login.php');
    } else {
        $_SESSION['reg_error'] = 'Registration failed: ' . mysqli_error($conn);
        header('Location: register.php');
    }
}
?>