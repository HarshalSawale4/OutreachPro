<?php 
session_start(); 
if(isset($_SESSION['user_id'])) header('Location: ../index.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | OutreachPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0c15; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .forgot-card { max-width: 500px; width: 100%; background: rgba(18, 25, 45, 0.85); backdrop-filter: blur(10px); border-radius: 28px; border: 1px solid rgba(59, 130, 246, 0.3); padding: 40px; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo i { font-size: 48px; color: #3b82f6; }
        .logo h2 { color: white; margin-top: 10px; font-weight: 700; }
        .instruction-box { background: rgba(59, 130, 246, 0.1); border-radius: 16px; padding: 25px; margin: 20px 0; text-align: center; }
        .instruction-box p { color: #cbd5e1; margin-bottom: 15px; }
        .contact-item { margin: 20px 0; }
        .contact-item i { font-size: 24px; margin-right: 12px; }
        .contact-item a { color: #3b82f6; text-decoration: none; font-size: 18px; font-weight: 500; }
        .contact-item a:hover { text-decoration: underline; }
        .btn-back { display: inline-block; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border: none; border-radius: 40px; padding: 12px 30px; color: white; font-weight: 600; text-decoration: none; margin-top: 20px; transition: all 0.3s; }
        .btn-back:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4); }
        .info-list { text-align: left; background: #1e293b; border-radius: 12px; padding: 15px 20px; margin: 15px 0; }
        .info-list p { color: #cbd5e1; margin: 8px 0; }
        .info-list strong { color: white; }
        .text-center { text-align: center; }
        .text-muted { color: #94a3b8; }
    </style>
</head>
<body>
<div class="forgot-card">
    <div class="logo">
        <i class="fas fa-key"></i>
        <h2>Forgot Password?</h2>
        <p class="text-muted">We're here to help you recover your account</p>
    </div>

    <div class="instruction-box">
        <p>🔐 To reset your password, please contact us with your details:</p>
    </div>

    <div class="info-list">
        <p><strong>📝 Please send us:</strong></p>
        <p>• Your Full Name</p>
        <p>• Your Registered Email ID</p>
        <p>• Your Registered Mobile Number</p>
        <p>• Your New Desired Password</p>
    </div>

    <div class="instruction-box">
        <div class="contact-item">
            <i class="fas fa-envelope text-primary"></i>
            <a href="mailto:support@outreachpro.com">support@outreachpro.com</a>
        </div>
        <div class="contact-item">
            <i class="fab fa-whatsapp text-success"></i>
            <a href="https://wa.me/919876543210" target="_blank">+91 98765 43210</a>
        </div>
        <p class="text-muted" style="margin-top: 15px;">⏱️ We will respond within 2-4 hours</p>
    </div>

    <div class="text-center">
        <a href="login_secure.php" class="btn-back">← Back to Login</a>
    </div>
</div>
</body>
</html>