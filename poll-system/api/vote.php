<?php
// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    http_response_code(200);
    exit;
}

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../config/database.php';

$pdo->exec("USE poll_system");

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['poll_id']) || !isset($input['option'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing poll_id or option']);
    exit;
}

$poll_id = (int)$input['poll_id'];
$option = (int)$input['option'];
$ip = $_SERVER['REMOTE_ADDR'];

if ($option < 1 || $option > 4) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid option']);
    exit;
}

try {
    // Check if IP already voted
    $check = $pdo->prepare("SELECT id FROM votes WHERE poll_id = ? AND ip_address = ?");
    $check->execute([$poll_id, $ip]);
    if ($check->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'You have already voted']);
        exit;
    }

    // Insert vote
    $stmt = $pdo->prepare("INSERT INTO votes (poll_id, option_number, ip_address) VALUES (?, ?, ?)");
    $stmt->execute([$poll_id, $option, $ip]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>