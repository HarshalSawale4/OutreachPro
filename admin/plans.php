<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';

$limit_per_plan = [
    'free'     => 100,
    'basic'    => 500,
    'pro'      => 2000,
    'business' => 10000
];

if(isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    $new_limit = null;
    $new_plan = null;
    $new_sent = null;
    
    // Set plan or custom limit
    if(isset($_POST['new_plan']) && $_POST['new_plan'] != 'custom') {
        $new_plan = $_POST['new_plan'];
        $new_limit = $limit_per_plan[$new_plan];
    }
    elseif(isset($_POST['custom_limit']) && is_numeric($_POST['custom_limit'])) {
        $new_limit = (int)$_POST['custom_limit'];
        $new_plan = 'custom';
    }
    
    // Update daily_sent if provided
    if(isset($_POST['daily_sent']) && is_numeric($_POST['daily_sent'])) {
        $new_sent = (int)$_POST['daily_sent'];
    }
    
    // Build query
    $updates = [];
    if($new_limit !== null) $updates[] = "daily_limit = $new_limit";
    if($new_plan !== null) $updates[] = "plan = '$new_plan'";
    if($new_sent !== null) $updates[] = "daily_sent = $new_sent";
    
    if(!empty($updates)) {
        $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = $user_id";
        mysqli_query($conn, $query);
        $success = "User updated!";
    }
    
    // Also handle manual reset if requested (separate button)
    if(isset($_POST['reset_counter'])) {
        mysqli_query($conn, "UPDATE users SET daily_sent = 0 WHERE id = $user_id");
        $success = "Daily sent counter reset to 0";
    }
}

if(isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM mail_logs WHERE user_id=$user_id");
    mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
    header('Location: plans.php');
    exit;
}

$users = mysqli_query($conn, "SELECT id, email, name, company_name, plan, daily_limit, daily_sent, last_sent_date FROM users ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head><title>Admin – User & Limit Manager</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></head>
<body class="bg-dark text-white p-4">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-users-cog"></i> User & Limit Manager</h1>
        <a href="logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr><th>ID</th><th>Email</th><th>Name</th><th>Plan</th><th>Daily Limit</th><th>Sent Today</th><th>Last Sent Date</th><th colspan="3">Actions</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($users)): ?>
                <form method="POST">
                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['company_name'] ?: $row['name']) ?></td>
                        <td>
                            <select name="new_plan" class="form-select form-select-sm bg-dark text-white">
                                <option value="free" <?= $row['plan']=='free'?'selected':'' ?>>Free</option>
                                <option value="basic" <?= $row['plan']=='basic'?'selected':'' ?>>Basic</option>
                                <option value="pro" <?= $row['plan']=='pro'?'selected':'' ?>>Pro</option>
                                <option value="business" <?= $row['plan']=='business'?'selected':'' ?>>Business</option>
                                <option value="custom" <?= !in_array($row['plan'], ['free','basic','pro','business']) ? 'selected' : '' ?>>Custom</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="custom_limit" value="<?= $row['daily_limit'] ?>" class="form-control form-control-sm bg-dark text-white" style="width:100px;">
                        </td>
                        <td>
                            <input type="number" name="daily_sent" value="<?= $row['daily_sent'] ?>" class="form-control form-control-sm bg-dark text-white" style="width:100px;">
                        </td>
                        <td><?= $row['last_sent_date'] ?? 'never' ?></td>
                        <td>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i> Save All</button>
                        </td>
                        <td>
                            <button type="submit" name="reset_counter" value="1" class="btn btn-sm btn-warning"><i class="fas fa-sync-alt"></i> Reset Sent</button>
                        </td>
                        <td>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete user and all logs?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                </form>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="alert alert-info mt-3"><i class="fas fa-info-circle"></i> <strong>How to set usage to 90:</strong> In the "Sent Today" column, enter <code>90</code> and click "Save All". This will set <code>daily_sent = 90</code>. The user will see they have used 90 emails today. The limit can be set to 90 in the "Daily Limit" column.</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>