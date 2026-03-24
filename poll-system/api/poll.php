<?php
// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    http_response_code(200);
    exit;
}

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../config/database.php';

$pdo->exec("USE poll_system");

try {
    $stmt = $pdo->query("SELECT * FROM polls ORDER BY created_at DESC LIMIT 1");
    $poll = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($poll) {
        echo json_encode($poll);
    } else {
        echo json_encode(['error' => 'No poll found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
?>