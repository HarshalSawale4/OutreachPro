<?php 
session_start(); 
if(isset($_SESSION['user_id'])) header('Location: ../index.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | OutreachPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background: #0a0c15; font-family: Arial, sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { max-width: 400px; width: 100%; background: #1e293b; border-radius: 20px; padding: 40px; border: 1px solid #3b82f6; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: white; }
        .form-group input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; border-radius: 8px; color: white; font-size: 16px; }
        .btn-login { width: 100%; padding: 12px; background: #3b82f6; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; font-size: 16px; }
        .btn-login:hover { background: #2563eb; }
        .forgot-link { text-align: center; margin-top: 15px; }
        .forgot-link a { color: #3b82f6; text-decoration: none; }
        .register-link { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #334155; color: #94a3b8; }
        .register-link a { color: #3b82f6; text-decoration: none; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo i { font-size: 48px; color: #3b82f6; }
        .logo h2 { color: white; margin-top: 10px; }
        .error-msg { background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; display: none; }
        .success-msg { background: rgba(34,197,94,0.2); border: 1px solid #22c55e; color: #22c55e; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; display: none; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo">
        <i class="fas fa-bullhorn"></i>
        <h2>OutreachPro</h2>
        <p style="color: #94a3b8; font-size: 14px;">Sign in to your account</p>
    </div>

    <div id="errorMsg" class="error-msg"></div>
    <div id="successMsg" class="success-msg"></div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="loginEmail" placeholder="you@example.com">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" id="loginPassword" placeholder="Enter your password">
    </div>

    <button class="btn-login" id="loginBtn">Sign In</button>

    <div class="forgot-link">
        <a href="forgot_password_contact.php">Forgot Password?</a>
    </div>

    <div class="register-link">
        Don't have an account? <a href="register_simple.php">Create Account</a>
    </div>
</div>

<script>
document.getElementById('loginBtn').addEventListener('click', async function() {
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;
    const errorDiv = document.getElementById('errorMsg');
    const successDiv = document.getElementById('successMsg');
    
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    
    if(!email || !password) {
        errorDiv.innerHTML = 'Please enter both email and password';
        errorDiv.style.display = 'block';
        return;
    }
    
    this.disabled = true;
    this.innerHTML = 'Signing in...';
    
    try {
        console.log('Sending request to login_handler_simple.php');
        const response = await fetch('login_handler_simple.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email: email, password: password })
        });
        
        console.log('Response status:', response.status);
        const data = await response.json();
        console.log('Response data:', data);
        
        if(data.success) {
            successDiv.innerHTML = 'Login successful! Redirecting...';
            successDiv.style.display = 'block';
            setTimeout(() => {
                window.location.href = '../index.php';
            }, 1000);
        } else {
            errorDiv.innerHTML = data.message || 'Invalid email or password';
            errorDiv.style.display = 'block';
        }
    } catch(err) {
        console.error('Error:', err);
        errorDiv.innerHTML = 'Network error: ' + err.message;
        errorDiv.style.display = 'block';
    }
    
    this.disabled = false;
    this.innerHTML = 'Sign In';
});
</script>
</body>
</html>