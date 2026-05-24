<?php
session_start();
if(!isset($_SESSION['user_id'])){ echo "<div class='failed'>❌ Please login first.</div>"; exit; }

set_time_limit(0);
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
header('Content-Type: text/html; charset=utf-8');

$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['emails'])) {
    die("<div class='failed'>❌ No email data received.</div>");
}

$user_id = $_SESSION['user_id'];
$userRes = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($userRes);
if(!$user) { die("<div class='failed'>User not found</div>"); }

// ========== CHECK A/B TESTING ==========
$is_ab_test = isset($data['is_ab_test']) && $data['is_ab_test'] == true;
$ab_test_percent = (int)($data['test_percent'] ?? 20);
$variant_a_subject = $data['subjectVarA'] ?? '';
$variant_b_subject = $data['subjectVarB'] ?? '';
$variant_a_body = $data['bodyVarA'] ?? '';
$variant_b_body = $data['bodyVarB'] ?? '';

// ========== MONTHLY LIMIT CHECK ==========
$firstOfMonth = date('Y-m-01');
if(empty($user['monthly_reset_date']) || $user['monthly_reset_date'] != $firstOfMonth) {
    mysqli_query($conn, "UPDATE users SET monthly_sent = 0, monthly_reset_date = '$firstOfMonth' WHERE id = $user_id");
    $user['monthly_sent'] = 0;
}
$monthly_limit = (int)($user['monthly_limit'] ?? 100);
$monthly_sent = (int)($user['monthly_sent'] ?? 0);

if($monthly_sent >= $monthly_limit) {
    echo "<div class='failed'>❌ You have reached your monthly limit of " . number_format($monthly_limit) . " emails. <a href='billing.php'>Upgrade your plan</a> to send more.</div>";
    exit;
}

// ========== GET EMAILS ==========
$emails = array_unique(explode("\n", trim($data['emails'])));
$total_emails = count($emails);

// ========== A/B TESTING LOGIC ==========
$test_emails = [];
$remaining_emails = [];

if($is_ab_test && $total_emails >= 50) {
    $test_count = max(20, min(floor($total_emails * $ab_test_percent / 100), floor($total_emails / 2)));
    $test_emails = array_slice($emails, 0, $test_count);
    $remaining_emails = array_slice($emails, $test_count);
    
    echo "<div class='alert alert-info'>🧪 A/B Test Active: Testing on $test_count recipients (" . round($test_count/$total_emails*100) . "%). Winner will send to remaining " . count($remaining_emails) . " recipients.</div>";
} else {
    $remaining_emails = $emails;
    if($is_ab_test && $total_emails < 50) {
        echo "<div class='alert alert-warning'>⚠️ A/B testing requires at least 50 recipients. Sending as normal campaign.</div>";
    }
}

// ========== PROFILE DATA ==========
$profile = [
    'sender_name'   => $user['company_name'] ?? $user['name'],
    'company_name'  => $user['company_name'] ?? $user['name'],
    'offer'         => $user['offer'] ?? 'professional services',
    'description'   => $user['description'] ?? 'We help businesses grow.',
    'benefits_list' => '',
    'portfolio'     => $user['portfolio_url'] ?? '',
    'linkedin'      => $user['linkedin_url'] ?? ''
];
$benefitsArray = array_map('trim', explode(',', $user['benefits'] ?? 'Reliable, Fast'));
foreach($benefitsArray as $b) if($b) $profile['benefits_list'] .= "✓ $b\n";

// ========== FIXED SENDER ==========
$FIXED_SENDER_EMAIL = 'coldmailerplatform@gmail.com';
$BREVO_API_KEY = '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';

$baseUrl = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
$successCount = 0;
$failCount = 0;

// ========== FUNCTION TO SEND EMAIL ==========
function sendSingleEmail($email, $recipientName, $recipientCompany, $subject, $body, $user, $profile, $baseUrl, $conn, $user_id, $variant = null) {
    // Personalize body
    $body = str_replace(['{name}', '{company}'], [$recipientName, $recipientCompany], $body);
    foreach($profile as $key => $val){
        $body = str_replace('{{'.$key.'}}', $val, $body);
    }
    
    // Insert into mail_logs
    $stmt = mysqli_prepare($conn, "INSERT INTO mail_logs (user_id, email, recruiter_name, company_name, subject, message, status, opened, replied, variant) VALUES (?, ?, ?, ?, ?, ?, 'Pending', 0, 0, ?)");
    mysqli_stmt_bind_param($stmt, "issssss", $user_id, $email, $recipientName, $recipientCompany, $subject, $body, $variant);
    mysqli_stmt_execute($stmt);
    $log_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    
    // Tracking pixel & reply link
    $trackingPixel = "<img src='{$baseUrl}/track.php?id={$log_id}' width='1' height='1' style='display:none;'>";
    $replyLink = "{$baseUrl}/track_reply.php?id={$log_id}";
    $replyHtml = "<br><br><p>📧 <a href='{$replyLink}' style='color:#3b82f6;'>Click here to reply</a></p>";
    $htmlBody = nl2br($body) . $trackingPixel . $replyHtml;
    
    // Brevo API call
    global $FIXED_SENDER_EMAIL, $BREVO_API_KEY;
    $postData = [
        'sender' => ['email' => $FIXED_SENDER_EMAIL, 'name' => $profile['sender_name']],
        'to' => [['email' => $email, 'name' => $recipientName]],
        'replyTo' => ['email' => $user['email'], 'name' => $profile['sender_name']],
        'subject' => $subject,
        'htmlContent' => $htmlBody,
        'textContent' => strip_tags($body)
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'api-key: ' . $BREVO_API_KEY,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 201) {
        mysqli_query($conn, "UPDATE mail_logs SET status='Delivered' WHERE id='$log_id'");
        return true;
    } else {
        $error = json_decode($response, true);
        $errorMsg = mysqli_real_escape_string($conn, $error['message'] ?? 'API Error');
        mysqli_query($conn, "UPDATE mail_logs SET status='Failed', error_message='$errorMsg' WHERE id='$log_id'");
        return false;
    }
}

// ========== SEND A/B TEST VARIANTS ==========
if(!empty($test_emails)) {
    $split = ceil(count($test_emails) / 2);
    $variant_a_emails = array_slice($test_emails, 0, $split);
    $variant_b_emails = array_slice($test_emails, $split);
    
    echo "<div class='alert alert-secondary'>📊 A/B Test Split: " . count($variant_a_emails) . " emails with Variant A, " . count($variant_b_emails) . " with Variant B</div>";
    
    // Send Variant A
    foreach($variant_a_emails as $email) {
        $email = trim($email);
        if($email == "") continue;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<div class='failed'>❌ Invalid Email: $email</div>";
            $failCount++;
            continue;
        }
        $domain = explode("@", $email)[1];
        $recipientName = ucfirst(preg_replace('/[0-9]+/', '', explode("@", $email)[0]));
        $recipientCompany = ucfirst(explode(".", $domain)[0]);
        
        $result = sendSingleEmail($email, $recipientName, $recipientCompany, $variant_a_subject, $variant_a_body, $user, $profile, $baseUrl, $conn, $user_id, 'A');
        if($result) {
            $successCount++;
            echo "<div class='success'>✅ [A] Sent: $email</div>";
        } else {
            $failCount++;
            echo "<div class='failed'>❌ [A] Failed: $email</div>";
        }
        sleep(rand(1, 2));
    }
    
    // Send Variant B
    foreach($variant_b_emails as $email) {
        $email = trim($email);
        if($email == "") continue;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<div class='failed'>❌ Invalid Email: $email</div>";
            $failCount++;
            continue;
        }
        $domain = explode("@", $email)[1];
        $recipientName = ucfirst(preg_replace('/[0-9]+/', '', explode("@", $email)[0]));
        $recipientCompany = ucfirst(explode(".", $domain)[0]);
        
        $result = sendSingleEmail($email, $recipientName, $recipientCompany, $variant_b_subject, $variant_b_body, $user, $profile, $baseUrl, $conn, $user_id, 'B');
        if($result) {
            $successCount++;
            echo "<div class='success'>✅ [B] Sent: $email</div>";
        } else {
            $failCount++;
            echo "<div class='failed'>❌ [B] Failed: $email</div>";
        }
        sleep(rand(1, 2));
    }
    
    echo "<div class='alert alert-success mt-3'>📊 A/B Test Complete! Check back in 24 hours to see which variant performed better.</div>";
}

// ========== SEND REMAINING EMAILS ==========
$default_subject = $data['subjectVar1'] ?? 'Collaboration Opportunity';
$default_body = $data['emailTemplate'] ?? '';

foreach($remaining_emails as $email) {
    $email = trim($email);
    if($email == "") continue;
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='failed'>❌ Invalid Email: $email</div>";
        $failCount++;
        continue;
    }
    
    $domain = explode("@", $email)[1];
    if (!checkdnsrr($domain, "MX")) {
        echo "<div class='failed'>❌ Domain not found: $email</div>";
        $failCount++;
        continue;
    }
    
    $recipientName = ucfirst(preg_replace('/[0-9]+/', '', explode("@", $email)[0]));
    $recipientCompany = ucfirst(explode(".", $domain)[0]);
    
    // Personalize body
    $body = $default_body;
    $body = str_replace(['{name}', '{company}'], [$recipientName, $recipientCompany], $body);
    foreach($profile as $key => $val){
        $body = str_replace('{{'.$key.'}}', $val, $body);
    }
    
    $result = sendSingleEmail($email, $recipientName, $recipientCompany, $default_subject, $body, $user, $profile, $baseUrl, $conn, $user_id, null);
    if($result) {
        $successCount++;
        echo "<div class='success'>✅ Sent: $email</div>";
    } else {
        $failCount++;
        echo "<div class='failed'>❌ Failed: $email</div>";
    }
    sleep(rand(1, 2));
}

// ========== UPDATE MONTHLY COUNTER ==========
$new_monthly_sent = $monthly_sent + $successCount;
mysqli_query($conn, "UPDATE users SET monthly_sent = $new_monthly_sent WHERE id = $user_id");

echo "<hr><div class='summary'>📊 Summary: $successCount sent, $failCount failed.</div>";
?>