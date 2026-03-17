<?php 
require_once 'includes/session.php';
require_once 'includes/functions.php'; // For getBurnoutStatus
require_once 'config/db.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch the most recent score to show a "Status Card"
$stmt = $conn->prepare("SELECT burnout_score FROM assessments WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$latest = $stmt->fetch();
$score = $latest ? $latest['burnout_score'] : 0;
$status = getBurnoutStatus($score);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Burnout Predictor</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Load Chart.js from CDN -->
    <!-- Replace your current line with this one -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .dashboard-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; max-width: 1000px; margin: 40px auto; padding: 20px; }
        .status-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .chart-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .btn-action { display: inline-block; padding: 10px 20px; background: var(--primary-color); color: white; border-radius: 5px; text-decoration: none; margin-top: 15px; }
        .status-tag { font-weight: bold; padding: 5px 10px; border-radius: 4px; display: inline-block; margin-top: 10px; }
        .status-Healthy { background: #d4edda; color: #155724; }
        .status-At-Risk { background: #fff3cd; color: #856404; }
        .status-High-Burnout { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body style="display: block; height: auto; background: #f0f2f5;">

    <nav style="background: white; padding: 15px 40px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin:0; color: var(--primary-color);">🌿 MindfulPath</h3>
        <div>
            <span>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong></span>
            <a href="logout.php" style="margin-left: 20px; color: #e74c3c;">Logout</a>
        </div>
    </nav>

    <div class="dashboard-grid">
        <!-- Sidebar: Status & Actions -->
        <div class="status-card">
            <h3>Current Vibe</h3>
            <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary-color);"><?php echo round($score); ?>%</div>
            <span class="status-tag status-<?php echo str_replace(' ', '-', $status); ?>">
                <?php echo $status; ?>
            </span>
            <p style="font-size: 0.9rem; color: #666; margin-top: 15px;">Keep tracking daily to see your mental health trends.</p>
            <a href="quiz.php" class="btn-action">Take New Assessment</a>
        </div>

        <!-- Main: The Chart -->
        <div class="chart-card">
            <h3>Burnout Risk Trend</h3>
            <canvas id="burnoutChart"></canvas>
        </div>
    </div>

    <!-- Add this below your chart-card div -->
<div class="resource-section" style="grid-column: 1 / -1; margin-top: 30px;">
    <h3 style="color: var(--primary-color); margin-bottom: 20px;">Personalized Wellness Resources 🌿</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        
        <!-- Resource Card 1 -->
        <div class="status-card" style="text-align: left; animation-delay: 0.2s;">
            <h4>Better Sleep 🛌</h4>
            <p style="font-size: 0.85rem; color: #666;">Consistent sleep reduces burnout by 40%. Try the 10-3-2-1 rule tonight.</p>
            <a href="#" style="color: var(--primary-color); font-weight: bold;">Read Guide →</a>
        </div>

        <!-- Resource Card 2 -->
        <div class="status-card" style="text-align: left; animation-delay: 0.4s;">
            <h4>Study Techniques ⏱️</h4>
            <p style="font-size: 0.85rem; color: #666;">Use the Pomodoro Technique: 25 mins study, 5 mins break to stay fresh.</p>
            <a href="#" style="color: var(--primary-color); font-weight: bold;">View Timer →</a>
        </div>

        <!-- Resource Card 3 -->
        <div class="status-card" style="text-align: left; animation-delay: 0.6s;">
            <h4>Campus Support 📞</h4>
            <p style="font-size: 0.85rem; color: #666;">Feeling overwhelmed? Your campus counseling center is here to help.</p>
            <a href="#" style="color: var(--primary-color); font-weight: bold;">Book Appointment →</a>
        </div>

    </div>
</div>


    <!-- Inject our Chart Logic -->
    <script src="assets/js/charts.js"></script>
</body>
</html>
