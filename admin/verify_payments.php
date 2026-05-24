<?php
session_start();

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';


// Approve payment
if(isset($_GET['approve']) && isset($_GET['user_id'])) {
    $user_id = (int)$_GET['approve'];
    $plan = mysqli_real_escape_string($conn, $_GET['plan']);
    $limits = ['basic'=>500, 'pro'=>2000, 'business'=>10000];
    $daily_limit = $limits[$plan];
    mysqli_query($conn, "UPDATE users SET plan='$plan', daily_limit=$daily_limit, payment_status='verified', requested_plan=NULL WHERE id=$user_id");
    header('Location: verify_payments.php');
    exit;
}

// Reject payment
if(isset($_GET['reject']) && isset($_GET['user_id'])) {
    $user_id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE users SET requested_plan=NULL, payment_status='none', payment_transaction_id=NULL WHERE id=$user_id");
    header('Location: verify_payments.php');
    exit;
}

$pending = mysqli_query($conn, "SELECT * FROM users WHERE payment_status = 'pending' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Admin – Verify UPI Payments</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-white p-4">
<div class="container">
    <h1>Pending UPI Payments</h1>
    <table class="table table-dark">
        <thead><tr><th>ID</th><th>Email</th><th>Requested Plan</th><th>Transaction ID</th><th>Reference</th><th>Action</th></tr></thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($pending)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['requested_plan'] ?></td>
            <td><?= htmlspecialchars($row['payment_transaction_id']) ?></td>
            <td><?= htmlspecialchars($row['payment_reference']) ?></td>
            <td>
                <a href="?approve=<?= $row['id'] ?>&plan=<?= $row['requested_plan'] ?>" class="btn btn-success btn-sm">Approve</a>
                <a href="?reject=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>