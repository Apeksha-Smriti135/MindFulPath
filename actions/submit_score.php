<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['submit_assessment'])) {
    $user_id = $_SESSION['user_id'];
    $sleep = $_POST['sleep_hours'];
    $study = $_POST['study_hours'];
    $stress = $_POST['stress_level'];

    // Use our function to get the score
    $burnout_score = calculateBurnout($sleep, $study, $stress);

    try {
        $stmt = $conn->prepare("INSERT INTO assessments (user_id, sleep_hours, study_hours, stress_level, burnout_score) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $sleep, $study, $stress, $burnout_score]);

        // Redirect to dashboard to see the new trend
        header("Location: ../dashboard.php?status=success");
    } catch (PDOException $e) {
        die("Error saving assessment: " . $e->getMessage());
    }
}
?>
