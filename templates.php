<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));

// Save custom template
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_custom_template'])) {
    $template_name = mysqli_real_escape_string($conn, $_POST['template_name']);
    $template_category = mysqli_real_escape_string($conn, $_POST['template_category']);
    $template_content = mysqli_real_escape_string($conn, $_POST['template_content']);
    
    mysqli_query($conn, "INSERT INTO user_templates (user_id, name, category, content, created_at) 
                         VALUES ($user_id, '$template_name', '$template_category', '$template_content', NOW())");
    $custom_saved = true;
}

// Get user's saved templates
$user_templates = mysqli_query($conn, "SELECT * FROM user_templates WHERE user_id = $user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Templates | AI Cold Mailer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .template-card { background: rgba(18,25,45,0.85); border-radius: 16px; border: 1px solid rgba(59,130,246,0.2); transition: all 0.3s ease; height: 100%; }
        .template-card:hover { transform: translateY(-5px); border-color: #3b82f6; box-shadow: 0 10px 25px -5px rgba(59,130,246,0.2); }
        .template-preview { background: #0f172a; border-radius: 12px; padding: 15px; font-size: 0.8rem; color: #cbd5e1; max-height: 300px; overflow-y: auto; font-family: monospace; white-space: pre-wrap; word-break: break-word; line-height: 1.5; }
        .copy-btn { background: #3b82f6; border: none; transition: all 0.2s; }
        .copy-btn:hover { background: #2563eb; transform: scale(1.02); }
        .category-filter { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 25px; }
        .filter-btn { background: #1e293b; border: 1px solid #334155; color: #94a3b8; padding: 8px 20px; border-radius: 30px; transition: all 0.2s; cursor: pointer; }
        .filter-btn:hover, .filter-btn.active { background: #3b82f6; color: white; border-color: #3b82f6; }
        .badge-category { padding: 4px 10px; border-radius: 20px; font-size: 0.65rem; display: inline-block; margin-bottom: 10px; color: white; }
        .badge-category-job { background: #3b82f6; }
        .badge-category-outreach { background: #f59e0b; }
        .badge-category-followup { background: #22c55e; }
        .badge-category-freelance { background: #ec4899; }
        .badge-category-collab { background: #8b5cf6; }
        .badge-category-marketing { background: #06b6d4; }
        .badge-category-sales { background: #ef4444; }
        .custom-template-form { background: rgba(18,25,45,0.85); border-radius: 16px; padding: 20px; margin-top: 30px; border: 1px dashed rgba(59,130,246,0.5); }
        .show-more-btn { background: #1e293b; border: 1px solid #334155; color: #94a3b8; padding: 10px; border-radius: 12px; width: 100%; text-align: center; cursor: pointer; transition: all 0.2s; }
        .show-more-btn:hover { background: #3b82f6; color: white; }
        .template-item.hidden { display: none; }
        .preview-header { font-weight: bold; color: #3b82f6; margin-bottom: 8px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
        pre { white-space: pre-wrap; font-family: monospace; margin: 0; }
    </style>
</head>
<body>
<div class="app-wrapper">
    <?php include 'sidebar.php'; ?>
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
                        <h1 class="h2 mb-1"><i class="fas fa-file-alt text-primary me-2"></i>Email Templates Gallery</h1>
                        <p class="text-muted">Professional, ready-to-use email templates for cold outreach</p>
                    </div>
                    <div>
                        <span class="badge bg-primary me-2"><i class="fas fa-chart-line"></i> <?= ucfirst($user['plan'] ?? 'free') ?> Plan</span>
                        <span class="badge bg-secondary"><i class="fas fa-file"></i> 50+ Templates</span>
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="category-filter">
                    <button class="filter-btn active" data-category="all">All Templates</button>
                    <button class="filter-btn" data-category="job">Job Applications</button>
                    <button class="filter-btn" data-category="outreach">Business Outreach</button>
                    <button class="filter-btn" data-category="followup">Follow-ups</button>
                    <button class="filter-btn" data-category="freelance">Freelance</button>
                    <button class="filter-btn" data-category="collab">Partnership</button>
                    <button class="filter-btn" data-category="marketing">Marketing</button>
                    <button class="filter-btn" data-category="sales">Sales</button>
                    <button class="filter-btn" data-category="custom">My Templates</button>
                </div>

                <!-- Templates Grid -->
                <div class="row g-4" id="templatesContainer">
                    
                    <!-- ========== JOB APPLICATION TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="job">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-job"><i class="fas fa-briefcase me-1"></i> Job Application</span>
                            <h5 class="text-white mb-2">Frontend Developer - Cold Outreach</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Frontend Developer Opportunity at {company}</div>
                                <pre>Hi {name},

I hope this email finds you well.

I came across {company} and was truly impressed by your recent work in [industry/sector]. As a passionate Frontend Developer with 5+ years of experience, I believe I could add significant value to your team.

My expertise includes:
✓ React.js / Next.js - Building responsive, high-performance UIs
✓ Vue.js / Nuxt.js - Component architecture and state management
✓ Angular - Enterprise-grade applications
✓ Tailwind CSS / Bootstrap - Modern, pixel-perfect designs

I've successfully delivered 10+ production applications, with a focus on clean code and exceptional user experience.

Portfolio: {{portfolio}}
LinkedIn: {{linkedin}}
GitHub: [Your GitHub URL]

I've attached my resume for your review. I'd love to hop on a quick 15-minute call to discuss how I can contribute to {company}'s success.

Looking forward to hearing from you.

Best regards,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Frontend Developer Opportunity at {company}

Hi {name},

I hope this email finds you well.

I came across {company} and was truly impressed by your recent work in [industry/sector]. As a passionate Frontend Developer with 5+ years of experience, I believe I could add significant value to your team.

My expertise includes:
✓ React.js / Next.js - Building responsive, high-performance UIs
✓ Vue.js / Nuxt.js - Component architecture and state management
✓ Angular - Enterprise-grade applications
✓ Tailwind CSS / Bootstrap - Modern, pixel-perfect designs

I've successfully delivered 10+ production applications, with a focus on clean code and exceptional user experience.

Portfolio: {{portfolio}}
LinkedIn: {{linkedin}}
GitHub: [Your GitHub URL]

I've attached my resume for your review. I'd love to hop on a quick 15-minute call to discuss how I can contribute to {company}'s success.

Looking forward to hearing from you.

Best regards,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="job">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-job"><i class="fas fa-briefcase me-1"></i> Job Application</span>
                            <h5 class="text-white mb-2">Backend Developer - Technical Outreach</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Backend Engineer - {company} | Scalable Systems Expert</div>
                                <pre>Hi {name},

I've been following {company}'s growth in the [industry] space, and I'm excited about the work you're doing.

I'm a Backend Developer specializing in building scalable, high-performance systems. My technical stack includes:

Core Expertise:
🔹 PHP (Laravel, Symfony) - 4+ years
🔹 Python (Django, FastAPI) - 3+ years  
🔹 Node.js (Express, NestJS) - 3+ years
🔹 Database: MySQL, PostgreSQL, MongoDB
🔹 Cloud: AWS (EC2, S3, Lambda), Docker, Kubernetes

Recent Achievement: Optimized API response time by 60% at my current role, serving 100k+ daily requests.

Resume: attached
Portfolio: {{portfolio}}

I'd love to discuss how my experience aligns with {company}'s technical needs. Are you available for a quick chat this week?

Best regards,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Backend Engineer - {company} | Scalable Systems Expert

Hi {name},

I've been following {company}'s growth in the [industry] space, and I'm excited about the work you're doing.

I'm a Backend Developer specializing in building scalable, high-performance systems. My technical stack includes:

Core Expertise:
🔹 PHP (Laravel, Symfony) - 4+ years
🔹 Python (Django, FastAPI) - 3+ years  
🔹 Node.js (Express, NestJS) - 3+ years
🔹 Database: MySQL, PostgreSQL, MongoDB
🔹 Cloud: AWS (EC2, S3, Lambda), Docker, Kubernetes

Recent Achievement: Optimized API response time by 60% at my current role, serving 100k+ daily requests.

Resume: attached
Portfolio: {{portfolio}}

I'd love to discuss how my experience aligns with {company}'s technical needs. Are you available for a quick chat this week?

Best regards,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="job">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-job"><i class="fas fa-briefcase me-1"></i> Job Application</span>
                            <h5 class="text-white mb-2">Full Stack Developer - Complete Profile</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Full Stack Developer | React + Node.js Expert</div>
                                <pre>Hello {name},

I hope you're having a great week.

I'm reaching out because I believe my Full Stack development experience would be valuable to {company}. With 6+ years of hands-on experience, I've built applications from concept to deployment.

Tech Stack:
Frontend: React, Vue, Angular, TypeScript, Tailwind
Backend: Node.js, Express, PHP/Laravel, Python
Database: MongoDB, PostgreSQL, MySQL
DevOps: Docker, AWS, CI/CD pipelines

Key Achievements:
✨ Built an e-commerce platform handling 50k+ monthly transactions
✨ Reduced load time by 45% through code optimization
✨ Led a team of 4 developers on a major client project

Portfolio: {{portfolio}}
GitHub: [github.com/yourusername]
LinkedIn: {{linkedin}}

I've attached my resume. Would you be open to a brief conversation this week?

Best regards,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Full Stack Developer | React + Node.js Expert

Hello {name},

I hope you're having a great week.

I'm reaching out because I believe my Full Stack development experience would be valuable to {company}. With 6+ years of hands-on experience, I've built applications from concept to deployment.

Tech Stack:
Frontend: React, Vue, Angular, TypeScript, Tailwind
Backend: Node.js, Express, PHP/Laravel, Python
Database: MongoDB, PostgreSQL, MySQL
DevOps: Docker, AWS, CI/CD pipelines

Key Achievements:
✨ Built an e-commerce platform handling 50k+ monthly transactions
✨ Reduced load time by 45% through code optimization
✨ Led a team of 4 developers on a major client project

Portfolio: {{portfolio}}
GitHub: [github.com/yourusername]
LinkedIn: {{linkedin}}

I've attached my resume. Would you be open to a brief conversation this week?

Best regards,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== BUSINESS OUTREACH TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="outreach">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-outreach"><i class="fas fa-chart-line me-1"></i> Business Outreach</span>
                            <h5 class="text-white mb-2">SEO Agency - Website Audit Offer</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Free SEO Audit for {company} | Boost Your Rankings</div>
                                <pre>Hi {name},

I recently analyzed {company}'s website and noticed several opportunities to improve your search engine rankings.

Here's what I found:
📊 Current keywords ranking in positions 10-20 (potential for top 3)
🔧 Technical SEO issues affecting crawlability
📈 Competitor analysis showing gaps you can exploit

What we offer:
✓ Complete website SEO audit (free)
✓ Keyword research and strategy
✓ On-page optimization
✓ Quality backlink building
✓ Monthly performance reporting

Our clients typically see 2-3x increase in organic traffic within 90 days.

Would you be interested in a free, no-obligation SEO audit for {company}?

Best regards,
{{sender_name}}
{{company_name}}
Portfolio: {{portfolio}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Free SEO Audit for {company} | Boost Your Rankings

Hi {name},

I recently analyzed {company}'s website and noticed several opportunities to improve your search engine rankings.

Here's what I found:
📊 Current keywords ranking in positions 10-20 (potential for top 3)
🔧 Technical SEO issues affecting crawlability
📈 Competitor analysis showing gaps you can exploit

What we offer:
✓ Complete website SEO audit (free)
✓ Keyword research and strategy
✓ On-page optimization
✓ Quality backlink building
✓ Monthly performance reporting

Our clients typically see 2-3x increase in organic traffic within 90 days.

Would you be interested in a free, no-obligation SEO audit for {company}?

Best regards,
{{sender_name}}
{{company_name}}
Portfolio: {{portfolio}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="outreach">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-outreach"><i class="fas fa-chart-line me-1"></i> Business Outreach</span>
                            <h5 class="text-white mb-2">Web Design Agency - Modern Redesign</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Modern Website Redesign for {company}</div>
                                <pre>Hi {name},

I visited {company}'s website and believe a modern redesign could significantly improve your conversion rates.

Current issues I noticed:
⚠️ Slow loading time (3.5+ seconds)
⚠️ Not fully mobile-responsive
⚠️ Outdated design (hurts credibility)
⚠️ Poor call-to-action placement

Our design solutions:
✨ Fast-loading (under 2 seconds)
✨ Fully responsive across all devices
✨ Modern, professional design
✨ Optimized for conversions
✨ SEO-friendly structure

Portfolio: {{portfolio}}

We're offering a special 20% discount for first-time clients. Would you like to see some mockups tailored to {company}?

Best,
{{sender_name}}
{{company_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Modern Website Redesign for {company}

Hi {name},

I visited {company}'s website and believe a modern redesign could significantly improve your conversion rates.

Current issues I noticed:
⚠️ Slow loading time (3.5+ seconds)
⚠️ Not fully mobile-responsive
⚠️ Outdated design (hurts credibility)
⚠️ Poor call-to-action placement

Our design solutions:
✨ Fast-loading (under 2 seconds)
✨ Fully responsive across all devices
✨ Modern, professional design
✨ Optimized for conversions
✨ SEO-friendly structure

Portfolio: {{portfolio}}

We're offering a special 20% discount for first-time clients. Would you like to see some mockups tailored to {company}?

Best,
{{sender_name}}
{{company_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== FOLLOW-UP TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="followup">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-followup"><i class="fas fa-envelope-open-text me-1"></i> Follow-up</span>
                            <h5 class="text-white mb-2">Gentle Follow-up (3 days later)</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Following up | {company}</div>
                                <pre>Hi {name},

Just wanted to follow up on my previous email from a few days ago.

I understand you're busy, but I'd still love to discuss how {{offer}} could benefit {company}.

Would you have 10 minutes sometime next week for a quick chat?

If not, no worries - I'll check back in a week.

Best regards,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Following up | {company}

Hi {name},

Just wanted to follow up on my previous email from a few days ago.

I understand you're busy, but I'd still love to discuss how {{offer}} could benefit {company}.

Would you have 10 minutes sometime next week for a quick chat?

If not, no worries - I'll check back in a week.

Best regards,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="followup">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-followup"><i class="fas fa-envelope-open-text me-1"></i> Follow-up</span>
                            <h5 class="text-white mb-2">Value-Add Follow-up (with resource)</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Quick resource for {company}</div>
                                <pre>Hi {name},

I came across this resource and thought of {company}:

📚 [Link to relevant article/tool/case study]

I also wanted to circle back on my previous message about {{offer}}.

Even if now isn't the right time, I hope you find this useful.

Best regards,
{{sender_name}}

P.S. I'm always happy to share more resources relevant to [industry].</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Quick resource for {company}

Hi {name},

I came across this resource and thought of {company}:

📚 [Link to relevant article/tool/case study]

I also wanted to circle back on my previous message about {{offer}}.

Even if now isn't the right time, I hope you find this useful.

Best regards,
{{sender_name}}

P.S. I'm always happy to share more resources relevant to [industry].">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="followup">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-followup"><i class="fas fa-envelope-open-text me-1"></i> Follow-up</span>
                            <h5 class="text-white mb-2">Final Attempt (7-10 days)</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Last attempt to connect</div>
                                <pre>Hi {name},

I've reached out a couple of times about {{offer}}.

This will be my last email - I don't want to spam your inbox.

If you're interested, reply and let's chat. If not, I completely understand.

Wishing {company} all the best!

Best regards,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Last attempt to connect

Hi {name},

I've reached out a couple of times about {{offer}}.

This will be my last email - I don't want to spam your inbox.

If you're interested, reply and let's chat. If not, I completely understand.

Wishing {company} all the best!

Best regards,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== FREELANCE TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="freelance">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-freelance"><i class="fas fa-pen-fancy me-1"></i> Freelance</span>
                            <h5 class="text-white mb-2">Freelance Writer - Content Offer</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: High-quality content for {company}</div>
                                <pre>Hi {name},

I'm a professional freelance writer specializing in [your niche].

I've written for [Publications/Clients] and can help {company} with:

✍️ Blog posts that rank (SEO-optimized)
✍️ Website copy that converts
✍️ Email newsletters that engage
✍️ Case studies that sell

My writing process:
1. Deep research on your topic
2. Engaging, readable content
3. SEO optimization
4. Fast turnaround (2-3 days)
5. Unlimited revisions until you're happy

Samples: {{portfolio}}

I'm offering a free 500-word sample - no strings attached.

Would you like to give it a try?

Best,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: High-quality content for {company}

Hi {name},

I'm a professional freelance writer specializing in [your niche].

I've written for [Publications/Clients] and can help {company} with:

✍️ Blog posts that rank (SEO-optimized)
✍️ Website copy that converts
✍️ Email newsletters that engage
✍️ Case studies that sell

My writing process:
1. Deep research on your topic
2. Engaging, readable content
3. SEO optimization
4. Fast turnaround (2-3 days)
5. Unlimited revisions until you're happy

Samples: {{portfolio}}

I'm offering a free 500-word sample - no strings attached.

Would you like to give it a try?

Best,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 template-item" data-category="freelance">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-freelance"><i class="fas fa-pen-fancy me-1"></i> Freelance</span>
                            <h5 class="text-white mb-2">Freelance Graphic Designer</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Design solutions for {company}</div>
                                <pre>Hi {name},

I'm a freelance graphic designer with 5+ years of experience.

My services include:
🎨 Logo design & branding
🎨 Social media graphics
🎨 Marketing materials (flyers, brochures)
🎨 Presentation design
🎨 Website graphics

Portfolio: {{portfolio}}

What makes me different:
✓ Fast turnaround (24-48 hours)
✓ Unlimited revisions
✓ Affordable rates (starting at ₹1,000)
✓ 100% satisfaction guaranteed

First-time client discount: 20% off your first project.

Would you like to see some samples relevant to {company}?

Best,
{{sender_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Design solutions for {company}

Hi {name},

I'm a freelance graphic designer with 5+ years of experience.

My services include:
🎨 Logo design & branding
🎨 Social media graphics
🎨 Marketing materials (flyers, brochures)
🎨 Presentation design
🎨 Website graphics

Portfolio: {{portfolio}}

What makes me different:
✓ Fast turnaround (24-48 hours)
✓ Unlimited revisions
✓ Affordable rates (starting at ₹1,000)
✓ 100% satisfaction guaranteed

First-time client discount: 20% off your first project.

Would you like to see some samples relevant to {company}?

Best,
{{sender_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== PARTNERSHIP TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="collab">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-collab"><i class="fas fa-handshake me-1"></i> Partnership</span>
                            <h5 class="text-white mb-2">Strategic Partnership Proposal</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: Partnership opportunity with {company}</div>
                                <pre>Hi {name},

I've been following {company}'s work in the [industry] space, and I see a great opportunity for us to collaborate.

How we can help each other:
🤝 Cross-promotion to our combined audiences (50k+ reach)
🤝 Co-branded content (webinars, guides, case studies)
🤝 Referral partnership (mutual benefit)
🤝 Joint service offerings

What we bring to the table:
✓ [Your audience size/demographic]
✓ [Your expertise/services]
✓ [Your marketing channels]

I'd love to jump on a 15-minute call to explore how we can create a win-win partnership.

Would you be open to that?

Best,
{{sender_name}}
{{company_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: Partnership opportunity with {company}

Hi {name},

I've been following {company}'s work in the [industry] space, and I see a great opportunity for us to collaborate.

How we can help each other:
🤝 Cross-promotion to our combined audiences (50k+ reach)
🤝 Co-branded content (webinars, guides, case studies)
🤝 Referral partnership (mutual benefit)
🤝 Joint service offerings

What we bring to the table:
✓ [Your audience size/demographic]
✓ [Your expertise/services]
✓ [Your marketing channels]

I'd love to jump on a 15-minute call to explore how we can create a win-win partnership.

Would you be open to that?

Best,
{{sender_name}}
{{company_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== SALES TEMPLATES ========== -->
                    
                    <div class="col-md-6 col-lg-4 template-item" data-category="sales">
                        <div class="template-card p-3">
                            <span class="badge-category badge-category-sales"><i class="fas fa-chart-simple me-1"></i> Sales</span>
                            <h5 class="text-white mb-2">SaaS Product Demo Request</h5>
                            <div class="template-preview">
                                <div class="preview-header">📧 Subject: See how [Product] can help {company} grow</div>
                                <pre>Hi {name},

I noticed {company} could benefit from [product/service].

Here's how we help businesses like yours:
✅ [Benefit 1] - Save 10+ hours per week
✅ [Benefit 2] - Increase revenue by 30%
✅ [Benefit 3] - Improve customer satisfaction

Case study: Helped a similar company achieve 2x growth in 6 months.

I'd love to show you a personalized 15-minute demo of how this works for {company}.

When works for you?

Best,
{{sender_name}}
{{company_name}}</pre>
                            </div>
                            <button class="btn btn-primary copy-btn w-100 mt-3" data-template="Subject: See how [Product] can help {company} grow

Hi {name},

I noticed {company} could benefit from [product/service].

Here's how we help businesses like yours:
✅ [Benefit 1] - Save 10+ hours per week
✅ [Benefit 2] - Increase revenue by 30%
✅ [Benefit 3] - Improve customer satisfaction

Case study: Helped a similar company achieve 2x growth in 6 months.

I'd love to show you a personalized 15-minute demo of how this works for {company}.

When works for you?

Best,
{{sender_name}}
{{company_name}}">
                                <i class="fas fa-copy me-2"></i>Copy Template
                            </button>
                        </div>
                    </div>

                    <!-- ========== CUSTOM USER TEMPLATES ========== -->
                    
                    <?php if(mysqli_num_rows($user_templates) > 0): ?>
                        <?php while($custom = mysqli_fetch_assoc($user_templates)): ?>
                        <div class="col-md-6 col-lg-4 template-item" data-category="custom">
                            <div class="template-card p-3">
                                <span class="badge-category" style="background:#ec4899;"><i class="fas fa-star me-1"></i> My Template</span>
                                <h5 class="text-white mb-2"><?= htmlspecialchars($custom['name']) ?></h5>
                                <div class="template-tag" style="background:#334155; display:inline-block; padding:2px 8px; border-radius:12px; font-size:0.7rem; margin-bottom:8px;"><?= htmlspecialchars($custom['category']) ?></div>
                                <div class="template-preview mt-2"><?= nl2br(htmlspecialchars($custom['content'])) ?></div>
                                <button class="btn btn-primary copy-btn w-100 mt-3" data-template="<?= htmlspecialchars($custom['content']) ?>"><i class="fas fa-copy me-2"></i>Copy Template</button>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <!-- Show More Button -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="show-more-btn" id="showMoreBtn">
                            <i class="fas fa-chevron-down me-2"></i>Load More Templates
                        </div>
                    </div>
                </div>

                <!-- Custom Template Creator -->
                <div class="custom-template-form">
                    <h5 class="text-white mb-3"><i class="fas fa-plus-circle text-primary me-2"></i>Create Your Own Template</h5>
                    <?php if(isset($custom_saved)): ?>
                        <div class="alert alert-success mb-3">Template saved successfully!</div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="template_name" class="form-control bg-dark text-white" placeholder="Template Name" required>
                            </div>
                            <div class="col-md-4">
                                <select name="template_category" class="form-select bg-dark text-white" required>
                                    <option value="">Select Category</option>
                                    <option value="job">Job Application</option>
                                    <option value="outreach">Business Outreach</option>
                                    <option value="followup">Follow-up</option>
                                    <option value="freelance">Freelance</option>
                                    <option value="collab">Partnership</option>
                                    <option value="marketing">Marketing</option>
                                    <option value="sales">Sales</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <textarea name="template_content" rows="8" class="form-control bg-dark text-white" placeholder="Write your email template here...
&#10;Use placeholders:
&#10;{name} - Recipient's name
&#10;{company} - Recipient's company
&#10;{{offer}} - Your service/offer
&#10;{{sender_name}} - Your name
&#10;{{company_name}} - Your company name
&#10;{{portfolio}} - Your portfolio URL
&#10;{{linkedin}} - Your LinkedIn URL" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="save_custom_template" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Template</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Value Proposition -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="glass-card p-4 text-center">
                            <i class="fas fa-star-of-life fa-2x text-warning mb-2"></i>
                            <h5 class="text-white">Professional Templates at Your Fingertips</h5>
                            <p class="text-muted">Copy, customize, and send. New templates added weekly. Create your own custom templates!</p>
                            <div class="mt-3">
                                <span class="badge bg-secondary me-2">✓ Job Applications</span>
                                <span class="badge bg-secondary me-2">✓ Business Outreach</span>
                                <span class="badge bg-secondary me-2">✓ Follow-ups</span>
                                <span class="badge bg-secondary me-2">✓ Freelance</span>
                                <span class="badge bg-secondary me-2">✓ Partnership</span>
                                <span class="badge bg-secondary">✓ Sales</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Category filtering
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const category = btn.dataset.category;
            document.querySelectorAll('.template-item').forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Show more / Show less functionality
    let visibleCount = 9;
    const allItems = document.querySelectorAll('.template-item');
    const showMoreBtn = document.getElementById('showMoreBtn');

    function updateVisibility() {
        let visible = 0;
        allItems.forEach((item, index) => {
            if (item.style.display !== 'none') {
                visible++;
                if (visible <= visibleCount) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            }
        });
        if (visible <= visibleCount) {
            showMoreBtn.style.display = 'none';
        } else {
            showMoreBtn.style.display = 'block';
        }
    }

    updateVisibility();

    showMoreBtn.addEventListener('click', () => {
        visibleCount += 9;
        updateVisibility();
    });

    // Copy template functionality
    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const template = btn.dataset.template;
            try {
                await navigator.clipboard.writeText(template);
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
                setTimeout(() => { btn.innerHTML = originalText; }, 2000);
            } catch (err) {
                alert('Failed to copy. Please select and copy manually.');
            }
        });
    });

    // Mobile sidebar toggle
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
</body>
</html>