<?php 
session_start(); 
if(isset($_SESSION['user_id'])) header('Location: ../index.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | OutreachPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0c15; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card { max-width: 500px; width: 100%; background: rgba(18, 25, 45, 0.85); backdrop-filter: blur(10px); border-radius: 28px; border: 1px solid rgba(59, 130, 246, 0.3); padding: 40px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; color: #cbd5e1; font-weight: 500; font-size: 13px; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 14px; }
        .input-wrapper input { width: 100%; padding: 12px 15px 12px 42px; background: #1e293b; border: 1px solid #334155; border-radius: 12px; color: #ffffff; font-size: 14px; outline: none; transition: all 0.3s; }
        .input-wrapper input:focus { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2); }
        .input-wrapper input::placeholder { color: #64748b; }
        .phone-row { display: flex; gap: 10px; }
        .phone-row select { width: 100px; padding: 12px; background: #1e293b; border: 1px solid #334155; border-radius: 12px; color: white; outline: none; }
        .phone-row input { flex: 1; }
        .btn-register { width: 100%; padding: 14px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border: none; border-radius: 40px; color: white; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s; margin-top: 10px; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4); }
        .login-link { text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid #334155; color: #94a3b8; font-size: 14px; }
        .login-link a { color: #3b82f6; text-decoration: none; font-weight: 600; }
        .login-link a:hover { text-decoration: underline; }
        .logo { text-align: center; margin-bottom: 25px; }
        .logo i { font-size: 48px; color: #3b82f6; }
        .logo h2 { color: white; margin-top: 10px; font-weight: 700; }
        .logo p { color: #94a3b8; font-size: 14px; margin-top: 5px; }
        .alert { padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; }
        .alert-success { background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; color: #22c55e; }
        .hidden { display: none; }
        .password-hint { font-size: 11px; color: #64748b; margin-top: 5px; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="logo">
        <i class="fas fa-bullhorn"></i>
        <h2>Create Account</h2>
        <p>Join OutreachPro today</p>
    </div>

    <div id="errorMsg" class="alert alert-error hidden"></div>
    <div id="successMsg" class="alert alert-success hidden"></div>

    <div class="form-group">
        <label>Full Name</label>
        <div class="input-wrapper">
            <i class="fas fa-user"></i>
            <input type="text" id="regName" placeholder="John Doe">
        </div>
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <div class="input-wrapper">
            <i class="fas fa-envelope"></i>
            <input type="email" id="regEmail" placeholder="you@example.com">
        </div>
    </div>

    <div class="form-group">
        <label>Mobile Number</label>
        <div class="phone-row">
            <select id="countryCode">
                <option value="91">+91 (India)</option>
                <option value="1">+1 (USA)</option>
                <option value="44">+44 (UK)</option>
                <option value="61">+61 (Australia)</option>
                <option value="971">+971 (UAE)</option>
            </select>
            <input type="tel" id="regMobile" placeholder="9876543210">
        </div>
    </div>

    <div class="form-group">
        <label>Password</label>
        <div class="input-wrapper">
            <i class="fas fa-lock"></i>
            <input type="password" id="regPassword" placeholder="Minimum 6 characters">
        </div>
        <div class="password-hint">Password must be at least 6 characters</div>
    </div>

    <div class="form-group">
        <label>Company Name (Optional)</label>
        <div class="input-wrapper">
            <i class="fas fa-building"></i>
            <input type="text" id="regCompany" placeholder="Your company name">
        </div>
    </div>

    <button class="btn-register" id="registerBtn">Create Account</button>

    <div class="login-link">
        Already have an account? <a href="login_secure.php">Sign In</a>
    </div>
</div>

<script>
document.getElementById('registerBtn').onclick = async function() {
    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const countryCode = document.getElementById('countryCode').value;
    const mobile = document.getElementById('regMobile').value.trim();
    const password = document.getElementById('regPassword').value;
    const company = document.getElementById('regCompany').value.trim();
    
    const errorDiv = document.getElementById('errorMsg');
    const successDiv = document.getElementById('successMsg');
    
    errorDiv.classList.add('hidden');
    successDiv.classList.add('hidden');
    
    if(!name) { errorDiv.innerHTML = 'Please enter your full name'; errorDiv.classList.remove('hidden'); return; }
    if(!email) { errorDiv.innerHTML = 'Please enter your email address'; errorDiv.classList.remove('hidden'); return; }
    if(!mobile) { errorDiv.innerHTML = 'Please enter your mobile number'; errorDiv.classList.remove('hidden'); return; }
    if(!password) { errorDiv.innerHTML = 'Please enter a password'; errorDiv.classList.remove('hidden'); return; }
    if(password.length < 6) { errorDiv.innerHTML = 'Password must be at least 6 characters'; errorDiv.classList.remove('hidden'); return; }
    
    const fullMobile = countryCode + mobile;
    
    this.disabled = true;
    this.innerHTML = 'Creating account...';
    
    try {
        const response = await fetch('register_handler_simple.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, mobile: fullMobile, password, company })
        });
        const data = await response.json();
        
        if(data.success) {
            successDiv.innerHTML = '✅ Registration successful! Redirecting to login...';
            successDiv.classList.remove('hidden');
            setTimeout(() => { window.location.href = 'login_secure.php'; }, 2000);
        } else {
            errorDiv.innerHTML = data.message || 'Registration failed';
            errorDiv.classList.remove('hidden');
        }
    } catch(err) {
        errorDiv.innerHTML = 'Network error. Please try again.';
        errorDiv.classList.remove('hidden');
    }
    this.disabled = false;
    this.innerHTML = 'Create Account';
};
</script>
</body>
</html>