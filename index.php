<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');

include "db.php";

$user_id = $_SESSION['user_id'];

// Fetch current user's profile
$userRes = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($userRes);
if(!$user) { session_destroy(); header('Location: login.php'); exit; }

// Check if profile is incomplete
$required_fields = ['company_name', 'offer'];
$profile_incomplete = false;
foreach($required_fields as $field) {
    if(empty($user[$field])) {
        $profile_incomplete = true;
        break;
    }
}

// If profile incomplete, set a session flag and show warning
if($profile_incomplete) {
    $_SESSION['profile_warning'] = 'Please complete your business profile before sending campaigns.';
}

// ========== DASHBOARD STATS (per user) ==========
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mail_logs WHERE user_id = $user_id"))['total'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mail_logs WHERE user_id = $user_id AND status='Delivered'"))['total'];
$opened = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mail_logs WHERE user_id = $user_id AND opened=1"))['total'];
$replied = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mail_logs WHERE user_id = $user_id AND replied=1"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mail_logs WHERE user_id = $user_id AND status='Pending'"))['total'];
$failed = $total - $delivered;
$successRate = $total > 0 ? round(($delivered / $total) * 100, 1) : 0;

// ========== ANALYTICS DATA (per user) ==========
$totalSent = $total;
$deliveredCount = $delivered;
$openedCount = $opened;
$replyCount = $replied;
$failedCount = $failed;
$pendingCount = $pending;

$deliveryRate = $totalSent > 0 ? ($deliveredCount / $totalSent) * 100 : 0;
$openRate = $deliveredCount > 0 ? ($openedCount / $deliveredCount) * 100 : 0;
$replyRate = $deliveredCount > 0 ? ($replyCount / $deliveredCount) * 100 : 0;
$bounceRate = $totalSent > 0 ? ($failedCount / $totalSent) * 100 : 0;

// ========== DAILY TRENDS (LAST 30 DAYS, per user) ==========
$dailyData = [];
for($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $daily = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
        COUNT(*) as sent,
        SUM(CASE WHEN status='Delivered' THEN 1 ELSE 0 END) as delivered,
        SUM(CASE WHEN opened=1 THEN 1 ELSE 0 END) as opened,
        SUM(CASE WHEN replied=1 THEN 1 ELSE 0 END) as replied
        FROM mail_logs WHERE user_id = $user_id AND DATE(created_at) = '$date'"));
    $dailyData[] = [
        'date' => $date,
        'sent' => (int)$daily['sent'],
        'delivered' => (int)$daily['delivered'],
        'opened' => (int)$daily['opened'],
        'replied' => (int)$daily['replied']
    ];
}

// ========== RECENT ACTIVITIES (per user) ==========
$recentActs = mysqli_query($conn, "SELECT email, status, opened, replied, created_at FROM mail_logs WHERE user_id = $user_id ORDER BY id DESC LIMIT 10");
$recentActivities = [];
while($act = mysqli_fetch_assoc($recentActs)) {
    $action = '';
    $icon = '';
    if($act['replied']) { $action = 'Replied'; $icon = 'reply-all'; }
    elseif($act['opened']) { $action = 'Opened'; $icon = 'eye'; }
    elseif($act['status'] == 'Delivered') { $action = 'Delivered'; $icon = 'check-circle'; }
    else { $action = $act['status']; $icon = 'exclamation-triangle'; }
    $recentActivities[] = [
        'email' => $act['email'],
        'action' => $action,
        'icon' => $icon,
        'time' => date('M d, H:i', strtotime($act['created_at']))
    ];
}

// ========== MONTHLY USAGE (for sidebar and dashboard) ==========
// Set default values if columns don't exist yet
$user['plan'] = $user['plan'] ?? 'free';
$user['monthly_limit'] = $user['monthly_limit'] ?? 100;
$user['monthly_sent'] = $user['monthly_sent'] ?? 0;
$user['monthly_reset_date'] = $user['monthly_reset_date'] ?? null;

$firstOfMonth = date('Y-m-01');

// Only reset if it's a new month or reset_date is NULL
if(empty($user['monthly_reset_date']) || $user['monthly_reset_date'] != $firstOfMonth) {
    mysqli_query($conn, "UPDATE users SET monthly_sent = 0, monthly_reset_date = '$firstOfMonth' WHERE id = $user_id");
    $user['monthly_sent'] = 0;
    $user['monthly_reset_date'] = $firstOfMonth;
}

// Define monthly variables (these will be used in HTML)
$monthly_limit = (int)($user['monthly_limit'] ?? 100);
$monthly_sent = (int)($user['monthly_sent'] ?? 0);
$usage_percentage = ($monthly_limit > 0) ? ($monthly_sent / $monthly_limit) * 100 : 0;
$bar_color = $usage_percentage >= 90 ? '#ef4444' : ($usage_percentage >= 70 ? '#f97316' : '#22c55e');
$remaining = max(0, $monthly_limit - $monthly_sent);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OutreachPro | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <?php if(isset($_SESSION['profile_warning'])): ?>
<div class="alert alert-warning alert-dismissible fade show m-3" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <?= $_SESSION['profile_warning']; unset($_SESSION['profile_warning']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>


<div class="app-wrapper">
    <!-- SIDEBAR (unchanged) -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
    <div class="logo-container">
        <div class="logo-icon">
            <i class="fas fa-bullhorn"></i>
        </div>
        <div class="logo-text">
            <span class="outreach">Outreach</span><span class="pro">Pro</span>
        </div>
    </div>
</div>


<style>
/* ============================================
   OUTREACHPRO - ZOOM FIXED CSS
   ============================================ */

/* ========== RESET & BASE ========== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    font-size: 100%; /* Base font size - scales with zoom */
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

body {
    font-family: 'Inter', sans-serif;
    background: #0a0c15;
    color: #e2e8f0;
    overflow-x: hidden;
    font-size: 1rem;
    line-height: 1.5;
}

/* ========== APP LAYOUT ========== */
.app-wrapper {
    display: flex;
    min-height: 100vh;
    width: 100%;
}

/* ========== SIDEBAR ========== */
.sidebar {
    width: 280px;
    background: rgba(8, 12, 24, 0.95);
    backdrop-filter: blur(16px);
    border-right: 1px solid rgba(59, 130, 246, 0.15);
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    transition: transform 0.3s ease;
    z-index: 1000;
}

/* Sidebar Header */
.sidebar-header {
    padding: 1.5rem 1.25rem;
    border-bottom: 1px solid rgba(59, 130, 246, 0.15);
    margin-bottom: 1.25rem;
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 0.625rem;
}

.logo-icon {
    width: 2.25rem;
    height: 2.25rem;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 0.625rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-icon i {
    font-size: 1.25rem;
    color: white;
}

.logo-text {
    font-size: 1.3rem;
    font-weight: 800;
    line-height: 1.2;
}

.outreach {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.pro {
    color: white;
}

/* Sidebar Navigation */
.sidebar-nav .nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.25rem;
    color: #94a3b8;
    text-decoration: none;
    border-radius: 0.75rem;
    margin: 0.25rem 1rem;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.sidebar-nav .nav-link i {
    width: 1.25rem;
    font-size: 1rem;
}

.sidebar-nav .nav-link:hover {
    background: rgba(59, 130, 246, 0.1);
    color: white;
}

.sidebar-nav .nav-link.active {
    background: rgba(59, 130, 246, 0.15);
    color: #3b82f6;
}

/* Sidebar Footer */
.sidebar-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 1.25rem;
    border-top: 1px solid rgba(59, 130, 246, 0.1);
    background: rgba(8, 12, 24, 0.95);
}

.credits-badge {
    background: rgba(59, 130, 246, 0.1);
    padding: 0.5rem 0.75rem;
    border-radius: 0.75rem;
    margin-bottom: 0.625rem;
    font-size: 0.8rem;
    text-align: center;
}

.credits-badge i {
    margin-right: 0.375rem;
    color: #3b82f6;
}

/* ========== MAIN CONTENT ========== */
.main-content {
    margin-left: 280px;
    flex: 1;
    padding: 1.25rem 1.875rem;
    width: calc(100% - 280px);
    min-width: 0; /* Prevents overflow */
}

/* Top Navbar */
.top-navbar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0.75rem 0;
    margin-bottom: 1.25rem;
}

.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.notification-icon {
    position: relative;
    font-size: 1.2rem;
    cursor: pointer;
}

.notification-icon .badge {
    position: absolute;
    top: -0.5rem;
    right: -0.75rem;
    background: #ef4444;
    font-size: 0.625rem;
    padding: 0.125rem 0.375rem;
    border-radius: 1.25rem;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    background: rgba(255, 255, 255, 0.05);
    padding: 0.375rem 0.75rem;
    border-radius: 2.5rem;
    cursor: pointer;
}

.user-profile img {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
}

/* ========== SECTION HEADER ========== */
.section-header {
    margin-bottom: 1.5rem;
}

.section-header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: white;
}

.section-header p {
    color: #94a3b8;
    font-size: 0.9rem;
}

/* ========== STATS GRID ========== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: rgba(18, 25, 45, 0.75);
    border-radius: 1.25rem;
    padding: 1.25rem;
    border: 1px solid rgba(59, 130, 246, 0.2);
    transition: 0.3s;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: #3b82f6;
}

.stat-icon i {
    font-size: 1.8rem;
    color: #3b82f6;
    opacity: 0.7;
}

.stat-card h3 {
    font-size: 0.85rem;
    color: #94a3b8;
    margin-bottom: 0.5rem;
}

.stat-value {
    font-size: 1.6rem;
    font-weight: 700;
    color: white;
    line-height: 1.2;
}

/* ========== TEXT COLORS ========== */
.text-success { color: #22c55e !important; }
.text-info { color: #3b82f6 !important; }
.text-warning { color: #f59e0b !important; }
.text-danger { color: #ef4444 !important; }
.text-muted { color: #94a3b8 !important; }

/* ========== GLASS CARD ========== */
.glass-card {
    background: rgba(18, 25, 45, 0.75);
    backdrop-filter: blur(12px);
    border-radius: 1.25rem;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 1.25rem;
}

.glass-card h5 {
    color: #f1f5f9;
    font-size: 1rem;
    margin-bottom: 1rem;
}

.glass-card p {
    color: #94a3b8;
}

/* ========== BUTTONS ========== */
.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 0.625rem 1.5rem;
    border-radius: 2.5rem;
    font-weight: 600;
    color: white;
    transition: all 0.3s;
    font-size: 0.875rem;
    cursor: pointer;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    transform: translateY(-2px);
}

.btn-upgrade {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border: none;
    padding: 0.625rem;
    border-radius: 2.5rem;
    color: white;
    font-weight: 600;
    text-align: center;
    display: block;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.85rem;
}

.btn-upgrade:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    color: white;
}

/* ========== TABLES ========== */
.table {
    color: #e2e8f0;
    width: 100%;
    margin-bottom: 0;
}

.table th {
    padding: 0.75rem;
    border-bottom: 1px solid #334155;
    color: #94a3b8;
    font-weight: 500;
    font-size: 0.85rem;
}

.table td {
    padding: 0.75rem;
    border-bottom: 1px solid #334155;
    font-size: 0.85rem;
}

/* ========== BADGES ========== */
.badge {
    padding: 0.25rem 0.625rem;
    border-radius: 1.25rem;
    font-size: 0.7rem;
    font-weight: 500;
}

.badge-success { background: #22c55e; color: white; }
.badge-danger { background: #ef4444; color: white; }
.badge-warning { background: #f59e0b; color: #1e293b; }
.badge-info { background: #3b82f6; color: white; }
.badge-secondary { background: #64748b; color: white; }

/* ========== FORMS ========== */
.form-control, .form-select {
    background: #1e293b;
    border: 1px solid #334155;
    color: white;
    padding: 0.625rem 0.9375rem;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    width: 100%;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    outline: none;
}

/* ========== MODALS ========== */
.modal-content {
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 1.25rem;
}

/* ========== CHARTS ========== */
canvas {
    max-width: 100%;
    height: auto;
}

/* ========== ANIMATIONS ========== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.page-section {
    display: none;
    animation: fadeIn 0.3s ease;
}

.page-section.active {
    display: block;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 260px;
    }
    
    .sidebar.open {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 1rem;
    }
    
    .mobile-menu-btn {
        display: block;
    }
    
    .top-navbar {
        justify-content: space-between;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    
    .stat-value {
        font-size: 1.3rem;
    }
    
    .stat-icon i {
        font-size: 1.3rem;
    }
    
    .section-header h1 {
        font-size: 1.4rem;
    }
    
    .glass-card {
        padding: 1rem;
    }
    
    .logo-text {
        font-size: 1.1rem;
    }
    
    .logo-icon {
        width: 2rem;
        height: 2rem;
    }
    
    .logo-icon i {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        padding: 1rem;
    }
    
    .stat-value {
        font-size: 1.2rem;
    }
    
    .section-header h1 {
        font-size: 1.2rem;
    }
}

/* ========== SCROLLBAR ========== */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: #1e293b;
}

::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #60a5fa;
}

/* ========== UTILITY CLASSES ========== */
.text-center { text-align: center; }
.text-start { text-align: left; }
.text-end { text-align: right; }

.mt-2 { margin-top: 0.5rem; }
.mt-3 { margin-top: 1rem; }
.mt-4 { margin-top: 1.5rem; }
.mb-2 { margin-bottom: 0.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mb-4 { margin-bottom: 1.5rem; }

.w-100 { width: 100%; }
.h-100 { height: 100%; }
</style>
        <nav class="sidebar-nav">
            <a href="#" class="nav-link active" data-section="dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="#" class="nav-link" data-section="send"><i class="fas fa-paper-plane"></i><span>Send Emails</span></a>
            <a href="templates.php" style="display: flex; align-items: center; gap: 14px; padding: 12px 24px; color: #94a3b8; text-decoration: none; border-radius: 12px; margin: 4px 16px;"><i class="fas fa-file-alt" style="width: 24px;"></i><span>Email Templates</span></a>
            <a href="#" class="nav-link" data-section="analytics"><i class="fas fa-chart-line"></i><span>Analytics</span></a>
            <a href="#" class="nav-link" data-section="campaigns"><i class="fas fa-history"></i><span>Campaigns</span></a>
            <a href="#" class="nav-link" data-section="profile"><i class="fas fa-user-edit"></i><span>My Profile</span></a>
            <a href="admin/" class="nav-link"><i class="fas fa-shield-alt"></i><span>Admin Panel</span></a>
            <a href="billing.php" class="nav-link" onclick="window.location.href='billing.php'; return false;">
    <i class="fas fa-credit-card"></i><span>Billing</span>
</a>
        </nav>
<div class="sidebar-footer">
    <div class="credits-badge">
        <i class="fas fa-chart-simple"></i> 
        <span><?= ucfirst($user['plan'] ?? 'free') ?> Plan</span>
    </div>
    <div class="credits-badge mt-2">
        <i class="fas fa-envelope"></i> 
        <span><?= number_format($monthly_sent) ?> / <?= number_format($monthly_limit) ?> this month</span>
    </div>
    <div class="progress mt-2" style="height: 4px; background: #1e293b;">
        <div class="progress-bar" role="progressbar" style="width: <?= min(100, $usage_percentage) ?>%; background: <?= $bar_color ?>;"></div>
    </div>
    <a href="auth/logout.php" class="btn-upgrade mt-3" style="text-decoration:none; display:block; text-align:center;">Logout</a>
</div>
    </aside>

    <main class="main-content">
        <nav class="top-navbar">
            <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
            <div class="navbar-right">
                <div class="notification-icon"><i class="fas fa-bell"></i><span class="badge">3</span></div>
                user-profile
            </div>
        </nav>

        <div class="content-area">
            <!-- DASHBOARD SECTION -->

            <div id="dashboard-section" class="page-section active">
                             <!-- Usage Card -->
<!-- Usage Card - Monthly Email Usage -->
<div class="glass-card mb-4 p-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h5><i class="fas fa-chart-line"></i> Your Monthly Usage</h5>
            <p class="mb-0">Plan: <strong><?= ucfirst($user['plan'] ?? 'free') ?></strong> &nbsp;|&nbsp;
               Limit: <strong><?= number_format($user['monthly_limit'] ?? 100) ?></strong> emails/month</p>
        </div>
        <div class="text-end">
            <h3 class="mb-0"><?= number_format($user['monthly_sent'] ?? 0) ?> / <?= number_format($user['monthly_limit'] ?? 100) ?></h3>
            <small class="text-muted">emails used this month</small>
        </div>
    </div>
    <div class="progress mt-2" style="height: 8px;">
        <?php 
        $percentage = (($user['monthly_sent'] ?? 0) / ($user['monthly_limit'] ?? 1)) * 100;
        $barColor = $percentage >= 90 ? '#ef4444' : ($percentage >= 70 ? '#f97316' : '#22c55e');
        ?>
        <div class="progress-bar" role="progressbar" style="width: <?= min(100, $percentage) ?>%; background: <?= $barColor ?>;"></div>
    </div>
    <div class="mt-2 d-flex justify-content-between">
        <small class="text-muted">Resets on 1st of each month</small>
        <small>
            <a href="billing.php" class="text-primary">Upgrade Plan <i class="fas fa-arrow-right"></i></a>
        </small>
    </div>
</div>
                <div class="section-header"><h1>Dashboard</h1><p>Your campaign performance</p></div>
                <div class="stats-grid">
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-envelope"></i></div><div><h3>Total</h3><div class="stat-value"><?= $total ?></div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div><h3>Delivered</h3><div class="stat-value text-success"><?= $delivered ?></div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-eye"></i></div><div><h3>Opened</h3><div class="stat-value text-info"><?= $opened ?></div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-reply-all"></i></div><div><h3>Replies</h3><div class="stat-value text-warning"><?= $replied ?></div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-hourglass-half"></i></div><div><h3>Pending</h3><div class="stat-value"><?= $pending ?></div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i class="fas fa-chart-simple"></i></div><div><h3>Success Rate</h3><div class="stat-value"><?= $successRate ?>%</div></div></div>
                </div>
                <div class="row mt-4"><div class="col-lg-8"><div class="glass-card p-3"><canvas id="openRateChart" height="100"></canvas></div></div><div class="col-lg-4"><div class="glass-card p-3"><canvas id="deliveryPieChart" height="180"></canvas></div></div></div>
                <div class="glass-card mt-4 p-3"><h5>Recent Activity</h5><div class="table-responsive"><table class="table table-dark"><?php $recent=mysqli_query($conn,"SELECT * FROM mail_logs WHERE user_id = $user_id ORDER BY id DESC LIMIT 6"); while($row=mysqli_fetch_assoc($recent)) echo "<tr><td>{$row['email']}</td><td>{$row['recruiter_name']}</td><td><span class='badge bg-".($row['status']=='Delivered'?'success':'danger')."'>{$row['status']}</span></td><td>".($row['opened']?'👁️':'—')."</td><td>".($row['replied']?'💬':'—')."</td></tr>"; ?></table></div></div>
            </div>

            <!-- SEND EMAILS SECTION (fully functional) -->
            <div id="send-section" class="page-section">
                <div class="section-header"><h1>Send Campaign</h1><p>Customize your email – use {name} and {company}</p></div>
                <div class="glass-card p-4">
                    <div class="mb-3">
                        <label>Recipient Emails (one per line)</label>
                        <textarea id="emailsTextarea" class="form-control bg-dark text-white" rows="5" placeholder="john@company.com&#10;jane@startup.io"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Subject Variants (one will be randomly chosen)</label>
                        <div class="row">
                            <div class="col-md-6"><input type="text" id="subjectVar1" class="form-control bg-dark text-white mb-2" value="Collaboration Opportunity – {{offer}}"></div>
                            <div class="col-md-6"><input type="text" id="subjectVar2" class="form-control bg-dark text-white mb-2" value="How we can help {{company}} grow"></div>
                            <div class="col-md-6"><input type="text" id="subjectVar3" class="form-control bg-dark text-white" value="Partnership inquiry: {{offer}}"></div>
                            <div class="col-md-6"><input type="text" id="subjectVar4" class="form-control bg-dark text-white" value="Boost your results with {{offer}}"></div>
                        </div>
                    </div>
                    <!-- A/B Testing Section -->
<div class="card mt-4 p-3" style="background: rgba(18,25,45,0.5); border: 1px solid rgba(59,130,246,0.2); border-radius: 12px;">
    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" id="abTestToggle" style="cursor: pointer;">
        <label class="form-check-label text-white" for="abTestToggle" style="cursor: pointer;">
            <i class="fas fa-flask me-2"></i>Enable A/B Testing
        </label>
        <small class="text-muted d-block mt-1">Test two versions to see what works best</small>
    </div>
    
    <div id="abTestSection" style="display: none;">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-2">
                    <label class="form-label text-primary">🔵 Variant A</label>
                    <input type="text" id="subjectVarA" class="form-control bg-dark text-white mb-2" placeholder="Subject Line A">
                    <textarea id="bodyVarA" rows="6" class="form-control bg-dark text-white" placeholder="Email Body A"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-2">
                    <label class="form-label text-success">🟢 Variant B</label>
                    <input type="text" id="subjectVarB" class="form-control bg-dark text-white mb-2" placeholder="Subject Line B">
                    <textarea id="bodyVarB" rows="6" class="form-control bg-dark text-white" placeholder="Email Body B"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Test on <span id="testPercentDisplay">20</span>% of recipients</label>
                <input type="range" id="testPercent" class="form-range" min="10" max="50" value="20" step="5">
                <small class="text-muted">Remaining get winning version</small>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info mt-2">
                    <i class="fas fa-info-circle"></i> 
                    <strong>How it works:</strong> Tests variants on selected percentage. After 24 hours, the better performing version sends to remaining recipients.
                </div>
            </div>
        </div>
    </div>
</div>
                    <div class="mb-3">
                        <label>Email Body Template</label>
                        <textarea id="emailTemplate" rows="10" class="form-control bg-dark text-white" style="font-family: monospace;">Hi {name},

I hope you're doing well.

I'm {{sender_name}} from {{company_name}}. We specialize in {{offer}}.

{{description}}

Here's what we can offer:
{{benefits_list}}

Portfolio: {{portfolio}}
LinkedIn: {{linkedin}}

I'd love to schedule a quick call to discuss how we can bring value to {company}.

Looking forward to your reply.

Best regards,
{{sender_name}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Attachment (PDF – optional)</label>
                        <input type="file" id="resumeFile" class="form-control bg-dark text-white" accept=".pdf">
                    </div>
                    <button id="sendCampaignBtn" class="btn btn-primary btn-glow px-5"><i class="fas fa-paper-plane me-2"></i>Send Campaign</button>
                    <div id="sendingLogs" class="mt-4 p-3 rounded-3 bg-black-50" style="max-height: 300px; overflow-y: auto; display: none;"></div>
                </div>
            </div>

            <!-- ANALYTICS SECTION (charts) -->
            <div id="analytics-section" class="page-section">
    <div class="section-header">
        <h1>Analytics</h1>
        <p>Deep insights into your email campaigns</p>
    </div>

    <!-- Key Metrics Cards -->
    <div class="stats-grid mb-4">
        <div class="stat-card"><div class="stat-icon"><i class="fas fa-envelope"></i></div><div><h3>Total Sent</h3><div class="stat-value" id="statTotalSent"><?= $totalSent ?? 0 ?></div></div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fas fa-check-circle text-success"></i></div><div><h3>Delivered</h3><div class="stat-value text-success" id="statDeliveredCount"><?= $deliveredCount ?? 0 ?></div></div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fas fa-eye text-info"></i></div><div><h3>Opened</h3><div class="stat-value text-info" id="statOpenedCount"><?= $openedCount ?? 0 ?></div></div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fas fa-reply-all text-warning"></i></div><div><h3>Replies</h3><div class="stat-value text-warning" id="statReplyCount"><?= $replyCount ?? 0 ?></div></div></div>
    </div>

    <!-- Rate Cards -->
    <div class="stats-grid mb-4">
        <div class="stat-card"><div><h3>Delivery Rate</h3><div class="stat-value text-success"><?= round($deliveryRate ?? 0, 1) ?>%</div></div><div class="stat-icon"><i class="fas fa-chart-line"></i></div></div>
        <div class="stat-card"><div><h3>Open Rate</h3><div class="stat-value text-info"><?= round($openRate ?? 0, 1) ?>%</div></div><div class="stat-icon"><i class="fas fa-eye"></i></div></div>
        <div class="stat-card"><div><h3>Reply Rate</h3><div class="stat-value text-warning"><?= round($replyRate ?? 0, 1) ?>%</div></div><div class="stat-icon"><i class="fas fa-reply"></i></div></div>
        <div class="stat-card"><div><h3>Bounce Rate</h3><div class="stat-value text-danger"><?= round($bounceRate ?? 0, 1) ?>%</div></div><div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div></div>
    </div>

    <!-- Charts -->


    <div class="row">

        <div class="col-lg-6 mb-4">
            <div class="glass-card p-3">
                <h5><i class="fas fa-clock me-2"></i> Recent Activity Timeline</h5>
                <div id="activityTimeline" class="list-group list-group-flush bg-transparent" style="max-height: 250px; overflow-y: auto;">
                    <?php foreach($recentActivities ?? [] as $activity): ?>
                    <div class="list-group-item bg-transparent text-light border-secondary">
                        <i class="fas fa-<?= $activity['icon'] ?> me-2"></i>
                        <strong><?= htmlspecialchars($activity['email']) ?></strong> – <?= htmlspecialchars($activity['action']) ?>
                        <small class="text-muted float-end"><?= $activity['time'] ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
            <!-- CAMPAIGNS SECTION -->
            <div id="campaigns-section" class="page-section">
                <div class="section-header"><h1>Campaign History</h1></div>
                <div class="glass-card p-3">
                    <input type="text" id="campaignSearch" class="form-control bg-dark mb-3" placeholder="Search...">
                    <div class="table-responsive"><table class="table table-dark" id="campaignsTable"><thead><tr><th>Email</th><th>Company</th><th>Status</th><th>Opened</th><th>Replied</th><th>Date</th></tr></thead><tbody><?php $all = mysqli_query($conn, "SELECT * FROM mail_logs WHERE user_id = $user_id ORDER BY id DESC"); while($r=mysqli_fetch_assoc($all)) echo "<tr><td>{$r['email']}</td><td>{$r['company_name']}</td><td><span class='badge bg-".($r['status']=='Delivered'?'success':'secondary')."'>{$r['status']}</span></td><td>".($r['opened']?'✅':'❌')."</td><td>".($r['replied']?'✅':'❌')."</td><td>{$r['created_at']}</td></tr>"; ?></tbody></table></div>
                </div>
            </div>

            <!-- PROFILE SECTION (unchanged) -->
            <div id="profile-section" class="page-section">
<div class="row mt-3">
    <div class="col-12">
        <div class="p-3 rounded-3" style="background: rgba(59,130,246,0.1);">
            <h6><i class="fas fa-chart-simple"></i> Your Current Plan & Usage</h6>
            <p><strong>Plan:</strong> <?= ucfirst($user['plan'] ?? 'free') ?><br>
               <strong>Monthly Limit:</strong> <?= number_format($user['monthly_limit'] ?? 100) ?> emails<br>
               <strong>Used this month:</strong> <?= number_format($user['monthly_sent'] ?? 0) ?><br>
               <strong>Remaining:</strong> <?= max(0, ($user['monthly_limit'] ?? 100) - ($user['monthly_sent'] ?? 0)) ?> emails</p>
            <div class="progress mb-2" style="height: 6px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= min(100, $percentage) ?>%"></div>
            </div>
            <small class="text-muted">Resets on 1st of every month. <a href="billing.php">Upgrade</a> for higher limits.</small>
        </div>
    </div>
</div>
                <div class="section-header"><h1>Your Business Profile</h1></div>
                <div class="glass-card p-4">
                    <div class="mb-3"><label>Your Email (for replies)</label><input type="email" id="profileEmail" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['email']) ?>"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label>Company / Your Name</label><input type="text" id="profileCompanyName" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>"></div>
                        <div class="col-md-6"><label>What do you offer?</label><input type="text" id="profileOffer" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['offer'] ?? '') ?>"></div>
                        <div class="col-12"><label>Describe your service</label><textarea id="profileDescription" rows="2" class="form-control bg-dark text-white"><?= htmlspecialchars($user['description'] ?? '') ?></textarea></div>
                        <div class="col-12"><label>Key benefits (comma separated)</label><input type="text" id="profileBenefits" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['benefits'] ?? '') ?>"></div>
                        <div class="col-md-6"><label>Portfolio URL</label><input type="url" id="profilePortfolio" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['portfolio_url'] ?? '') ?>"></div>
                        <div class="col-md-6"><label>LinkedIn URL</label><input type="url" id="profileLinkedin" class="form-control bg-dark text-white" value="<?= htmlspecialchars($user['linkedin_url'] ?? '') ?>"></div>
                    </div>
                    <button id="updateProfileBtn" class="btn btn-primary mt-3">Save Profile</button>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>

    // ========== CHARTS ==========
    const statData = { delivered: <?= $delivered ?>, failed: <?= $failed ?>, opened: <?= $opened ?>, total: <?= $total ?> };
    document.addEventListener('DOMContentLoaded', () => {
        // Dashboard charts
        const ctxLine = document.getElementById('openRateChart')?.getContext('2d');
        if(ctxLine) new Chart(ctxLine, { type: 'line', data: { labels: ['Week 1','Week 2','Week 3','Week 4'], datasets: [{ label: 'Open Rate %', data: [12,19,24,statData.total?Math.round((statData.opened/statData.total)*100):0], borderColor:'#3b82f6' }] } });
        const ctxPie = document.getElementById('deliveryPieChart')?.getContext('2d');
        if(ctxPie) new Chart(ctxPie, { type: 'pie', data: { labels: ['Delivered','Failed'], datasets: [{ data: [statData.delivered, statData.failed], backgroundColor: ['#22c55e','#ef4444'] }] } });
        // Analytics charts
        const ctxDel = document.getElementById('deliveryLineChart')?.getContext('2d');
        if(ctxDel) new Chart(ctxDel, { type: 'line', data: { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], datasets: [{ label: 'Delivered', data: [5,8,12,7,15,4,2], borderColor:'#a855f7' }] } });
        const ctxOpenPie = document.getElementById('openPieChart')?.getContext('2d');
        if(ctxOpenPie) new Chart(ctxOpenPie, { type: 'doughnut', data: { labels: ['Opened','Not Opened'], datasets: [{ data: [statData.opened, statData.total-statData.opened], backgroundColor: ['#3b82f6','#334155'] }] } });
    });

    // ========== SIDEBAR NAVIGATION ==========
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const sectionId = link.dataset.section;
            document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
            document.getElementById(`${sectionId}-section`).classList.add('active');
            document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
            link.classList.add('active');
            if(window.innerWidth < 768) document.getElementById('sidebar').classList.remove('open');
        });
    });
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });

    // ========== SEND CAMPAIGN (WORKING) ==========
    document.getElementById('sendCampaignBtn')?.addEventListener('click', async function() {
        const emails = document.getElementById('emailsTextarea').value.trim();
        if(!emails) { alert('Please paste recipient emails'); return; }
        const template = document.getElementById('emailTemplate').value;
        if(!template) { alert('Email template is empty'); return; }
        const resumeFile = document.getElementById('resumeFile').files[0];
        let resumeBase64 = '';
        if(resumeFile && resumeFile.type === 'application/pdf') {
            resumeBase64 = await new Promise(resolve => {
                const reader = new FileReader();
                reader.onload = e => resolve(e.target.result);
                reader.readAsDataURL(resumeFile);
            });
        }
        const payload = {
            emails: emails,
            emailTemplate: template,
            subjectVar1: document.getElementById('subjectVar1').value,
            subjectVar2: document.getElementById('subjectVar2').value,
            subjectVar3: document.getElementById('subjectVar3').value,
            subjectVar4: document.getElementById('subjectVar4').value,
            resume_base64: resumeBase64
        };
        const logsDiv = document.getElementById('sendingLogs');
        logsDiv.style.display = 'block';
        logsDiv.innerHTML = '<div class="text-info"><i class="fas fa-spinner fa-pulse"></i> Sending...</div>';
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Sending...';
        try {
            const response = await fetch('send.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await response.text();
            logsDiv.innerHTML = result;
        } catch(err) {
            logsDiv.innerHTML = '<div class="text-danger">Error: ' + err.message + '</div>';
        } finally {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Campaign';
            setTimeout(() => location.reload(), 4000);
        }
    });

    // ========== CSV UPLOAD ==========
    document.getElementById('csvUpload')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if(!file) return;
        const reader = new FileReader();
        reader.onload = ev => {
            const lines = ev.target.result.split(/\r?\n/);
            let emails = [];
            lines.forEach(line => {
                let email = line.split(',')[0].trim();
                if(email.includes('@')) emails.push(email);
            });
            document.getElementById('emailsTextarea').value = emails.join('\n');
        };
        reader.readAsText(file);
    });

    // ========== PROFILE SAVE ==========
  // ========== PROFILE SAVE ==========
const updateProfileBtn = document.getElementById('updateProfileBtn');
if (updateProfileBtn) {
    updateProfileBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const btn = updateProfileBtn;
        const originalText = btn.innerText;
        btn.innerText = 'Saving...';
        btn.disabled = true;
        
        const profile = {
            email: document.getElementById('profileEmail')?.value.trim(),
            company_name: document.getElementById('profileCompanyName')?.value.trim(),
            offer: document.getElementById('profileOffer')?.value.trim(),
            description: document.getElementById('profileDescription')?.value.trim(),
            benefits: document.getElementById('profileBenefits')?.value.trim(),
            portfolio_url: document.getElementById('profilePortfolio')?.value.trim(),
            linkedin_url: document.getElementById('profileLinkedin')?.value.trim()
        };
        
        try {
            const response = await fetch('update_profile.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(profile)
            });
            const result = await response.json();
            
            if (result.success) {
                alert('Profile saved successfully!');
                location.reload();
            } else {
                alert('Error: ' + result.message);
            }
        } catch(err) {
            alert('Network error: ' + err.message);
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    });
}

    // ========== CAMPAIGN SEARCH ==========
    document.getElementById('campaignSearch')?.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#campaignsTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    });

// A/B Testing Toggle
const abTestToggle = document.getElementById('abTestToggle');
const abTestSection = document.getElementById('abTestSection');
const testPercent = document.getElementById('testPercent');
const testPercentDisplay = document.getElementById('testPercentDisplay');

if(abTestToggle) {
    abTestToggle.addEventListener('change', function() {
        if(this.checked) {
            abTestSection.style.display = 'block';
            // Copy existing template to both variants
            const template = document.getElementById('emailTemplate').value;
            const subjectVar1 = document.getElementById('subjectVar1').value;
            document.getElementById('bodyVarA').value = template;
            document.getElementById('bodyVarB').value = template;
            document.getElementById('subjectVarA').value = subjectVar1;
            document.getElementById('subjectVarB').value = subjectVar1 + " (Alternative)";
        } else {
            abTestSection.style.display = 'none';
        }
    });
}

if(testPercent) {
    testPercent.addEventListener('input', function() {
        testPercentDisplay.innerText = this.value;
    });
}


    
</script>
</body>
</html>