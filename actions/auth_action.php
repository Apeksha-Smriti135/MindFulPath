<?php
require_once '../config/db.php';
session_start();

// --- REGISTRATION LOGIC ---
if (isset($_POST['register'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure hashing

    try {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $password]);
        
        // Redirect to login page after success
        header("Location: ../login.php?signup=success");
    } catch (PDOException $e) {
        // Handle duplicate email error
        header("Location: ../register.php?error=email_exists");
    }
}

// --- LOGIN LOGIC ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Password is correct! Start the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        
        header("Location: ../dashboard.php");
    } else {
        // Wrong credentials
        header("Location: ../index.php?error=invalid_login");
    }
}
?>
