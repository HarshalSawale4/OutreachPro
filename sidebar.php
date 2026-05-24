<?php
// sidebar.php - Make sure $user variable is defined before including
?>
<aside class="sidebar" id="sidebar">
    <!-- Logo Section -->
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
    
    <nav class="sidebar-nav">
        <a href="index.php#dashboard-section" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '#dashboard') !== false) ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
        </a>
        <a href="index.php#send-section" class="nav-link">
            <i class="fas fa-paper-plane"></i><span>Send Emails</span>
        </a>
        <a href="templates.php" class="nav-link">
            <i class="fas fa-file-alt"></i><span>Email Templates</span>
        </a>
        <a href="index.php#analytics-section" class="nav-link">
            <i class="fas fa-chart-line"></i><span>Analytics</span>
        </a>
        <a href="index.php#campaigns-section" class="nav-link">
            <i class="fas fa-history"></i><span>Campaigns</span>
        </a>
        <a href="index.php#profile-section" class="nav-link">
            <i class="fas fa-user-edit"></i><span>My Profile</span>
        </a>
        <a href="admin/plans.php" class="nav-link">
            <i class="fas fa-shield-alt"></i><span>Admin Panel</span>
        </a>
        <a href="billing.php" class="nav-link billing-link">
            <i class="fas fa-credit-card"></i><span>Billing</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <div class="plan-badge">
            <i class="fas fa-chart-simple"></i> 
            <span><?= ucfirst($user['plan'] ?? 'free') ?> Plan</span>
        </div>
        <div class="usage-badge">
            <i class="fas fa-envelope"></i> 
            <span><?= number_format($user['monthly_sent'] ?? 0) ?> / <?= number_format($user['monthly_limit'] ?? 100) ?> this month</span>
        </div>
        <div class="progress-container">
            <div class="progress-bar-custom" style="width: <?= min(100, (($user['monthly_sent'] ?? 0) / ($user['monthly_limit'] ?? 1)) * 100) ?>%; background: <?= ((($user['monthly_sent'] ?? 0) / ($user['monthly_limit'] ?? 1)) * 100) >= 90 ? '#ef4444' : (((($user['monthly_sent'] ?? 0) / ($user['monthly_limit'] ?? 1)) * 100) >= 70 ? '#f59e0b' : '#22c55e') ?>;"></div>
        </div>
        <a href="auth/logout.php" class="logout-btn">Logout</a>
    </div>
</aside>

<style>
/* ============================================
   SIDEBAR STYLES - Matching Index Page
   ============================================ */

/* Sidebar Base */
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

/* Sidebar Header - Logo */
.sidebar-header {
    padding: 24px 20px;
    border-bottom: 1px solid rgba(59, 130, 246, 0.15);
    margin-bottom: 20px;
}

.logo-container {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 10px;
}

.logo-icon {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-icon i {
    font-size: 20px;
    color: white;
}

.logo-text {
    font-size: 1.3rem;
    font-weight: 800;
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

/* Navigation Links */
.sidebar-nav {
    padding: 0;
}

.sidebar-nav .nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: #94a3b8;
    text-decoration: none;
    border-radius: 12px;
    margin: 4px 16px;
    transition: all 0.2s;
    font-size: 0.9rem;
}

.sidebar-nav .nav-link i {
    width: 20px;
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

.billing-link {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6 !important;
}

/* Sidebar Footer */
.sidebar-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    border-top: 1px solid rgba(59, 130, 246, 0.1);
    background: rgba(8, 12, 24, 0.95);
}

.plan-badge, .usage-badge {
    background: rgba(59, 130, 246, 0.1);
    padding: 8px 12px;
    border-radius: 12px;
    margin-bottom: 10px;
    font-size: 0.8rem;
    text-align: center;
}

.plan-badge i, .usage-badge i {
    margin-right: 6px;
    color: #3b82f6;
}

.progress-container {
    background: #1e293b;
    border-radius: 10px;
    height: 4px;
    margin: 12px 0;
    overflow: hidden;
}

.progress-bar-custom {
    height: 100%;
    border-radius: 10px;
    transition: width 0.3s;
}

.logout-btn {
    display: block;
    text-align: center;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    padding: 10px;
    border-radius: 40px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    margin-top: 10px;
    transition: all 0.2s;
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    color: white;
}

/* Scrollbar */
.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: #1e293b;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 10px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.open {
        transform: translateX(0);
    }
    
    .logo-text {
        font-size: 1.1rem;
    }
    
    .logo-icon {
        width: 30px;
        height: 30px;
    }
    
    .logo-icon i {
        font-size: 16px;
    }
    
    .sidebar-nav .nav-link {
        padding: 10px 16px;
        font-size: 0.85rem;
        margin: 2px 12px;
    }
    
    .sidebar-footer {
        padding: 15px;
    }
    
    .plan-badge, .usage-badge {
        font-size: 0.7rem;
        padding: 6px 10px;
    }
}

/* Tablet Responsive */
@media (min-width: 769px) and (max-width: 1024px) {
    .sidebar {
        width: 260px;
    }
    
    .logo-text {
        font-size: 1.1rem;
    }
    
    .sidebar-nav .nav-link {
        padding: 10px 16px;
        font-size: 0.85rem;
    }
}
</style>