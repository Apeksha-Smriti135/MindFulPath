<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindfulPath - Student Wellness Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, #f9f9ff 0%, #e0e7ff 100%);
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .hero h1 { font-size: 3.5rem; color: var(--primary-color); margin-bottom: 1rem; animation: fadeInUp 0.8s ease; }
        .hero p { font-size: 1.2rem; color: #666; max-width: 600px; margin-bottom: 2rem; line-height: 1.6; animation: fadeInUp 1s ease; }
        
        .cta-buttons { display: flex; gap: 20px; animation: fadeInUp 1.2s ease; }
        .btn-primary { padding: 15px 35px; background: var(--primary-color); color: white; border-radius: 50px; text-decoration: none; font-weight: bold; transition: transform 0.3s; }
        .btn-secondary { padding: 15px 35px; border: 2px solid var(--primary-color); color: var(--primary-color); border-radius: 50px; text-decoration: none; font-weight: bold; transition: transform 0.3s; }
        
        .btn-primary:hover, .btn-secondary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; padding: 60px 10%; background: white; }
        .feature-item { text-align: center; padding: 20px; }
        .feature-item i { font-size: 2rem; color: var(--primary-color); }
    </style>
</head>
<body style="display: block; background: white;">

    <!-- Background Bubbles -->
<div class="bubbles-container">
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
</div>


    <nav style="padding: 20px 10%; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="color: var(--primary-color); margin: 0;">🌿 MindfulPath</h2>
        <div>
            <a href="login.php" style="margin-right: 20px; color: var(--text-color); text-decoration: none;">Login</a>
            <a href="register.php" class="btn-primary" style="padding: 10px 25px;">Join Now</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Predict Burnout. <br>Prioritize Peace.</h1>
        <p>A data-driven wellness portal designed specifically for students. Track your habits, visualize your stress, and take control of your academic journey.</p>
        <div class="cta-buttons">
            <a href="register.php" class="btn-primary">Get Started Free</a>
            <a href="#features" class="btn-secondary">How it works</a>
        </div>
    </header>

    <section id="features" class="features">
        <div class="feature-item">
            <h3>📊 Smart Analytics</h3>
            <p>Our algorithm analyzes your sleep and study patterns to predict burnout before it happens.</p>
        </div>
        <div class="feature-item">
            <h3>🔒 Privacy First</h3>
            <p>Your data is encrypted and secure. We believe wellness data should belong to the student.</p>
        </div>
        <div class="feature-item">
            <h3>💡 Actionable Insights</h3>
            <p>Don't just track—improve. Get personalized resources based on your weekly trends.</p>
        </div>
    </section>

</body>
</html>
