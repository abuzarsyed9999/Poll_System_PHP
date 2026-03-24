<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';

$poll_id = isset($_GET['poll_id']) ? (int)$_GET['poll_id'] : 0;

if (!$poll_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing poll_id']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM polls WHERE id = ?");
    $stmt->execute([$poll_id]);
    $poll = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$poll) {
        http_response_code(404);
        echo json_encode(['error' => 'Poll not found']);
        exit;
    }

    $votes = [];
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($poll["option$i"])) {
            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE poll_id = ? AND option_number = ?");
            $countStmt->execute([$poll_id, $i]);
            $votes[$i] = (int)$countStmt->fetchColumn();
        } else {
            $votes[$i] = 0;
        }
    }

    $options = [];
    $counts = [];
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($poll["option$i"])) {
            $options[] = $poll["option$i"];
            $counts[] = $votes[$i];
        }
    }

    $total = array_sum($counts);
    $percentages = $total > 0 ? array_map(function($c) use ($total) {
        return round(($c / $total) * 100, 1);
    }, $counts) : [];

    echo json_encode([
        'question' => $poll['question'],
        'options' => $options,
        'counts' => $counts,
        'percentages' => $percentages,
        'total_votes' => $total
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>