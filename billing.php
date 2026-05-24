<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing | AI Cold Mailer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
<style>
    /* ============================================
   OUTREACHPRO - COMPLETE STYLESHEET
   ============================================ */

/* ========== PLAN CARDS ========== */
.plan-card {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: rgba(18, 25, 45, 0.85);
    border-radius: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 24px;
}

.plan-card:hover {
    transform: translateY(-8px);
    border-color: #3b82f6;
    box-shadow: 0 25px 40px -12px rgba(59, 130, 246, 0.3);
}

.plan-card.popular {
    border: 2px solid #3b82f6;
    transform: scale(1.02);
    box-shadow: 0 20px 35px -12px rgba(59, 130, 246, 0.4);
}

.popular-badge {
    position: absolute;
    top: 12px;
    right: -30px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 5px 40px;
    font-size: 0.7rem;
    font-weight: 600;
    transform: rotate(45deg);
    width: 120px;
    text-align: center;
    z-index: 10;
}

.plan-name {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #f1f5f9;
}

.price {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 15px 0;
    color: #3b82f6;
}

.price small {
    font-size: 0.9rem;
    font-weight: 400;
    color: #94a3b8;
}

.email-count {
    font-size: 0.85rem;
    color: #cbd5e1;
    margin-bottom: 10px;
}

/* Feature List */
.feature-list {
    list-style: none;
    padding: 0;
    text-align: left;
    margin-top: 1.5rem;
    flex-grow: 1;
}

.feature-list li {
    padding: 8px 0;
    font-size: 0.85rem;
    color: #cbd5e1;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
}

.feature-list li i {
    width: 24px;
    margin-right: 8px;
}

.feature-list li .fa-check-circle {
    color: #22c55e;
}

.feature-list li .fa-times-circle {
    color: #ef4444;
}

.current-badge {
    background: #22c55e;
    color: white;
    padding: 6px 15px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}

/* ========== TOGGLE SWITCH ========== */
.toggle-switch {
    display: inline-flex;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 60px;
    padding: 5px;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.toggle-option {
    padding: 10px 28px;
    border-radius: 60px;
    cursor: pointer;
    transition: 0.2s;
    font-weight: 500;
    font-size: 0.9rem;
    color: #94a3b8;
}

.toggle-option.active {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
}

/* ========== CUSTOM PLAN CARD ========== */
.custom-plan-card {
    background: linear-gradient(135deg, rgba(18, 25, 45, 0.9), rgba(31, 41, 55, 0.9));
    border: 2px dashed rgba(59, 130, 246, 0.5);
    border-radius: 24px;
    padding: 24px;
}

.custom-plan-card h3 {
    color: #f1f5f9;
}

.custom-plan-card p {
    color: #94a3b8;
}

.btn-upgrade-custom {
    background: transparent;
    border: 2px solid #8b5cf6;
    color: #c084fc;
    padding: 10px 24px;
    border-radius: 40px;
    transition: all 0.3s;
}

.btn-upgrade-custom:hover {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    border-color: transparent;
    color: white;
}

/* ========== CUSTOMER SUPPORT STYLES ========== */
.support-card {
    background: rgba(18, 25, 45, 0.75);
    border-radius: 24px;
    border: 1px solid rgba(59, 130, 246, 0.3);
    padding: 24px;
}

.support-option {
    transition: all 0.3s ease;
    cursor: pointer;
}

.support-option:hover {
    transform: translateY(-5px);
    background: rgba(59, 130, 246, 0.15);
    border-radius: 16px;
}

/* ========== FAQ ACCORDION STYLES ========== */
.accordion-button:not(.collapsed) {
    background: rgba(59, 130, 246, 0.2);
    color: white;
}

.accordion-button {
    background: transparent;
    color: white;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(59, 130, 246, 0.5);
}

.accordion-item {
    border-color: rgba(255, 255, 255, 0.1);
    background: transparent;
}

.accordion-button {
    color: #f1f5f9 !important;
    background: transparent !important;
}

.accordion-button:not(.collapsed) {
    color: #3b82f6 !important;
    background: rgba(59, 130, 246, 0.1) !important;
}

.accordion-body {
    color: #cbd5e1 !important;
    background: rgba(0, 0, 0, 0.2) !important;
}

/* ========== VALUE PROPOSITION STYLES ========== */
.value-card {
    background: rgba(18, 25, 45, 0.75);
    border-radius: 20px;
    padding: 20px;
    transition: all 0.3s ease;
    border: 1px solid rgba(59, 130, 246, 0.2);
    text-align: center;
}

.value-card:hover {
    transform: translateY(-5px);
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.1);
}

.value-icon {
    font-size: 2rem;
    color: #3b82f6;
    margin-bottom: 12px;
}

.value-title {
    color: #f1f5f9;
    font-weight: 600;
    margin-bottom: 8px;
}

.value-desc {
    color: #94a3b8;
    font-size: 0.8rem;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #3b82f6;
}

.stat-label {
    color: #94a3b8;
    font-size: 0.85rem;
}

.pro-tip {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(139, 92, 246, 0.15));
    border-left: 4px solid #3b82f6;
    padding: 15px 20px;
    border-radius: 12px;
    color: #cbd5e1;
}

.pro-tip strong {
    color: #3b82f6;
}

.guarantee-card {
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.3);
    border-radius: 16px;
    padding: 20px;
    text-align: center;
}

.guarantee-card h5 {
    color: #22c55e;
}

.guarantee-card p {
    color: #94a3b8;
}

.text-primary-light {
    color: #60a5fa;
}

.text-warning-light {
    color: #fbbf24;
}

/* ========== BUTTON STYLES ========== */
.btn-primary {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 40px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #2563eb;
    color: white;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #475569;
    color: #cbd5e1;
    border: none;
    padding: 10px 24px;
    border-radius: 40px;
}

.btn-secondary:hover {
    background: #334155;
    color: white;
}

/* ========== TRUST BADGES ========== */
.text-muted {
    color: #94a3b8 !important;
}

.badge.bg-dark {
    background: #1e293b !important;
    color: #cbd5e1;
    padding: 6px 12px;
    border-radius: 30px;
}

/* ========== MODAL STYLES ========== */
.modal-content .text-white {
    color: #f1f5f9;
}

.modal-content .form-label {
    color: #cbd5e1;
}

/* ========== GLASS CARD TEXT ========== */
.glass-card {
    background: rgba(18, 25, 45, 0.85);
    border-radius: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 24px;
}

.glass-card h1, .glass-card h2, .glass-card h3, .glass-card h4, .glass-card h5 {
    color: #f1f5f9;
}

.glass-card p {
    color: #94a3b8;
}

/* ========== HEADER TEXT ========== */
.section-header h1 {
    color: #f1f5f9;
    font-size: 1.8rem;
    font-weight: 600;
}

.section-header p {
    color: #94a3b8;
}

/* ========== BADGE TEXT ========== */
.badge.bg-primary {
    background: #3b82f6 !important;
    color: white;
}

.badge.bg-secondary {
    background: #475569 !important;
    color: #cbd5e1;
}

/* ========== RESPONSIVE DESIGN ========== */
@media (max-width: 1200px) {
    .plan-card {
        margin-bottom: 20px;
    }
    
    .popular-badge {
        font-size: 0.6rem;
        width: 100px;
    }
    
    .price {
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    .toggle-option {
        padding: 6px 16px;
        font-size: 0.8rem;
    }
    
    .price {
        font-size: 1.8rem;
    }
    
    .plan-card {
        padding: 16px;
    }
    
    .stat-number {
        font-size: 1.8rem;
    }
    
    .value-card {
        padding: 16px;
    }
    
    .support-card {
        padding: 16px;
    }
    
    .glass-card {
        padding: 16px;
    }
}

/* ========== ANIMATIONS ========== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-up {
    animation: fadeInUp 0.6s ease forwards;
}

/* ========== UTILITY CLASSES ========== */
.text-gradient {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.cursor-pointer {
    cursor: pointer;
}

.transition-smooth {
    transition: all 0.3s ease;
}
</style>
</head>
<body>
<div class="app-wrapper">
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <main class="main-content">
        <nav class="top-navbar">
            <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
            <div class="navbar-right">
                <div class="notification-icon"><i class="fas fa-bell"></i><span class="badge">3</span></div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?background=3b82f6&color=fff&name=<?= urlencode($user['company_name'] ?? $user['name']) ?>">
                    <span><?= htmlspecialchars($user['company_name'] ?? $user['name']) ?></span>
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </nav>

        <div class="content-area">
            <div class="container-fluid px-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-4">
                    <div>
                        <h1 class="h2 mb-1"><i class="fas fa-credit-card me-2"></i>Billing & Plans</h1>
                        <p class="text-muted">Choose the perfect plan for your business needs</p>
                    </div>
                    <div>
                        <span class="badge bg-primary me-2"><i class="fas fa-chart-line"></i> <?= ucfirst($user['plan'] ?? 'free') ?> Plan</span>
                        <span class="badge bg-secondary"><i class="fas fa-envelope"></i> <?= (int)($user['monthly_sent'] ?? 0) ?> / <?= $user['monthly_limit'] ?? 100 ?> emails used</span>
                    </div>
                </div>

                <!-- Billing Toggle -->
                <div class="text-center mb-4">
                    <div class="toggle-switch">
                        <span class="toggle-option active" data-cycle="monthly">Monthly Billing</span>
                        <span class="toggle-option" data-cycle="annual">Annual Billing <span class="badge bg-success ms-1">Save 20%</span></span>
                    </div>
                </div>

                <!-- Plans Grid -->
                <div class="row g-4">
                    <!-- Free Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card text-center p-3">
                            <div class="plan-name">Free</div>
                            <div class="price monthly-price">₹0</div>
                            <div class="price annual-price" style="display:none;">₹0</div>
                            <div class="email-count">100 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> Basic email tracking</li><li><i class="fas fa-check-circle"></i> CSV upload</li><li><i class="fas fa-times-circle"></i> Advanced analytics</li><li><i class="fas fa-times-circle"></i> API access</li><li><i class="fas fa-times-circle"></i> Priority support</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'free'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button class="btn btn-secondary btn-sm mt-2" disabled>Downgrade</button><?php endif; ?>
                        </div>
                    </div>

                    <!-- Micro Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card text-center p-3">
                            <div class="plan-name">Micro</div>
                            <div class="price monthly-price">₹99 <small>/mo</small></div>
                            <div class="price annual-price" style="display:none;">₹950 <small>/year</small></div>
                            <div class="email-count">500 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> Email tracking</li><li><i class="fas fa-check-circle"></i> CSV upload</li><li><i class="fas fa-check-circle"></i> Basic analytics</li><li><i class="fas fa-times-circle"></i> API access</li><li><i class="fas fa-times-circle"></i> Priority support</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'micro'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button data-plan="micro" class="btn btn-primary upgrade-btn btn-sm mt-2 w-100">Upgrade</button><?php endif; ?>
                        </div>
                    </div>

                    <!-- Basic Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card text-center p-3">
                            <div class="plan-name">Basic</div>
                            <div class="price monthly-price">₹199 <small>/mo</small></div>
                            <div class="price annual-price" style="display:none;">₹1,910 <small>/year</small></div>
                            <div class="email-count">1,000 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> All Micro features</li><li><i class="fas fa-check-circle"></i> Advanced analytics</li><li><i class="fas fa-check-circle"></i> Email templates</li><li><i class="fas fa-times-circle"></i> API access</li><li><i class="fas fa-times-circle"></i> Priority support</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'basic'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button data-plan="basic" class="btn btn-primary upgrade-btn btn-sm mt-2 w-100">Upgrade</button><?php endif; ?>
                        </div>
                    </div>

                    <!-- Pro Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card popular text-center p-3">
                            <div class="popular-badge">MOST POPULAR</div>
                            <div class="plan-name">Pro</div>
                            <div class="price monthly-price">₹499 <small>/mo</small></div>
                            <div class="price annual-price" style="display:none;">₹4,790 <small>/year</small></div>
                            <div class="email-count">2,500 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> All Basic features</li><li><i class="fas fa-check-circle"></i> API access</li><li><i class="fas fa-check-circle"></i> Reply tracking</li><li><i class="fas fa-check-circle"></i> Advanced reporting</li><li><i class="fas fa-times-circle"></i> Priority support</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'pro'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button data-plan="pro" class="btn btn-primary upgrade-btn btn-sm mt-2 w-100">Upgrade</button><?php endif; ?>
                        </div>
                    </div>

                    <!-- Business Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card text-center p-3">
                            <div class="plan-name">Business</div>
                            <div class="price monthly-price">₹999 <small>/mo</small></div>
                            <div class="price annual-price" style="display:none;">₹9,590 <small>/year</small></div>
                            <div class="email-count">5,000 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> All Pro features</li><li><i class="fas fa-check-circle"></i> Priority support</li><li><i class="fas fa-check-circle"></i> Custom branding</li><li><i class="fas fa-check-circle"></i> Team access (3 seats)</li><li><i class="fas fa-check-circle"></i> Dedicated account manager</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'business'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button data-plan="business" class="btn btn-primary upgrade-btn btn-sm mt-2 w-100">Upgrade</button><?php endif; ?>
                        </div>
                    </div>

                    <!-- Enterprise Plan -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="glass-card plan-card text-center p-3">
                            <div class="plan-name">Enterprise</div>
                            <div class="price monthly-price">₹1,999 <small>/mo</small></div>
                            <div class="price annual-price" style="display:none;">₹19,190 <small>/year</small></div>
                            <div class="email-count">10,000 emails/month</div>
                            <ul class="feature-list"><li><i class="fas fa-check-circle"></i> All Business features</li><li><i class="fas fa-check-circle"></i> Unlimited team seats</li><li><i class="fas fa-check-circle"></i> Custom domain sending</li><li><i class="fas fa-check-circle"></i> SLA guarantee (99.9%)</li><li><i class="fas fa-check-circle"></i> 24/7 phone support</li></ul>
                            <!-- Add inside each plan card, before the Upgrade button -->
<div class="mt-3 pt-2 border-top border-secondary">
    <small class="text-muted">✓ AI Personalization</small><br>
    <small class="text-muted">✓ Open & Reply Tracking</small><br>
    <small class="text-muted">✓ CSV Bulk Upload</small><br>
    <small class="text-muted">✓ Analytics Dashboard</small><br>
    <small class="text-muted">✓ 24/7 Support</small>
</div>
                            <?php if($user['plan'] == 'enterprise'): ?><span class="current-badge mt-2">Current Plan</span><?php else: ?><button data-plan="enterprise" class="btn btn-primary upgrade-btn btn-sm mt-2 w-100">Upgrade</button><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Custom Plan Card -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="glass-card custom-plan-card p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="mb-2"><i class="fas fa-star-of-life text-warning me-2"></i>Need a Custom Plan?</h3>
                                    <p class="text-muted mb-0">Send more than 10,000 emails/month? Need dedicated IPs or custom features? Contact our sales team for a tailored solution.</p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <button class="btn btn-upgrade-custom px-4 py-2" data-bs-toggle="modal" data-bs-target="#customPlanModal"><i class="fas fa-headset me-2"></i>Contact Sales</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="text-muted small">Secure payments via</p>
                        <div class="mb-3"><i class="fab fa-cc-visa fa-2x mx-2"></i><i class="fab fa-cc-mastercard fa-2x mx-2"></i><i class="fab fa-cc-amex fa-2x mx-2"></i><i class="fas fa-qrcode fa-2x mx-2"></i><i class="fab fa-google-pay fa-2x mx-2"></i><i class="fab fa-apple-pay fa-2x mx-2"></i></div>
                        <div><span class="badge bg-dark me-2"><i class="fas fa-lock"></i> PCI DSS Compliant</span><span class="badge bg-dark"><i class="fas fa-undo-alt"></i> 7-Day Money Back Guarantee</span></div>
                    </div>
                </div>

                <!-- ========== CUSTOMER SUPPORT SECTION (ADDED) ========== -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="support-card p-4">
                            <div class="text-center mb-4">
                                <i class="fas fa-headset fa-3x text-primary mb-2"></i>
                                <h3>Need Help? We're Here for You!</h3>
                                <p class="text-muted">Having trouble with payment or need assistance? Our support team is available 24/7.</p>
                            </div>
                            
                            <div class="row g-4">
                                <!-- Email Support -->
                                <div class="col-md-4">
                                    <div class="support-option text-center p-3 rounded-3" style="background: rgba(59,130,246,0.1);">
                                        <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                                        <h5>Email Support</h5>
                                        <p class="small text-muted">Get response within 24 hours</p>
                                        <a href="mailto:support@aicoldmailer.com" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-paper-plane"></i> support@aicoldmailer.com
                                        </a>
                                        <a href="callto:9284438629" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-paper-plane"></i> WhatsApp: 9284438629
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Response Time -->
                                <div class="col-md-4">
                                    <div class="support-option text-center p-3 rounded-3" style="background: rgba(59,130,246,0.1);">
                                        <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                                        <h5>Response Time</h5>
                                        <p class="small text-muted">Average response time</p>
                                        <h4 class="text-primary">≤ 2 Hours</h4>
                                        <small>For urgent payment issues</small>
                                    </div>
                                </div>
                                
                                <!-- Secure Payments -->
                                <div class="col-md-4">
                                    <div class="support-option text-center p-3 rounded-3" style="background: rgba(59,130,246,0.1);">
                                        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                                        <h5>Secure Payments</h5>
                                        <p class="small text-muted">PCI DSS Compliant</p>
                                        <i class="fab fa-cc-visa fa-2x mx-1"></i>
                                        <i class="fab fa-cc-mastercard fa-2x mx-1"></i>
                                        <i class="fas fa-qrcode fa-2x mx-1"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact Form for Payment Issues -->
                            <div class="row mt-4">
                                <div class="col-md-8 mx-auto">
                                    <div class="p-4 rounded-3" style="background: rgba(0,0,0,0.3);">
                                        <h5 class="text-center mb-3"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Payment Stuck? Report Here</h5>
                                        <form id="supportForm">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control bg-dark text-white" id="supportName" placeholder="Your Name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="email" class="form-control bg-dark text-white" id="supportEmail" placeholder="Your Email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                                </div>
                                                <div class="col-12">
                                                    <select class="form-select bg-dark text-white" id="supportIssue">
                                                        <option value="">Select Issue Type</option>
                                                        <option value="payment_failed">Payment Failed / Declined</option>
                                                        <option value="payment_stuck">Payment Stuck / Pending</option>
                                                        <option value="plan_not_upgraded">Plan Not Upgraded After Payment</option>
                                                        <option value="double_charged">Double Charged</option>
                                                        <option value="refund_request">Refund Request</option>
                                                        <option value="other">Other Issue</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <textarea class="form-control bg-dark text-white" id="supportMessage" rows="3" placeholder="Describe your issue in detail... (include transaction ID if available)" required></textarea>
                                                </div>
                                                <div class="col-12 text-center">
                                                    <button type="submit" class="btn btn-primary" id="submitSupportBtn">
                                                        <i class="fas fa-paper-plane"></i> Submit Support Request
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                        <div id="supportResponse" class="mt-3 text-center"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Value Proposition Section -->
<!-- Value Proposition Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="text-center mb-4">
                <h3 class="text-white mb-2"><i class="fas fa-gem text-primary me-2"></i>Why Choose AI Cold Mailer?</h3>
                <p class="text-secondary">Get more replies, save time, and grow your business</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="value-card text-center">
                        <i class="fas fa-robot value-icon"></i>
                        <h5 class="value-title">AI Personalization</h5>
                        <p class="value-desc">Each email feels hand-written</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="value-card text-center">
                        <i class="fas fa-chart-line value-icon"></i>
                        <h5 class="value-title">Real-time Analytics</h5>
                        <p class="value-desc">Know who opened & replied</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="value-card text-center">
                        <i class="fas fa-bolt value-icon"></i>
                        <h5 class="value-title">Bulk Upload</h5>
                        <p class="value-desc">Send to thousands instantly</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="value-card text-center">
                        <i class="fas fa-headset value-icon"></i>
                        <h5 class="value-title">24/7 Support</h5>
                        <p class="value-desc">We're here to help</p>
                    </div>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="stat-number">₹0.20</div>
                    <div class="stat-label">Cost per email on all paid plans</div>
                </div>
                <div class="col-md-4">
                    <div class="stat-number">2-5%</div>
                    <div class="stat-label">Average reply rate</div>
                </div>
                <div class="col-md-4">
                    <div class="stat-number">₹9.99</div>
                    <div class="stat-label">Cost per reply</div>
                </div>
            </div>
            
            <div class="pro-tip mt-4">
                <i class="fas fa-lightbulb text-warning me-2"></i>
                <strong>Pro Tip:</strong> A single client acquisition can pay for your entire year of subscription!
            </div>
        </div>
    </div>
</div>

<!-- Success Stories Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="glass-card p-4">
            <h4 class="text-center mb-4"><i class="fas fa-star text-warning me-2"></i>What Our Users Achieved</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(34,197,94,0.1);">
                        <i class="fas fa-chart-line fa-2x text-success mb-2"></i>
                        <h3 class="text-success">300%</h3>
                        <p class="small text-muted">Average reply rate increase</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(59,130,246,0.1);">
                        <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                        <h3 class="text-primary">5x</h3>
                        <p class="small text-muted">Faster than manual emails</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(245,158,11,0.1);">
                        <i class="fas fa-dollar-sign fa-2x text-warning mb-2"></i>
                        <h3 class="text-warning">₹50,000+</h3>
                        <p class="small text-muted">Average deal value secured</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Money-Back Guarantee -->
<div class="row mt-4">
    <div class="col-12">
        <div class="guarantee-card">
            <i class="fas fa-shield-alt fa-2x mb-2" style="color: #22c55e;"></i>
            <h5>7-Day Money-Back Guarantee</h5>
            <p class="mb-0">Not satisfied? Get a full refund within 7 days. No questions asked.</p>
        </div>
    </div>
</div>
                            
                            <!-- FAQ for Payment Issues -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h5 class="text-center mb-3"><i class="fas fa-question-circle me-2"></i>Frequently Asked Questions</h5>
                                    <div class="accordion" id="paymentFAQ">
                                        <div class="accordion-item bg-transparent border-secondary">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                                    💳 My payment was deducted but plan not upgraded
                                                </button>
                                            </h2>
                                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#paymentFAQ">
                                                <div class="accordion-body text-muted">
                                                    Don't worry! Sometimes it takes 2-3 minutes for the payment to reflect. If you still don't see the upgrade after 10 minutes, please submit the form above with your transaction ID. Our team will manually upgrade your plan within 1 hour.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item bg-transparent border-secondary">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                                    🔄 How to request a refund?
                                                </button>
                                            </h2>
                                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#paymentFAQ">
                                                <div class="accordion-body text-muted">
                                                    We offer a 7-day money-back guarantee on all paid plans. Simply submit the support form above with your transaction ID and reason for refund. Refunds are processed within 3-5 business days.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item bg-transparent border-secondary">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                                    ⚡ What payment methods do you accept?
                                                </button>
                                            </h2>
                                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#paymentFAQ">
                                                <div class="accordion-body text-muted">
                                                    We accept Credit/Debit Cards (Visa, Mastercard, Amex), UPI (Google Pay, PhonePe, Paytm), Net Banking, and Wallets. All payments are processed securely via Razorpay.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item bg-transparent border-secondary">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                                    📧 How to contact support directly?
                                                </button>
                                            </h2>
                                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#paymentFAQ">
                                                <div class="accordion-body text-muted">
                                                    You can email us at <strong>support@aicoldmailer.com</strong> or use the contact form above. Our support team is available 24/7 for payment-related issues.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Support Guarantee -->
                            <div class="row mt-4">
                                <div class="col-12 text-center">
                                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, rgba(59,130,246,0.1), rgba(139,92,246,0.1));">
                                        <i class="fas fa-handshake fa-2x text-primary mb-2"></i>
                                        <p class="mb-0"><strong>We're committed to your success!</strong> If you face any payment issues, we'll resolve them within 2 hours.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ========== END CUSTOMER SUPPORT SECTION ========== -->
                
            </div>
        </div>
    </main>
</div>

<!-- Custom Plan Modal -->
<div class="modal fade" id="customPlanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card bg-dark text-white">
            <div class="modal-header border-secondary"><h5 class="modal-title"><i class="fas fa-rocket me-2"></i>Custom Plan Request</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p>Tell us about your requirements and we'll create a custom plan for you.</p>
                <div class="mb-3"><label class="form-label">Your Email</label><input type="email" class="form-control bg-dark text-white" value="<?= $user['email'] ?>" readonly></div>
                <div class="mb-3"><label class="form-label">Monthly Email Volume</label><select class="form-select bg-dark text-white"><option>10,000 - 50,000</option><option>50,000 - 100,000</option><option>100,000 - 500,000</option><option>500,000+</option></select></div>
                <div class="mb-3"><label class="form-label">Additional Requirements</label><textarea rows="3" class="form-control bg-dark text-white" placeholder="Dedicated IP, API access, custom features..."></textarea></div>
            </div>
            <div class="modal-footer border-secondary"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" onclick="alert('Thank you! Our sales team will contact you within 24 hours.')">Submit Request</button></div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    // Monthly/Annual toggle
    document.querySelectorAll('.toggle-option').forEach(opt => {
        opt.addEventListener('click', () => {
            document.querySelectorAll('.toggle-option').forEach(o => o.classList.remove('active'));
            opt.classList.add('active');
            const isAnnual = opt.dataset.cycle === 'annual';
            document.querySelectorAll('.monthly-price').forEach(p => p.style.display = isAnnual ? 'none' : 'block');
            document.querySelectorAll('.annual-price').forEach(p => p.style.display = isAnnual ? 'block' : 'none');
        });
    });

    // Upgrade button handler
    document.querySelectorAll('.upgrade-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const plan = this.dataset.plan;
            const cycle = document.querySelector('.toggle-option.active').dataset.cycle;
            this.disabled = true; 
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            try {
                const res = await fetch(`create_order.php?plan=${plan}&cycle=${cycle}`);
                const data = await res.json();
                const rzp = new Razorpay({ 
                    key: data.key, 
                    amount: data.amount, 
                    currency: "INR", 
                    name: "AI Cold Mailer", 
                    description: `${plan} Plan (${cycle})`, 
                    order_id: data.order_id, 
                    handler: async function(response) { 
                        const verify = await fetch('verify_payment.php', { 
                            method: 'POST', 
                            headers: { 'Content-Type': 'application/json' }, 
                            body: JSON.stringify({ 
                                razorpay_order_id: response.razorpay_order_id, 
                                razorpay_payment_id: response.razorpay_payment_id, 
                                razorpay_signature: response.razorpay_signature, 
                                plan: plan, 
                                cycle: cycle 
                            }) 
                        }); 
                        const result = await verify.json(); 
                        if(result.success) { 
                            alert('Payment successful!'); 
                            location.reload(); 
                        } else { 
                            alert('Verification failed: ' + result.message); 
                        } 
                    }, 
                    theme: { color: "#3b82f6" } 
                }); 
                rzp.open();
            } catch(err) { 
                alert('Order creation failed: ' + err.message); 
            } finally { 
                this.disabled = false; 
                this.innerHTML = 'Upgrade'; 
            }
        });
    });
    
    // Support form handler
    document.getElementById('supportForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('submitSupportBtn');
        const responseDiv = document.getElementById('supportResponse');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        responseDiv.innerHTML = '';
        
        const formData = {
            name: document.getElementById('supportName').value,
            email: document.getElementById('supportEmail').value,
            issue: document.getElementById('supportIssue').value,
            message: document.getElementById('supportMessage').value,
            user_id: <?= $user_id ?>
        };
        
        try {
            const res = await fetch('submit_support.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            const result = await res.json();
            if(result.success) {
                responseDiv.innerHTML = '<div class="alert alert-success">✅ Support request submitted! Our team will contact you within 2 hours.</div>';
                document.getElementById('supportForm').reset();
            } else {
                responseDiv.innerHTML = '<div class="alert alert-danger">❌ Failed to submit. Please email us directly at support@aicoldmailer.com</div>';
            }
        } catch(err) {
            responseDiv.innerHTML = '<div class="alert alert-danger">❌ Error submitting. Please email us directly at support@aicoldmailer.com</div>';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Support Request';
        }
    });
</script>
</body>
</html>