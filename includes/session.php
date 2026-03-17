<?php
session_start();

// Function to check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php"); // Redirect to login if not logged in
        exit();
    }
}

// Function to logout
function logout() {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
