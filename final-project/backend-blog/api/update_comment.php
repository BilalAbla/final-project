<?php
require_once __DIR__ . '/../connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Use PUT method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$cid = isset($input['comment_id']) ? (int)$input['comment_id'] : 0;
$content = isset($input['content']) ? trim($input['content']) : '';

if (!$cid || $content === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'comment_id and content required']);
    exit;
}

try {
    $stmt = $conn->prepare('UPDATE comments SET content = ? WHERE id = ?');
    $stmt->execute([$content, $cid]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Comment not found']);
        exit;
    }

    echo json_encode(['status' => 'ok', 'message' => 'Updated']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Update failed']);
}
?>
