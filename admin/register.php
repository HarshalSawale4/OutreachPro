<?php
session_start();
require_once __DIR__ . '/../db.php';

// Check if any admin already exists
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM admins");
$row = mysqli_fetch_assoc($result);
if($row['count'] > 0) {
    die("Admin already exists. Use login page.");
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $query = "INSERT INTO admins (username, password) VALUES ('$username', '$password')";
    if(mysqli_query($conn, $query)) {
        header('Location: login.php');
        exit;
    } else {
        $error = "Registration failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Registration</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-white d-flex align-items-center" style="min-height:100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="glass-card p-4">
                <h2 class="text-center">Create Admin Account</h2>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><input type="text" name="username" class="form-control bg-dark text-white" placeholder="Username" required></div>
                    <div class="mb-3"><input type="password" name="password" class="form-control bg-dark text-white" placeholder="Password" required></div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>