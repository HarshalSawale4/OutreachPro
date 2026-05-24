<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'db.php';

$user_id = $_SESSION['user_id'];

// Get A/B test results from last 7 days
$results = mysqli_query($conn, "SELECT 
    DATE(created_at) as test_date,
    COUNT(CASE WHEN variant='A' THEN 1 END) as a_sent,
    COUNT(CASE WHEN variant='B' THEN 1 END) as b_sent,
    SUM(CASE WHEN variant='A' AND opened=1 THEN 1 ELSE 0 END) as a_opens,
    SUM(CASE WHEN variant='B' AND opened=1 THEN 1 ELSE 0 END) as b_opens,
    SUM(CASE WHEN variant='A' AND replied=1 THEN 1 ELSE 0 END) as a_replies,
    SUM(CASE WHEN variant='B' AND replied=1 THEN 1 ELSE 0 END) as b_replies
    FROM mail_logs 
    WHERE user_id = $user_id AND variant IS NOT NULL 
    GROUP BY DATE(created_at) 
    ORDER BY test_date DESC 
    LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
    <title>A/B Test Results | AI Cold Mailer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark text-white">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-flask text-primary me-2"></i>A/B Test Results</h1>
        <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
    
    <?php if(mysqli_num_rows($results) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($results)): 
            $a_open_rate = $row['a_sent'] > 0 ? round(($row['a_opens'] / $row['a_sent']) * 100, 1) : 0;
            $b_open_rate = $row['b_sent'] > 0 ? round(($row['b_opens'] / $row['b_sent']) * 100, 1) : 0;
            $a_reply_rate = $row['a_sent'] > 0 ? round(($row['a_replies'] / $row['a_sent']) * 100, 1) : 0;
            $b_reply_rate = $row['b_sent'] > 0 ? round(($row['b_replies'] / $row['b_sent']) * 100, 1) : 0;
            $winner_open = $a_open_rate > $b_open_rate ? 'A' : ($b_open_rate > $a_open_rate ? 'B' : 'Tie');
            $winner_reply = $a_reply_rate > $b_reply_rate ? 'A' : ($b_reply_rate > $a_reply_rate ? 'B' : 'Tie');
        ?>
            <div class="card bg-dark border-secondary mb-4">
                <div class="card-header bg-dark border-secondary">
                    <strong>Test Date: <?= $row['test_date'] ?></strong>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background: rgba(59,130,246,0.1);">
                                <h4 class="text-primary">🔵 Variant A</h4>
                                <p>Sent: <?= $row['a_sent'] ?> | Opens: <?= $row['a_opens'] ?> | <strong>Open Rate: <?= $a_open_rate ?>%</strong></p>
                                <div class="progress mb-2"><div class="progress-bar bg-primary" style="width: <?= $a_open_rate ?>%"></div></div>
                                <p>Replies: <?= $row['a_replies'] ?> | Reply Rate: <?= $a_reply_rate ?>%</p>
                                <div class="progress"><div class="progress-bar bg-info" style="width: <?= $a_reply_rate ?>%"></div></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background: rgba(34,197,94,0.1);">
                                <h4 class="text-success">🟢 Variant B</h4>
                                <p>Sent: <?= $row['b_sent'] ?> | Opens: <?= $row['b_opens'] ?> | <strong>Open Rate: <?= $b_open_rate ?>%</strong></p>
                                <div class="progress mb-2"><div class="progress-bar bg-success" style="width: <?= $b_open_rate ?>%"></div></div>
                                <p>Replies: <?= $row['b_replies'] ?> | Reply Rate: <?= $b_reply_rate ?>%</p>
                                <div class="progress"><div class="progress-bar bg-info" style="width: <?= $b_reply_rate ?>%"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <?php if($winner_open != 'Tie'): ?>
                                <span class="badge bg-success p-2">🏆 Winner by Open Rate: Variant <?= $winner_open ?> (<?= $winner_open == 'A' ? $a_open_rate : $b_open_rate ?>% vs <?= $winner_open == 'A' ? $b_open_rate : $a_open_rate ?>%)</span>
                            <?php else: ?>
                                <span class="badge bg-warning p-2">📊 Tie on Open Rate (<?= $a_open_rate ?>% vs <?= $b_open_rate ?>%)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No A/B tests found. Run an A/B test campaign to see results here.</div>
    <?php endif; ?>
    
    <div class="alert alert-secondary mt-3">
        <i class="fas fa-lightbulb me-2"></i>
        <strong>Pro Tips:</strong>
        <ul class="mb-0 mt-2">
            <li>Test only ONE variable at a time (subject line OR body, not both)</li>
            <li>Wait at least 24 hours for statistically significant results</li>
            <li>Minimum 50 recipients per variant for reliable data</li>
            <li>Use winning variants as your new baseline for future campaigns</li>
        </ul>
    </div>
</div>
</body>
</html>