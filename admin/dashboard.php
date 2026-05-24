<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';

// ========== GET PLATFORM STATISTICS ==========
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_emails = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(monthly_sent) as total FROM users"))['total'] ?? 0;
$active_subs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE subscription_status='active'"))['count'];
$total_revenue = 0;
if(mysqli_query($conn, "SHOW TABLES LIKE 'payments'")->num_rows > 0) {
    $total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE status='success'"))['total'] ?? 0;
}

// ========== PLAN DISTRIBUTION ==========
$plans = ['free', 'micro', 'basic', 'pro', 'business', 'enterprise'];
$plan_counts = [];
foreach($plans as $plan) {
    $plan_counts[$plan] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE plan='$plan'"))['count'];
}

// ========== HANDLE ADMIN ACTIONS ==========
$message = '';
$message_type = '';

// Upgrade user plan
if(isset($_POST['upgrade_user'])) {
    $user_id = (int)$_POST['user_id'];
    $new_plan = $_POST['new_plan'];
    $limits = ['micro'=>500, 'basic'=>1000, 'pro'=>2500, 'business'=>5000, 'enterprise'=>10000, 'free'=>100];
    $new_limit = $limits[$new_plan] ?? 100;
    if(mysqli_query($conn, "UPDATE users SET plan='$new_plan', monthly_limit=$new_limit WHERE id=$user_id")) {
        $_SESSION['admin_message'] = "User upgraded to $new_plan plan";
        $_SESSION['message_type'] = 'success';
    }
    header('Location: dashboard.php');
    exit;
}

// Reset monthly counter
if(isset($_POST['reset_counter'])) {
    $user_id = (int)$_POST['user_id'];
    if(mysqli_query($conn, "UPDATE users SET monthly_sent=0 WHERE id=$user_id")) {
        $_SESSION['admin_message'] = "Monthly counter reset for user";
        $_SESSION['message_type'] = 'success';
    }
    header('Location: dashboard.php');
    exit;
}

// Set custom limit
if(isset($_POST['set_custom_limit'])) {
    $user_id = (int)$_POST['user_id'];
    $custom_limit = (int)$_POST['custom_limit'];
    if(mysqli_query($conn, "UPDATE users SET monthly_limit=$custom_limit, plan='custom' WHERE id=$user_id")) {
        $_SESSION['admin_message'] = "Custom limit set for user";
        $_SESSION['message_type'] = 'success';
    }
    header('Location: dashboard.php');
    exit;
}

// Delete user
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM mail_logs WHERE user_id=$user_id");
    mysqli_query($conn, "DELETE FROM payments WHERE user_id=$user_id");
    mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
    $_SESSION['admin_message'] = "User deleted successfully";
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php');
    exit;
}

// Get session message
if(isset($_SESSION['admin_message'])) {
    $message = $_SESSION['admin_message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['admin_message']);
    unset($_SESSION['message_type']);
}

// Bulk update all users limit
if(isset($_POST['bulk_update_all'])) {
    $bulk_limit = (int)$_POST['bulk_limit'];
    mysqli_query($conn, "UPDATE users SET monthly_limit = $bulk_limit");
    $_SESSION['admin_message'] = "All users monthly limit updated to $bulk_limit emails";
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php#settings');
    exit;
}

// Bulk reset all monthly counters
if(isset($_POST['bulk_reset_all'])) {
    mysqli_query($conn, "UPDATE users SET monthly_sent = 0");
    $_SESSION['admin_message'] = "All users monthly counters reset to 0";
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php#settings');
    exit;
}

// Update limits for specific plan
if(isset($_POST['update_plan_limits'])) {
    $target_plan = $_POST['target_plan'];
    $plan_limit = (int)$_POST['plan_limit'];
    
    // Plan limit mapping
    $plan_limits = [
        'free' => 100,
        'micro' => 500,
        'basic' => 1000,
        'pro' => 2500,
        'business' => 5000,
        'enterprise' => 10000
    ];
    
    if($plan_limit > 0) {
        mysqli_query($conn, "UPDATE users SET monthly_limit = $plan_limit WHERE plan = '$target_plan'");
        $_SESSION['admin_message'] = "All $target_plan plan users updated to $plan_limit emails/month";
    } else {
        // Reset to default plan limits
        $default_limit = $plan_limits[$target_plan];
        mysqli_query($conn, "UPDATE users SET monthly_limit = $default_limit WHERE plan = '$target_plan'");
        $_SESSION['admin_message'] = "All $target_plan plan users reset to default limit ($default_limit emails/month)";
    }
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php#settings');
    exit;
}

// Get settings from database
$settings = [];
$settings_result = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
if($settings_result) {
    while($row = mysqli_fetch_assoc($settings_result)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Update system settings
if(isset($_POST['update_settings'])) {
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $default_limit = (int)$_POST['default_limit'];
    $free_limit = (int)$_POST['free_limit'];
    
    // Create settings table if not exists
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS settings (id INT AUTO_INCREMENT PRIMARY KEY, setting_key VARCHAR(100) UNIQUE NOT NULL, setting_value TEXT)");
    
    mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('site_name', '$site_name') ON DUPLICATE KEY UPDATE setting_value='$site_name'");
    mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('default_limit', '$default_limit') ON DUPLICATE KEY UPDATE setting_value='$default_limit'");
    mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('free_limit', '$free_limit') ON DUPLICATE KEY UPDATE setting_value='$free_limit'");
    
    // Update existing free plan users
    mysqli_query($conn, "UPDATE users SET monthly_limit = $free_limit WHERE plan = 'free'");
    
    $_SESSION['admin_message'] = "System settings updated! New users will get $default_limit emails/month";
    $_SESSION['message_type'] = 'success';
    header('Location: dashboard.php#settings');
    exit;
}
// Get support request counts
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM support_requests WHERE status='pending'"))['count'] ?? 0;
$processing_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM support_requests WHERE status='processing'"))['count'] ?? 0;
$resolved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM support_requests WHERE status='resolved'"))['count'] ?? 0;

// Get all users
$users = mysqli_query($conn, "SELECT id, name, email, company_name, plan, monthly_limit, monthly_sent, subscription_status, created_at FROM users ORDER BY id DESC");

// Get support requests
$support_requests = mysqli_query($conn, "SELECT * FROM support_requests ORDER BY 
    CASE status 
        WHEN 'pending' THEN 1 
        WHEN 'processing' THEN 2 
        WHEN 'resolved' THEN 3 
        ELSE 4 
    END, created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | AI Cold Mailer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0f172a; }
        
        /* Header */
        .admin-header { background: #1e293b; border-bottom: 1px solid #334155; padding: 15px 0; margin-bottom: 25px; }
        
        /* Stat Cards */
        .stat-card { background: #1e293b; border-radius: 16px; padding: 20px; border: 1px solid #334155; transition: 0.2s; }
        .stat-card:hover { border-color: #3b82f6; transform: translateY(-2px); }
        .stat-label { font-size: 0.85rem; color: #94a3b8; margin-bottom: 8px; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #f1f5f9; }
        .stat-icon { font-size: 2rem; opacity: 0.3; color: #f1f5f9; }
        
        /* Plan Badges */
        .plan-badge { display: inline-block; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        .plan-free { background: #475569; color: #f1f5f9; }
        .plan-micro { background: #0d9488; color: #f1f5f9; }
        .plan-basic { background: #3b82f6; color: #f1f5f9; }
        .plan-pro { background: #8b5cf6; color: #f1f5f9; }
        .plan-business { background: #f59e0b; color: #1e293b; }
        .plan-enterprise { background: #ef4444; color: #f1f5f9; }
        .plan-custom { background: #ec4899; color: #f1f5f9; }
        
        /* Status Badges */
        .status-active { background: #22c55e; color: #f1f5f9; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        .status-inactive { background: #64748b; color: #f1f5f9; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        
        /* Tables */
        .table-container { background: #1e293b; border-radius: 16px; padding: 20px; margin-top: 20px; }
        .table { color: #e2e8f0; }
        .table th { color: #94a3b8; font-weight: 500; border-bottom-color: #334155; }
        .table td { color: #cbd5e1; border-bottom-color: #334155; }
        .table-hover tbody tr:hover { background: #334155; }
        
        /* Buttons */
        .btn-sm { padding: 5px 10px; font-size: 0.7rem; }
        .btn-upgrade { background: #3b82f6; border: none; color: white; }
        .btn-upgrade:hover { background: #2563eb; }
        .btn-reset { background: #f59e0b; border: none; color: #1e293b; }
        .btn-reset:hover { background: #d97706; color: white; }
        .btn-delete { background: #ef4444; border: none; color: white; }
        .btn-delete:hover { background: #dc2626; }
        .btn-custom { background: #8b5cf6; border: none; color: white; }
        .btn-custom:hover { background: #7c3aed; }
        
        /* Form Controls */
        .form-select-sm, .form-control-sm { background: #0f172a; border: 1px solid #334155; color: #f1f5f9; font-size: 0.75rem; }
        .form-select-sm:focus, .form-control-sm:focus { border-color: #3b82f6; box-shadow: none; }
        
        /* Search Box */
        .search-box { background: #0f172a; border: 1px solid #334155; color: #f1f5f9; padding: 8px 15px; border-radius: 12px; width: 250px; }
        .search-box::placeholder { color: #64748b; }
        .search-box:focus { border-color: #3b82f6; outline: none; }
        
        /* Tabs */
        .nav-tabs { border-bottom: 1px solid #334155; }
        .nav-tabs .nav-link { color: #94a3b8; border: none; padding: 10px 20px; background: transparent; }
        .nav-tabs .nav-link:hover { color: #cbd5e1; }
        .nav-tabs .nav-link.active { color: #3b82f6; border-bottom: 2px solid #3b82f6; background: transparent; }
        
        /* Settings Card */
        .settings-card { background: #1e293b; border-radius: 16px; padding: 20px; border: 1px solid #334155; }
        
        /* Modal */
        .modal-content { background: #1e293b; border: 1px solid #334155; }
        .modal-header { border-bottom-color: #334155; }
        .modal-footer { border-top-color: #334155; }
        
        /* Progress Bar */
        .progress { background: #334155; }
        .progress-bar { background: #22c55e; }
        
        /* Alert */
        .alert { background: #1e293b; border: 1px solid #334155; color: #e2e8f0; }
        .alert-success { border-color: #22c55e; color: #22c55e; }
        .alert-danger { border-color: #ef4444; color: #ef4444; }
        
        /* Support Card */
        .support-badge-pending { background: #f59e0b; color: #1e293b; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        .support-badge-processing { background: #3b82f6; color: white; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        .support-badge-resolved { background: #22c55e; color: #1e293b; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
        .support-badge-closed { background: #64748b; color: white; padding: 4px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0 text-white"><i class="fas fa-shield-alt text-primary me-2"></i>Admin Dashboard</h3>
                <p class="text-muted mb-0 small">Manage users, plans, and platform settings</p>
            </div>
            <div>
                <span class="badge bg-primary me-2"><i class="fas fa-user-shield"></i> <?= $_SESSION['admin_username'] ?? 'Admin' ?></span>
                <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <!-- Alert Message -->
    <?php if($message): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show mb-3"><?= $message ?><button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Statistics Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="stat-label"><i class="fas fa-users me-1"></i> Total Users</div><div class="stat-value"><?= $total_users ?></div></div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="stat-label"><i class="fas fa-envelope me-1"></i> Total Emails Sent</div><div class="stat-value"><?= number_format($total_emails) ?></div></div>
                <i class="fas fa-envelope stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="stat-label"><i class="fas fa-credit-card me-1"></i> Active Subscriptions</div><div class="stat-value"><?= $active_subs ?></div></div>
                <i class="fas fa-credit-card stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="stat-label"><i class="fas fa-rupee-sign me-1"></i> Total Revenue</div><div class="stat-value">₹<?= number_format($total_revenue) ?></div></div>
                <i class="fas fa-rupee-sign stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Plan Distribution -->
    <div class="stat-card mb-4">
        <div class="stat-label mb-3"><i class="fas fa-chart-pie me-1"></i> Plan Distribution</div>
        <div class="d-flex flex-wrap gap-3">
            <?php foreach($plans as $plan): ?>
                <div><span class="plan-badge plan-<?= $plan ?>"><?= ucfirst($plan) ?></span> <strong class="ms-2 text-white"><?= $plan_counts[$plan] ?></strong> users</div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#users"><i class="fas fa-users me-2"></i>User Management</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#support"><i class="fas fa-headset me-2"></i>Support Requests <span class="badge bg-warning ms-1"><?= $pending_count ?></span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#settings"><i class="fas fa-cog me-2"></i>System Settings</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#logs"><i class="fas fa-history me-2"></i>Activity Logs</a></li>
    </ul>

    <div class="tab-content">
        <!-- USERS TAB -->
         <!-- SETTINGS TAB -->
<div class="tab-pane fade" id="settings">
    <div class="row">
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="text-white mb-3"><i class="fas fa-sliders-h me-2"></i>General Settings</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted">Site Name</label>
                        <input type="text" name="site_name" class="form-control bg-dark text-white" value="AI Cold Mailer">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Default Monthly Limit (New Users)</label>
                        <input type="number" name="default_limit" class="form-control bg-dark text-white" value="<?= $settings['default_limit'] ?? 100 ?>" required>
                        <small class="text-muted">This limit applies to all new registrations</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Free Plan Monthly Limit</label>
                        <input type="number" name="free_limit" class="form-control bg-dark text-white" value="<?= $settings['free_limit'] ?? 100 ?>" required>
                        <small class="text-muted">Default limit for users on Free plan</small>
                    </div>
                    <button type="submit" name="update_settings" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
                </form>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="text-white mb-3"><i class="fas fa-chart-line me-2"></i>Platform Health</h5>
                <div class="mb-3">
                    <label class="form-label text-muted">Brevo Plan Usage</label>
                    <div class="progress"><div class="progress-bar" style="width: <?= min(100, ($total_emails / 5000) * 100) ?>%; background: #3b82f6;"></div></div>
                    <small class="text-muted"><?= number_format($total_emails) ?> / 5,000 emails used this month</small>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Database Size</label>
                    <div class="progress"><div class="progress-bar" style="width: 15%; background: #22c55e;"></div></div>
                    <small class="text-muted">~5 MB used</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bulk Update Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="settings-card">
                <h5 class="text-white mb-3"><i class="fas fa-users-cog me-2"></i>Bulk User Updates</h5>
                <div class="row">
                    <div class="col-md-4">
                        <form method="POST">
                            <label class="form-label text-muted">Set Limit for All Users</label>
                            <div class="d-flex gap-2">
                                <input type="number" name="bulk_limit" class="form-control bg-dark text-white" placeholder="Monthly limit" required>
                                <button type="submit" name="bulk_update_all" class="btn btn-warning">Apply to All</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="POST">
                            <label class="form-label text-muted">Reset All Monthly Counters</label>
                            <div class="d-flex gap-2">
                                <button type="submit" name="bulk_reset_all" class="btn btn-info" onclick="return confirm('Reset monthly sent counters for ALL users?')">Reset All Counters</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="POST">
                            <label class="form-label text-muted">Set Limit for Specific Plan</label>
                            <div class="d-flex gap-2">
                                <select name="target_plan" class="form-select bg-dark text-white">
                                    <option value="free">Free Plan</option>
                                    <option value="micro">Micro Plan</option>
                                    <option value="basic">Basic Plan</option>
                                    <option value="pro">Pro Plan</option>
                                    <option value="business">Business Plan</option>
                                    <option value="enterprise">Enterprise Plan</option>
                                </select>
                                <input type="number" name="plan_limit" class="form-control bg-dark text-white" placeholder="Limit" style="width: 100px;">
                                <button type="submit" name="update_plan_limits" class="btn btn-success">Update Plan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <div class="tab-pane fade show active" id="users">
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-white"><i class="fas fa-users me-2"></i>All Users</h5>
                    <input type="text" id="searchUser" class="search-box" placeholder="Search by name or email...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>User</th><th>Plan</th><th>Monthly Usage</th><th>Status</th><th>Joined</th><th style="min-width: 350px;">Actions</th></tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php if(mysqli_num_rows($users) > 0): ?>
                                <?php while($user = mysqli_fetch_assoc($users)): 
                                    $usage_percent = ($user['monthly_limit'] > 0) ? ($user['monthly_sent'] / $user['monthly_limit']) * 100 : 0;
                                ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><strong class="text-white"><?= htmlspecialchars($user['name'] ?? $user['company_name'] ?? 'N/A') ?></strong><br><small class="text-muted"><?= htmlspecialchars($user['email']) ?></small></td>
                                        <td><span class="plan-badge plan-<?= $user['plan'] ?>"><?= ucfirst($user['plan']) ?></span></td>
                                        <td style="min-width: 150px;">
                                            <div class="d-flex justify-content-between small mb-1"><span class="text-white"><?= number_format($user['monthly_sent']) ?></span><span class="text-muted">/ <?= number_format($user['monthly_limit']) ?></span></div>
                                            <div class="progress" style="height: 4px;"><div class="progress-bar" style="width: <?= min(100, $usage_percent) ?>%; background: <?= $usage_percent >= 90 ? '#ef4444' : ($usage_percent >= 70 ? '#f59e0b' : '#22c55e') ?>;"></div></div>
                                        </td>
                                        <td><?= $user['subscription_status'] == 'active' ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>' ?></td>
                                        <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <select name="new_plan" class="form-select form-select-sm d-inline-block w-auto" style="width: auto;">
                                                    <option value="free" <?= $user['plan']=='free'?'selected':'' ?>>Free</option>
                                                    <option value="micro" <?= $user['plan']=='micro'?'selected':'' ?>>Micro</option>
                                                    <option value="basic" <?= $user['plan']=='basic'?'selected':'' ?>>Basic</option>
                                                    <option value="pro" <?= $user['plan']=='pro'?'selected':'' ?>>Pro</option>
                                                    <option value="business" <?= $user['plan']=='business'?'selected':'' ?>>Business</option>
                                                    <option value="enterprise" <?= $user['plan']=='enterprise'?'selected':'' ?>>Enterprise</option>
                                                </select>
                                                <button type="submit" name="upgrade_user" class="btn btn-upgrade btn-sm">Upgrade</button>
                                            </form>
                                            <form method="POST" class="d-inline mt-1">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <input type="number" name="custom_limit" placeholder="Custom" class="form-control form-control-sm d-inline-block" style="width: 70px;">
                                                <button type="submit" name="set_custom_limit" class="btn btn-custom btn-sm">Set</button>
                                            </form>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <button type="submit" name="reset_counter" class="btn btn-reset btn-sm">Reset</button>
                                            </form>
                                            <a href="?delete=<?= $user['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete user?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">No users found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- SUPPORT REQUESTS TAB -->
        <div class="tab-pane fade" id="support">
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-white"><i class="fas fa-headset me-2"></i>Customer Support Requests</h5>
                    <div>
                        <span class="support-badge-pending me-2">Pending: <?= $pending_count ?></span>
                        <span class="support-badge-processing me-2">Processing: <?= $processing_count ?></span>
                        <span class="support-badge-resolved">Resolved: <?= $resolved_count ?></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>User</th><th>Issue Type</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($support_requests) > 0): ?>
                                <?php while($request = mysqli_fetch_assoc($support_requests)): ?>
                                    <tr>
                                        <td><?= $request['id'] ?></td>
                                        <td><strong class="text-white"><?= htmlspecialchars($request['name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($request['email']) ?></small><br><small class="text-muted">User ID: <?= $request['user_id'] ?? 'N/A' ?></small></td>
                                        <td><span class="badge bg-secondary text-white"><?= ucfirst(str_replace('_', ' ', $request['issue_type'])) ?></span></td>
                                        <td style="max-width: 250px;"><span class="text-white"><?= htmlspecialchars(substr($request['message'], 0, 80)) ?>...</span></td>
                                        <td>
                                            <?php if($request['status'] == 'pending'): ?>
                                                <span class="support-badge-pending">Pending</span>
                                            <?php elseif($request['status'] == 'processing'): ?>
                                                <span class="support-badge-processing">Processing</span>
                                            <?php elseif($request['status'] == 'resolved'): ?>
                                                <span class="support-badge-resolved">Resolved</span>
                                            <?php else: ?>
                                                <span class="support-badge-closed">Closed</span>
                                            <?php endif; ?>
                                         </td>
                                        <td><?= date('M d, Y H:i', strtotime($request['created_at'])) ?></td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal<?= $request['id'] ?>"><i class="fas fa-eye"></i> View</button>
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#respondModal<?= $request['id'] ?>"><i class="fas fa-reply"></i> Respond</button>
                                            <select class="form-select form-select-sm d-inline-block w-auto" onchange="updateStatus(<?= $request['id'] ?>, this.value)" style="width: auto;">
                                                <option value="pending" <?= $request['status']=='pending'?'selected':'' ?>>Pending</option>
                                                <option value="processing" <?= $request['status']=='processing'?'selected':'' ?>>Processing</option>
                                                <option value="resolved" <?= $request['status']=='resolved'?'selected':'' ?>>Resolved</option>
                                                <option value="closed" <?= $request['status']=='closed'?'selected':'' ?>>Closed</option>
                                            </select>
                                         </td>
                                    </tr>
                                    
                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal<?= $request['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-white">Support Request #<?= $request['id'] ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong class="text-white">From:</strong> <span class="text-muted"><?= htmlspecialchars($request['name']) ?> (<?= htmlspecialchars($request['email']) ?>)</span></p>
                                                    <p><strong class="text-white">Issue:</strong> <span class="text-muted"><?= ucfirst(str_replace('_', ' ', $request['issue_type'])) ?></span></p>
                                                    <p><strong class="text-white">Message:</strong></p>
                                                    <div class="p-3 rounded" style="background: #0f172a;"><span class="text-muted"><?= nl2br(htmlspecialchars($request['message'])) ?></span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Respond Modal -->
                                    <div class="modal fade" id="respondModal<?= $request['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-white">Respond to #<?= $request['id'] ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="respond_support.php">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                                        <input type="hidden" name="user_email" value="<?= $request['email'] ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label text-white">Response Message</label>
                                                            <textarea name="response_message" rows="5" class="form-control bg-dark text-white" required placeholder="Type your response..."></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label text-white">Update Status</label>
                                                            <select name="new_status" class="form-select bg-dark text-white">
                                                                <option value="processing">Mark as Processing</option>
                                                                <option value="resolved">Mark as Resolved</option>
                                                                <option value="closed">Mark as Closed</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="send_response" class="btn btn-primary">Send Response</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">No support requests found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- SETTINGS TAB -->
        <div class="tab-pane fade" id="settings">
            <div class="row">
                <div class="col-md-6">
                    <div class="settings-card">
                        <h5 class="text-white mb-3"><i class="fas fa-sliders-h me-2"></i>General Settings</h5>
                        <form method="POST">
                            <div class="mb-3"><label class="form-label text-muted">Site Name</label><input type="text" name="site_name" class="form-control bg-dark text-white" value="AI Cold Mailer"></div>
                            <div class="mb-3"><label class="form-label text-muted">Default Monthly Limit (New Users)</label><input type="number" name="default_limit" class="form-control bg-dark text-white" value="100"></div>
                            <div class="mb-3"><label class="form-label text-muted">Free Plan Monthly Limit</label><input type="number" name="free_limit" class="form-control bg-dark text-white" value="100"></div>
                            <button type="submit" name="update_settings" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="settings-card">
                        <h5 class="text-white mb-3"><i class="fas fa-chart-line me-2"></i>Platform Health</h5>
                        <div class="mb-3"><label class="form-label text-muted">Brevo Plan Usage</label><div class="progress"><div class="progress-bar" style="width: <?= min(100, ($total_emails / 5000) * 100) ?>%; background: #3b82f6;"></div></div><small class="text-muted"><?= number_format($total_emails) ?> / 5,000 emails used this month</small></div>
                        <div class="mb-3"><label class="form-label text-muted">Database Size</label><div class="progress"><div class="progress-bar" style="width: 15%; background: #22c55e;"></div></div><small class="text-muted">~5 MB used</small></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACTIVITY LOGS TAB -->
        <div class="tab-pane fade" id="logs">
            <div class="table-container">
                <h5 class="text-white mb-3"><i class="fas fa-history me-2"></i>Recent Email Activity</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>ID</th><th>User ID</th><th>Recipient</th><th>Subject</th><th>Status</th><th>Opened</th><th>Replied</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php $logs = mysqli_query($conn, "SELECT * FROM mail_logs ORDER BY id DESC LIMIT 30"); if(mysqli_num_rows($logs) > 0): while($log = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td class="text-white"><?= $log['id'] ?></td>
                                <td class="text-white"><?= $log['user_id'] ?></td>
                                <td class="text-white"><?= htmlspecialchars($log['email']) ?></td>
                                <td class="text-white"><?= htmlspecialchars(substr($log['subject'], 0, 40)) ?>...</td>
                                <td><span class="badge bg-<?= $log['status']=='Delivered'?'success':'danger' ?>"><?= $log['status'] ?></span></td>
                                <td class="text-white"><?= $log['opened'] ? '✅' : '❌' ?></td>
                                <td class="text-white"><?= $log['replied'] ? '✅' : '❌' ?></td>
                                <td class="text-white"><?= $log['created_at'] ?></td>
                            </tr>
                            <?php endwhile; else: ?><tr><td colspan="8" class="text-center text-muted">No activity logs found</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Search functionality
    document.getElementById('searchUser')?.addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#usersTableBody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
    
    // Update support status
    function updateStatus(requestId, newStatus) {
        fetch('update_support_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: requestId, status: newStatus })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert('Failed to update status');
        })
        .catch(err => console.error(err));
    }
</script>
</body>
</html>