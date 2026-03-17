<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Burnout Predictor</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Student Login</h2>
        
        <?php if(isset($_GET['error'])): ?>
            <p class="error-msg">Invalid email or password.</p>
        <?php endif; ?>

        <?php if(isset($_GET['signup'])): ?>
            <p class="success-msg">Account created! Please login.</p>
        <?php endif; ?>

        <form action="actions/auth_action.php" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Sign up here</a></p>
    </div>
</body>
</html>
