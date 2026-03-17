<?php
require_once '../config/db.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Get the last 7 entries for this user
    $stmt = $conn->prepare("SELECT burnout_score, created_at FROM assessments WHERE user_id = ? ORDER BY created_at ASC LIMIT 7");
    $stmt->execute([$user_id]);
    $results = $stmt->fetchAll();

    $labels = [];
    $scores = [];

    foreach ($results as $row) {
        // Format the date (e.g., "Mar 17")
        $labels[] = date("M d", strtotime($row['created_at']));
        $scores[] = (float)$row['burnout_score'];
    }

    // Output as JSON for JavaScript to fetch
    header('Content-Type: application/json');
    echo json_encode([
        'labels' => $labels,
        'scores' => $scores
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
