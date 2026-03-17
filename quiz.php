<?php 
require_once 'includes/session.php';
checkLogin(); // Ensure user is logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vibe Check - Assessment</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Specific styles for the quiz sliders */
        .quiz-card { max-width: 500px; margin: 50px auto; padding: 30px; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .slider-label { display: flex; justify-content: space-between; font-weight: bold; margin-top: 20px; }
        input[type="range"] { width: 100%; margin: 15px 0; cursor: pointer; }
        .nav-links { margin-top: 20px; display: block; text-align: center; }
    </style>
</head>
<body>
    <div class="quiz-card">
        <h2>Weekly Vibe Check 🌿</h2>
        <p>Be honest with yourself. This data is private and used only for your wellness insights.</p>
        
        <form action="actions/submit_score.php" method="POST">
            
            <!-- Sleep Input -->
            <div class="form-group">
                <div class="slider-label">
                    <span>How many hours did you sleep?</span>
                    <span id="sleepVal">7h</span>
                </div>
                <input type="range" name="sleep_hours" min="0" max="15" step="0.5" value="7" 
                       oninput="document.getElementById('sleepVal').innerHTML = this.value + 'h'">
            </div>

            <!-- Study Input -->
            <div class="form-group">
                <div class="slider-label">
                    <span>Hours spent studying today?</span>
                    <span id="studyVal">4h</span>
                </div>
                <input type="range" name="study_hours" min="0" max="18" step="0.5" value="4" 
                       oninput="document.getElementById('studyVal').innerHTML = this.value + 'h'">
            </div>

            <!-- Stress Level (1-10) -->
            <div class="form-group">
                <div class="slider-label">
                    <span>Current Stress Level (1-10)</span>
                    <span id="stressVal">5</span>
                </div>
                <input type="range" name="stress_level" min="1" max="10" value="5" 
                       oninput="document.getElementById('stressVal').innerHTML = this.value">
                <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: #666;">
                    <span>Calm 😊</span>
                    <span>Burnt Out 😫</span>
                </div>
            </div>

            <button type="submit" name="submit_assessment" id="submitBtn" onclick="this.innerHTML='Analyzing your vibe...'; this.style.opacity='0.7';">
    Analyze My Vibe
</button>

        </form>
        
        <a href="dashboard.php" class="nav-links">← Back to Dashboard</a>
    </div>
</body>
</html>
