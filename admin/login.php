<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-white d-flex align-items-center" style="min-height:100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card bg-dark border-primary">
                <div class="card-body">
                    <h3 class="text-center">Admin Login</h3>
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger">Invalid credentials</div>
                    <?php endif; ?>
                    <form action="auth.php" method="POST">
                        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>