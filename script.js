// ==============================================
// AI Cold Mailer - Main JavaScript
// ==============================================

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded');

    // ========== GLOBAL VARIABLES (set by PHP) ==========
    // Expects window.analyticsData to be defined in index.php
    // Example: window.analyticsData = { delivered: 10, failed: 2, opened: 5, total: 20, dailyData: [...] }
    // If not set, use empty defaults
    const analytics = window.analyticsData || {
        delivered: 0,
        failed: 0,
        opened: 0,
        total: 0,
        deliveredCount: 0,
        failedCount: 0,
        pendingCount: 0,
        openedCount: 0,
        replyCount: 0,
        dailyData: []
    };

    // ========== SIDEBAR NAVIGATION ==========
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.page-section');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');

    function switchSection(sectionId) {
        sections.forEach(section => section.classList.remove('active'));
        const target = document.getElementById(`${sectionId}-section`);
        if (target) target.classList.add('active');
        navLinks.forEach(link => link.classList.remove('active'));
        const activeLink = document.querySelector(`.nav-link[data-section="${sectionId}"]`);
        if (activeLink) activeLink.classList.add('active');
        if (window.innerWidth < 768 && sidebar) sidebar.classList.remove('open');
    }

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const sectionId = link.dataset.section;
            if (sectionId) switchSection(sectionId);
        });
    });

    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // ========== CHARTS INITIALIZATION ==========
    function initCharts() {
        // Dashboard charts
        const openRateCanvas = document.getElementById('openRateChart');
        if (openRateCanvas && typeof Chart !== 'undefined') {
            new Chart(openRateCanvas, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        label: 'Open Rate %',
                        data: [12, 19, 24, analytics.total ? Math.round((analytics.opened / analytics.total) * 100) : 0],
                        borderColor: '#3b82f6',
                        tension: 0.3,
                        fill: true,
                        backgroundColor: 'rgba(59,130,246,0.1)'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: true }
            });
        }

        const deliveryPie = document.getElementById('deliveryPieChart');
        if (deliveryPie && typeof Chart !== 'undefined') {
            new Chart(deliveryPie, {
                type: 'pie',
                data: {
                    labels: ['Delivered', 'Failed'],
                    datasets: [{ data: [analytics.delivered, analytics.failed], backgroundColor: ['#22c55e', '#ef4444'] }]
                }
            });
        }

        // Analytics charts (only if canvases exist and dailyData is available)
        const dailyTrend = document.getElementById('dailyTrendChart');
        if (dailyTrend && analytics.dailyData && analytics.dailyData.length > 0 && typeof Chart !== 'undefined') {
            const dailyData = analytics.dailyData;
            const dates = dailyData.map(d => d.date.slice(5));
            const sentData = dailyData.map(d => d.sent);
            const deliveredData = dailyData.map(d => d.delivered);
            const openedData = dailyData.map(d => d.opened);
            const repliedData = dailyData.map(d => d.replied);
            new Chart(dailyTrend, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        { label: 'Sent', data: sentData, borderColor: '#6c757d', fill: false, tension: 0.2 },
                        { label: 'Delivered', data: deliveredData, borderColor: '#22c55e', fill: false, tension: 0.2 },
                        { label: 'Opened', data: openedData, borderColor: '#3b82f6', fill: false, tension: 0.2 },
                        { label: 'Replied', data: repliedData, borderColor: '#eab308', fill: false, tension: 0.2 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom' } } }
            });
        }

        const deliveryStatus = document.getElementById('deliveryStatusChart');
        if (deliveryStatus && typeof Chart !== 'undefined') {
            new Chart(deliveryStatus, {
                type: 'pie',
                data: {
                    labels: ['Delivered', 'Failed', 'Pending'],
                    datasets: [{ data: [analytics.deliveredCount || 0, analytics.failedCount || 0, analytics.pendingCount || 0], backgroundColor: ['#22c55e', '#ef4444', '#f97316'] }]
                }
            });
        }

        const engagement = document.getElementById('engagementChart');
        if (engagement && typeof Chart !== 'undefined') {
            new Chart(engagement, {
                type: 'bar',
                data: {
                    labels: ['Opened', 'Replied'],
                    datasets: [{ label: 'Count', data: [analytics.openedCount || 0, analytics.replyCount || 0], backgroundColor: ['#3b82f6', '#eab308'] }]
                },
                options: { responsive: true, maintainAspectRatio: true }
            });
        }
    }

    // Call charts if Chart.js is loaded
    if (typeof Chart !== 'undefined') {
        initCharts();
    } else {
        console.warn('Chart.js not loaded – charts will not render');
    }

    // ========== CSV UPLOAD ==========
    const csvUpload = document.getElementById('csvUpload');
    if (csvUpload) {
        csvUpload.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                const lines = ev.target.result.split(/\r?\n/);
                let emails = [];
                lines.forEach(line => {
                    let email = line.split(',')[0].trim();
                    if (email.includes('@')) emails.push(email);
                });
                const emailsTextarea = document.getElementById('emailsTextarea');
                if (emailsTextarea) emailsTextarea.value = emails.join('\n');
            };
            reader.readAsText(file);
        });
    }

    // ========== SEND CAMPAIGN ==========
    const sendBtn = document.getElementById('sendCampaignBtn');
    if (sendBtn) {
        sendBtn.addEventListener('click', async function() {
            const emailsTextarea = document.getElementById('emailsTextarea');
            const emailTemplate = document.getElementById('emailTemplate');
            if (!emailsTextarea || !emailTemplate) {
                alert('Missing required fields');
                return;
            }
            const emails = emailsTextarea.value.trim();
            if (!emails) {
                alert('Please paste recipient emails');
                return;
            }
            const template = emailTemplate.value;
            if (!template) {
                alert('Email template is empty');
                return;
            }
            const subjectVar1 = document.getElementById('subjectVar1')?.value || '';
            const subjectVar2 = document.getElementById('subjectVar2')?.value || '';
            const subjectVar3 = document.getElementById('subjectVar3')?.value || '';
            const subjectVar4 = document.getElementById('subjectVar4')?.value || '';
            const resumeFile = document.getElementById('resumeFile')?.files[0];
            let resumeBase64 = '';
            if (resumeFile && resumeFile.type === 'application/pdf') {
                resumeBase64 = await new Promise(resolve => {
                    const reader = new FileReader();
                    reader.onload = e => resolve(e.target.result);
                    reader.readAsDataURL(resumeFile);
                });
            }
            const payload = {
                emails: emails,
                emailTemplate: template,
                subjectVar1: subjectVar1,
                subjectVar2: subjectVar2,
                subjectVar3: subjectVar3,
                subjectVar4: subjectVar4,
                resume_base64: resumeBase64
            };
            const logsDiv = document.getElementById('sendingLogs');
            if (logsDiv) {
                logsDiv.style.display = 'block';
                logsDiv.innerHTML = '<div class="text-info"><i class="fas fa-spinner fa-pulse"></i> Sending emails...</div>';
            }
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Sending...';
            try {
                const response = await fetch('send.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await response.text();
                if (logsDiv) logsDiv.innerHTML = result;
            } catch (err) {
                if (logsDiv) logsDiv.innerHTML = '<div class="text-danger">Error: ' + err.message + '</div>';
            } finally {
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Campaign';
                setTimeout(() => location.reload(), 4000);
            }
        });
    }

    // ========== PROFILE SAVE ==========
    const updateProfileBtn = document.getElementById('updateProfileBtn');
    if (updateProfileBtn) {
        updateProfileBtn.addEventListener('click', async () => {
            const profile = {
                email: document.getElementById('profileEmail')?.value || '',
                company_name: document.getElementById('profileCompanyName')?.value || '',
                offer: document.getElementById('profileOffer')?.value || '',
                description: document.getElementById('profileDescription')?.value || '',
                benefits: document.getElementById('profileBenefits')?.value || '',
                portfolio_url: document.getElementById('profilePortfolio')?.value || '',
                linkedin_url: document.getElementById('profileLinkedin')?.value || ''
            };
            try {
                const resp = await fetch('update_profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(profile)
                });
                const result = await resp.json();
                alert(result.success ? 'Profile saved!' : 'Error: ' + result.message);
                if (result.success) location.reload();
            } catch (err) {
                alert('Network error: ' + err.message);
            }
        });
    }

    // ========== CAMPAIGN SEARCH ==========
    const searchInput = document.getElementById('campaignSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#campaignsTable tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // ========== ANIMATE STAT COUNTERS ==========
    const statValues = document.querySelectorAll('.stat-value');
    statValues.forEach(el => {
        let target = parseInt(el.innerText);
        if (!isNaN(target)) {
            let current = 0;
            let step = Math.ceil(target / 40);
            let timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    el.innerText = target;
                    clearInterval(timer);
                } else {
                    el.innerText = current;
                }
            }, 20);
        }
    });

    console.log('Script initialization complete');
});

