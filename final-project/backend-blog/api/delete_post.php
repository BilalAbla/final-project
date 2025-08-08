<?php
require_once __DIR__ . '/../connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Use DELETE method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$post_id = isset($input['post_id']) ? (int)$input['post_id'] : 0;

if (!$post_id) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'post_id required']);
    exit;
}

try {
    // Delete comments first (in case no FK cascade)
    $c = $conn->prepare('DELETE FROM comments WHERE post_id = ?');
    $c->execute([$post_id]);

    // Delete post
    $p = $conn->prepare('DELETE FROM posts WHERE id = ?');
    $p->execute([$post_id]);

    if ($p->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Post not found']);
        exit;
    }

    echo json_encode(['status' => 'ok', 'message' => 'Post deleted']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Delete failed']);
}
?>
