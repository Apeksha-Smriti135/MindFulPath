<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Burnout Predictor</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Join the Portal</h2>
        
        <?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
            <p class="error-msg">That email is already registered.</p>
        <?php endif; ?>

        <form action="actions/auth_action.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="register">Create Account</button>
        </form>
        <p>Already a member? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
