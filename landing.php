<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AI Cold Mailer – Premium Cold Email Platform</title>
    <meta name="description" content="AI-powered cold email platform with 50%+ open rates. Get replies, book meetings, close deals.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* RESET & BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #020617;
            color: #ffffff;
            overflow-x: hidden;
            line-height: 1.5;
        }
        
        /* CONTAINER FIX */
        .container {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
            }
        }
        
        /* ANIMATED BACKGROUND */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e1b4b 100%);
        }
        
        .animated-bg::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(99,102,241,0.15) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.05); }
        }
        
        /* FLOATING ORBS */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }
        
        .orb-1 {
            width: 400px;
            height: 400px;
            background: rgba(99, 102, 241, 0.25);
            top: -100px;
            left: -100px;
        }
        
        .orb-2 {
            width: 500px;
            height: 500px;
            background: rgba(139, 92, 246, 0.2);
            bottom: -150px;
            right: -150px;
            animation-delay: -5s;
        }
        
        .orb-3 {
            width: 300px;
            height: 300px;
            background: rgba(6, 182, 212, 0.15);
            top: 40%;
            left: 30%;
            animation-delay: -10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0px, 0px); }
            33% { transform: translate(20px, -30px); }
            66% { transform: translate(-20px, 30px); }
        }
        
        /* NAVIGATION */
        .navbar {
            background: rgba(2, 6, 23, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.15);
            padding: 16px 0;
            transition: all 0.3s;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(2, 6, 23, 0.98);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #06b6d4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .nav-link {
            color: #94a3b8 !important;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:hover {
            color: white !important;
        }
        
        /* BUTTONS */
        .btn-glow {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -8px rgba(99, 102, 241, 0.5);
            color: white;
        }
        
        .btn-outline-glow {
            background: transparent;
            border: 1px solid rgba(99, 102, 241, 0.5);
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-outline-glow:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
            transform: translateY(-2px);
            color: white;
        }
        
        /* HERO SECTION */
        .hero {
            padding: 120px 0 80px;
            position: relative;
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 100px 0 60px;
            }
            .hero h1 {
                font-size: 2rem !important;
            }
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            margin-bottom: 20px;
        }
        
        /* GLASS CARD */
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 28px;
            transition: all 0.3s;
        }
        
        .glass-card:hover {
            border-color: rgba(99, 102, 241, 0.4);
            transform: translateY(-4px);
        }
        
        /* STATS CARD */
        .stat-card {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 24px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-3px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }
        
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.8rem;
            }
        }
        
        /* FEATURE CARD */
        .feature-card {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 24px;
            padding: 28px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .feature-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .feature-icon i {
            font-size: 26px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* PRICING CARD */
        .pricing-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 28px;
            padding: 28px;
            transition: all 0.3s;
            height: 100%;
            position: relative;
        }
        
        .pricing-card:hover {
            transform: translateY(-5px);
            border-color: #6366f1;
        }
        
        .pricing-card.popular {
            border: 2px solid #6366f1;
            transform: scale(1.02);
        }
        
        @media (max-width: 992px) {
            .pricing-card.popular {
                transform: scale(1);
            }
        }
        
        .popular-tag {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            padding: 4px 16px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 700;
            white-space: nowrap;
        }
        
        .price {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin: 16px 0;
        }
        
        @media (max-width: 768px) {
            .price {
                font-size: 1.8rem;
            }
        }
        
        /* FEATURE LIST IN PRICING */
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .feature-list li {
            padding: 8px 0;
            color: #94a3b8;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .feature-list i.fa-check-circle {
            color: #22c55e;
        }
        
        .feature-list i.fa-times-circle {
            color: #ef4444;
        }
        
        /* COMPARISON TABLE */
        .compare-wrapper {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            border: 1px solid rgba(99, 102, 241, 0.1);
            overflow-x: auto;
        }
        
        .compare-table {
            width: 100%;
            min-width: 600px;
        }
        
        .compare-table th, .compare-table td {
            padding: 16px 20px;
            text-align: center;
            color: #cbd5e1;
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
        }
        
        .compare-table th:first-child, .compare-table td:first-child {
            text-align: left;
        }
        
        .check { color: #22c55e; font-size: 1.1rem; }
        .times { color: #ef4444; font-size: 1.1rem; }
        
        /* TESTIMONIAL CARD */
        .testimonial-card {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 24px;
            padding: 28px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .testimonial-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-3px);
        }
        
        .testimonial-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
        }
        
        /* FAQ */
        .faq-item {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 20px;
            margin-bottom: 16px;
        }
        
        .faq-question {
            padding: 16px 20px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        
        .faq-answer {
            padding: 0 20px 20px;
            display: none;
            color: #94a3b8;
            line-height: 1.6;
        }
        
        /* CHATBOT */
        .chatbot-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transition: all 0.3s;
        }
        
        .chatbot-btn:hover {
            transform: scale(1.1);
        }
        
        .chatbot-modal {
            position: fixed;
            bottom: 90px;
            right: 24px;
            width: 360px;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(99, 102, 241, 0.3);
            z-index: 1000;
            display: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        
        @media (max-width: 576px) {
            .chatbot-modal {
                width: calc(100% - 48px);
                right: 24px;
                left: 24px;
            }
        }
        
        /* FOOTER */
        footer {
            border-top: 1px solid rgba(99, 102, 241, 0.1);
            padding: 48px 0 24px;
            margin-top: 48px;
        }
        
        footer a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        footer a:hover {
            color: white;
        }
        
        /* UTILITY CLASSES */
        .text-secondary-custom {
            color: #94a3b8;
        }
        
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-5 { margin-bottom: 2rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 2rem; }
        
        .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
        .py-4 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .py-5 { padding-top: 3rem; padding-bottom: 3rem; }
        
        @media (max-width: 768px) {
            .py-5 { padding-top: 2rem; padding-bottom: 2rem; }
        }
        
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        
        .w-100 { width: 100%; }
        
        /* ROW FIX */
        .row {
            margin-left: -12px;
            margin-right: -12px;
        }
        
        .row > [class*="col-"] {
            padding-left: 12px;
            padding-right: 12px;
        }
        
        /* SMOOTH SCROLL */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

<div class="animated-bg"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
       <a class="navbar-brand fw-bold fs-2" href="#">
    <span class="gradient-text">Outreach</span><span class="text-white">Pro</span>
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-4">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                <li class="nav-item"><a class="nav-link" href="#compare">Compare</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            </ul>
            <div class="d-flex gap-2">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php" class="btn-glow">Dashboard</a>
                <?php else: ?>
                    <a href="auth/login_secure.php" class="btn-outline-glow">Sign In</a>
                    <a href="auth/register_simple.php" class="btn-glow">Start Free</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="hero-badge">
                    <i class="fas fa-robot me-2"></i> AI-Powered Platform
                </div>
                <h1 class="display-3 fw-bold mb-3">Get <span class="gradient-text">50%+ Open Rates</span><br>with Smart Cold Emails</h1>
                <p class="lead text-secondary-custom mb-4">AI personalization, smart tracking, and analytics to help you land more meetings and close more deals. Trusted by 1,000+ businesses.</p>
                <div class="d-flex gap-3 flex-wrap mb-4">
                    <a href="register.php" class="btn-glow">Start Free Trial →</a>
                    <a href="#features" class="btn-outline-glow">Watch Demo</a>
                </div>
                <div class="d-flex gap-4 flex-wrap">
                    <div><i class="fas fa-check-circle text-success me-2"></i>No credit card</div>
                    <div><i class="fas fa-check-circle text-success me-2"></i>7-day guarantee</div>
                    <div><i class="fas fa-check-circle text-success me-2"></i>Cancel anytime</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-4">
                    <div class="d-flex gap-2 mb-3">
                        <div class="bg-danger rounded-circle" style="width: 12px; height: 12px;"></div>
                        <div class="bg-warning rounded-circle" style="width: 12px; height: 12px;"></div>
                        <div class="bg-success rounded-circle" style="width: 12px; height: 12px;"></div>
                        <span class="text-secondary-custom small ms-2">Live Dashboard</span>
                    </div>
                    <div class="text-center py-4">
                        <i class="fas fa-chart-line fa-4x" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; background-clip: text; color: transparent;"></i>
                        <div class="row g-3 mt-4">
                            <div class="col-4"><div class="glass-card p-3"><div class="text-success fw-bold fs-3">+45%</div><small class="text-secondary-custom">Open Rate</small></div></div>
                            <div class="col-4"><div class="glass-card p-3"><div class="text-info fw-bold fs-3">+28%</div><small class="text-secondary-custom">Reply Rate</small></div></div>
                            <div class="col-4"><div class="glass-card p-3"><div class="text-warning fw-bold fs-3">+62%</div><small class="text-secondary-custom">Meetings</small></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-number">500K+</div><p class="text-secondary-custom mb-0">Emails Sent</p></div></div>
            <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-number">42%</div><p class="text-secondary-custom mb-0">Avg Open Rate</p></div></div>
            <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-number">12%</div><p class="text-secondary-custom mb-0">Avg Reply Rate</p></div></div>
            <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-number">1000+</div><p class="text-secondary-custom mb-0">Happy Customers</p></div></div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-block">Features</div>
            <h2 class="display-4 fw-bold mb-3">Everything You Need in <span class="gradient-text">One Platform</span></h2>
            <p class="lead text-secondary-custom">Powerful features to automate and optimize your cold outreach</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-brain"></i></div><h4>AI Personalization</h4><p class="text-secondary-custom">Automatically personalize each email with recipient's name, company, and custom fields.</p></div></div>
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-chart-line"></i></div><h4>Smart Analytics</h4><p class="text-secondary-custom">Real-time dashboard with open rates, reply rates, and engagement metrics.</p></div></div>
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-file-csv"></i></div><h4>Bulk CSV Import</h4><p class="text-secondary-custom">Upload thousands of contacts in seconds. Automatic validation included.</p></div></div>
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-file-alt"></i></div><h4>50+ Templates</h4><p class="text-secondary-custom">Ready-to-use templates for any industry or use case.</p></div></div>
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-flask"></i></div><h4>A/B Testing</h4><p class="text-secondary-custom">Test subject lines and content to maximize engagement.</p></div></div>
            <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="fas fa-reply-all"></i></div><h4>Reply Tracking</h4><p class="text-secondary-custom">Track every reply and never miss a follow-up opportunity.</p></div></div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-block">Pricing</div>
            <h2 class="display-4 fw-bold mb-3">Simple, <span class="gradient-text">Transparent Pricing</span></h2>
            <p class="lead text-secondary-custom">Start free. Upgrade as you grow.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card text-center"><h3>Free</h3><div class="price">₹0</div><p class="text-secondary-custom small">100 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> Basic tracking</li><li><i class="fas fa-check-circle"></i> CSV upload</li><li><i class="fas fa-times-circle"></i> API access</li></ul><a href="auth/register_simple.php" class="btn-outline-glow w-100 mt-3">Get Started</a></div></div>
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card text-center"><h3>Micro</h3><div class="price">₹99</div><p class="text-secondary-custom small">500 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> Email tracking</li><li><i class="fas fa-check-circle"></i> Basic analytics</li><li><i class="fas fa-times-circle"></i> Priority support</li></ul><a href="auth/register_simple.php" class="btn-glow w-100 mt-3">Upgrade</a></div></div>
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card text-center"><h3>Basic</h3><div class="price">₹199</div><p class="text-secondary-custom small">1,000 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> Advanced analytics</li><li><i class="fas fa-check-circle"></i> Email templates</li><li><i class="fas fa-times-circle"></i> API access</li></ul><a href="auth/register_simple.php" class="btn-glow w-100 mt-3">Upgrade</a></div></div>
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card popular text-center"><div class="popular-tag">🔥 Most Popular</div><h3>Pro</h3><div class="price">₹499</div><p class="text-secondary-custom small">2,500 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> API access</li><li><i class="fas fa-check-circle"></i> Reply tracking</li><li><i class="fas fa-check-circle"></i> Priority support</li></ul><a href="auth/register_simple.php" class="btn-glow w-100 mt-3">Upgrade</a></div></div>
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card text-center"><h3>Business</h3><div class="price">₹999</div><p class="text-secondary-custom small">5,000 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> Custom branding</li><li><i class="fas fa-check-circle"></i> Team access</li><li><i class="fas fa-check-circle"></i> Dedicated support</li></ul><a href="auth/register_simple.php" class="btn-glow w-100 mt-3">Upgrade</a></div></div>
            <div class="col-lg-2 col-md-4 col-sm-6"><div class="pricing-card text-center"><h3>Enterprise</h3><div class="price">₹1,999</div><p class="text-secondary-custom small">10,000 emails/month</p><ul class="feature-list"><li><i class="fas fa-check-circle"></i> Unlimited team seats</li><li><i class="fas fa-check-circle"></i> Custom domain</li><li><i class="fas fa-check-circle"></i> 24/7 phone support</li></ul><a href="auth/register_simple.php" class="btn-glow w-100 mt-3">Upgrade</a></div></div>
        </div>
    </div>
</section>

<!-- Comparison Section -->
<section id="compare" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-block">Compare</div>
            <h2 class="display-4 fw-bold mb-3">Why Choose <span class="gradient-text">AI Cold Mailer</span></h2>
        </div>
       <!-- Comparison Table Section -->
<section class="comparison-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="badge-glow">Why Choose Us</span>
            <h2>Compare <span class="gradient-text">AI Cold Mailer</span> with Competitors</h2>
            <p class="text-muted">See how we stack up against other cold email platforms</p>
        </div>

        <div class="comparison-wrapper">
            <div class="table-responsive">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>Feature</th>
                            <th class="text-center">AI Cold Mailer</th>
                            <th class="text-center">Instantly</th>
                            <th class="text-center">Lemlist</th>
                            <th class="text-center">Smartlead</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Pricing -->
                        <tr>
                            <td class="feature-name"><strong>Starting Price (Monthly)</strong></td>
                            <td class="text-center highlight">₹99 (~$1.03)</td>
                            <td class="text-center">$37</td>
                            <td class="text-center">$39</td>
                            <td class="text-center">$39</td>
                        </tr>
                        
                        <!-- Free Plan -->
                        <tr>
                            <td class="feature-name"><strong>Free Plan</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> 100 emails</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                        </tr>
                        
                        <!-- AI Personalization -->
                        <tr>
                            <td class="feature-name"><strong>AI Personalization</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Email Templates Library -->
                        <tr>
                            <td class="feature-name"><strong>Email Templates Library</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> 50+</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> Limited</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> Limited</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                        </tr>
                        
                        <!-- Resume Attachments -->
                        <tr>
                            <td class="feature-name"><strong>Resume/PDF Attachments</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i></td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i></td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i></td>
                        </tr>
                        
                        <!-- Indian Pricing (INR) -->
                        <tr>
                            <td class="feature-name"><strong>Indian Pricing (INR)</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> Yes</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i> No</td>
                        </tr>
                        
                        <!-- Open Tracking -->
                        <tr>
                            <td class="feature-name"><strong>Email Open Tracking</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Reply Tracking -->
                        <tr>
                            <td class="feature-name"><strong>Reply Tracking</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- A/B Testing -->
                        <tr>
                            <td class="feature-name"><strong>A/B Testing</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Bulk CSV Upload -->
                        <tr>
                            <td class="feature-name"><strong>Bulk CSV Upload</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Analytics Dashboard -->
                        <tr>
                            <td class="feature-name"><strong>Analytics Dashboard</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Email Warmup -->
                        <tr>
                            <td class="feature-name"><strong>Email Warmup</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> No Need (98% success delivered rate) </td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-times-circle times"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- Team Collaboration -->
                        <tr>
                            <td class="feature-name"><strong>Team Collaboration</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> Comming Soon</td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- API Access -->
                        <tr>
                            <td class="feature-name"><strong>API Access</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i> (Business+)</td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                        <!-- 24/7 Support -->
                        <tr>
                            <td class="feature-name"><strong>24/7 Customer Support</strong></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                            <td class="text-center"><i class="fas fa-check-circle check"></i></td>
                        </tr>
                        
                      
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Annual Savings Highlight -->
        <div class="savings-banner">
            <div class="savings-content">
                <i class="fas fa-tag"></i>
                <div>
                    <strong>Save up to 70% annually</strong>
                    <span>compared to other platforms</span>
                </div>
                <a href="#pricing" class="btn-savings">View Plans →</a>
            </div>
        </div>
    </div>
</section>

<style>
    /* Comparison Section Styles */
    .comparison-section {
        padding: 80px 0;
        background: rgba(2, 6, 23, 0.5);
    }
    
    .section-header {
        margin-bottom: 48px;
    }
    
    .badge-glow {
        display: inline-block;
        background: rgba(99, 102, 241, 0.15);
        border: 1px solid rgba(99, 102, 241, 0.3);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.8rem;
        margin-bottom: 16px;
    }
    
    .gradient-text {
        background: linear-gradient(135deg, #6366f1, #8b5cf6, #06b6d4);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .text-muted {
        color: #94a3b8 !important;
    }
    
    .comparison-wrapper {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        border-radius: 24px;
        border: 1px solid rgba(99, 102, 241, 0.15);
        overflow: hidden;
        margin-bottom: 24px;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .comparison-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .comparison-table th {
        padding: 20px 16px;
        text-align: center;
        font-weight: 700;
        font-size: 1rem;
        background: rgba(99, 102, 241, 0.05);
        border-bottom: 2px solid rgba(99, 102, 241, 0.2);
        color: white;
    }
    
    .comparison-table th:first-child {
        text-align: left;
        border-radius: 20px 0 0 0;
    }
    
    .comparison-table td {
        padding: 14px 16px;
        text-align: center;
        border-bottom: 1px solid rgba(99, 102, 241, 0.08);
        color: #cbd5e1;
        font-size: 0.9rem;
    }
    
    .comparison-table td:first-child {
        text-align: left;
        font-weight: 500;
    }
    
    .comparison-table tr:hover td {
        background: rgba(99, 102, 241, 0.03);
    }
    
    .feature-name {
        font-weight: 600 !important;
        color: white !important;
    }
    
    .highlight {
        color: #22c55e !important;
        font-weight: 700 !important;
    }
    
    .check {
        color: #22c55e;
        font-size: 1.2rem;
    }
    
    .times {
        color: #ef4444;
        font-size: 1.2rem;
    }
    
    /* Savings Banner */
    .savings-banner {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.1));
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 60px;
        padding: 16px 24px;
        margin-top: 24px;
    }
    
    .savings-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .savings-content i {
        font-size: 2rem;
        color: #f59e0b;
    }
    
    .savings-content strong {
        font-size: 1.1rem;
        color: white;
    }
    
    .savings-content span {
        color: #94a3b8;
        margin-left: 8px;
    }
    
    .btn-savings {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        padding: 8px 24px;
        border-radius: 40px;
        color: white;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .btn-savings:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .comparison-section {
            padding: 60px 0;
        }
        
        .comparison-table th,
        .comparison-table td {
            padding: 10px 12px;
            font-size: 0.75rem;
        }
        
        .check, .times {
            font-size: 0.9rem;
        }
        
        .savings-content {
            flex-direction: column;
            text-align: center;
        }
        
        .savings-content i {
            font-size: 1.5rem;
        }
        
        .savings-content strong {
            font-size: 0.9rem;
        }
        
        .savings-content span {
            display: block;
            margin-left: 0;
            margin-top: 4px;
        }
        
        .badge-glow {
            font-size: 0.7rem;
        }
    }
</style>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-block">Testimonials</div>
            <h2 class="display-4 fw-bold mb-3">Loved by <span class="gradient-text">1000+ Businesses</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="testimonial-card"><div class="mb-2"><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i></div><p>"Reply rates increased by 300% after switching. Best investment!"</p><div class="d-flex align-items-center gap-3 mt-3"><div class="testimonial-avatar">RS</div><div><h6 class="mb-0">Rahul Sharma</h6><small class="text-secondary-custom">Founder</small></div></div></div></div>
            <div class="col-md-4"><div class="testimonial-card"><div class="mb-2"><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i></div><p>"Finally an affordable platform that actually works. Highly recommend!"</p><div class="d-flex align-items-center gap-3 mt-3"><div class="testimonial-avatar">PM</div><div><h6 class="mb-0">Priya Mehta</h6><small class="text-secondary-custom">HR Manager</small></div></div></div></div>
            <div class="col-md-4"><div class="testimonial-card"><div class="mb-2"><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i></div><p>"The templates saved me hours of work. My open rates doubled!"</p><div class="d-flex align-items-center gap-3 mt-3"><div class="testimonial-avatar">AK</div><div><h6 class="mb-0">Amit Kumar</h6><small class="text-secondary-custom">Sales Director</small></div></div></div></div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-block">FAQ</div>
            <h2 class="display-4 fw-bold mb-3">Frequently Asked <span class="gradient-text">Questions</span></h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="faq-item"><div class="faq-question" onclick="toggleFAQ(this)">How does AI personalization work? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Our AI analyzes recipient data (name, company, industry) to craft personalized email content, increasing engagement rates by up to 300%.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFAQ(this)">Can I cancel anytime? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes, you can cancel your subscription anytime from your account settings. No hidden fees or long-term contracts.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFAQ(this)">Do you offer refunds? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes! We offer a 7-day money-back guarantee on all paid plans.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFAQ(this)">Is my data secure? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Absolutely! We use enterprise-grade encryption for all your data.</div></div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5">
    <div class="container">
        <div class="glass-card p-5 text-center">
            <h2 class="display-5 fw-bold mb-3">Ready to Get <span class="gradient-text">More Replies?</span></h2>
            <p class="lead text-secondary-custom mb-4">Join 1,000+ businesses already using AI Cold Mailer.</p>
            <a href="register.php" class="btn-glow px-5 py-3">Start Free Trial →</a>
            <p class="text-secondary-custom mt-3 small">No credit card required. Free plan included.</p>
        </div>
    </div>
</section>

<!-- Chatbot -->
<div class="chatbot-btn" onclick="toggleChatbot()">
    <i class="fas fa-comment-dots fa-2x"></i>
</div>
<div class="chatbot-modal" id="chatbotModal">
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0"><i class="fas fa-robot text-primary me-2"></i>AI Assistant</h5>
            <i class="fas fa-times" style="cursor: pointer;" onclick="toggleChatbot()"></i>
        </div>
        <p class="text-secondary-custom small mb-3">Hi! 👋 How can I help you?</p>
        <div class="d-flex gap-2 flex-wrap mb-3">
            <button class="btn-outline-glow btn-sm" onclick="chatResponse('Pricing')">Pricing</button>
            <button class="btn-outline-glow btn-sm" onclick="chatResponse('Features')">Features</button>
            <button class="btn-outline-glow btn-sm" onclick="chatResponse('Free trial')">Free trial</button>
        </div>
        <div id="chatResponse" class="p-3 glass-card" style="display: none; border-radius: 20px;"></div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4"><h4 class="fw-bold mb-3"><span class="gradient-text">AI</span> Cold Mailer</h4><p class="text-secondary-custom small">Smart cold email automation for businesses, freelancers, and agencies.</p></div>
            <div class="col-md-2 mb-4"><h6>Product</h6><ul class="list-unstyled"><li><a href="#features">Features</a></li><li><a href="#pricing">Pricing</a></li><li><a href="#compare">Compare</a></li></ul></div>
            <div class="col-md-2 mb-4"><h6>Company</h6><ul class="list-unstyled"><li><a href="#">About</a></li><li><a href="#">Blog</a></li><li><a href="#">Contact</a></li></ul></div>
            <div class="col-md-4 mb-4"><h6>Legal</h6><ul class="list-unstyled"><li><a href="#">Privacy Policy</a></li><li><a href="#">Terms of Service</a></li><li><a href="#">Refund Policy</a></li></ul></div>
        </div>
        <hr class="my-4" style="border-color: rgba(99,102,241,0.1);">
        <div class="text-center text-secondary-custom small">&copy; 2024 AI Cold Mailer. All rights reserved.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if(window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // FAQ Toggle
    function toggleFAQ(element) {
        const answer = element.nextElementSibling;
        const icon = element.querySelector('i');
        if(answer.style.display === 'none' || answer.style.display === '') {
            answer.style.display = 'block';
            icon.style.transform = 'rotate(180deg)';
        } else {
            answer.style.display = 'none';
            icon.style.transform = 'rotate(0deg)';
        }
    }
    
    // Chatbot
    function toggleChatbot() {
        const modal = document.getElementById('chatbotModal');
        if(modal.style.display === 'none' || modal.style.display === '') {
            modal.style.display = 'block';
        } else {
            modal.style.display = 'none';
        }
    }
    
    function chatResponse(topic) {
        const responseDiv = document.getElementById('chatResponse');
        const responses = {
            'Pricing': 'Our plans start at ₹99/month with a free tier (100 emails/month). All paid plans include AI personalization and tracking!',
            'Features': 'We offer AI personalization, smart analytics, A/B testing, 50+ templates, reply tracking, and more!',
            'Free trial': 'Yes! Start with our free plan or any paid plan comes with a 7-day money-back guarantee.'
        };
        responseDiv.innerHTML = '<p class="text-secondary-custom mb-0">' + (responses[topic] || 'Thanks! Our team will get back to you shortly.') + '</p>';
        responseDiv.style.display = 'block';
    }
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>
</body>
</html>