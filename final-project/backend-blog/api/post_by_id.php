<?php
require_once __DIR__ . '/../connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Use GET method']);
    exit;
}

$post_id = isset($_GET['post_id']) ? (int)$_GET['post_id'] : 0;
if (!$post_id) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'post_id required']);
    exit;
}

try {
    $stmt = $conn->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Post not found']);
        exit;
    }

    $cstmt = $conn->prepare('
        SELECT c.id, c.content, c.user_id, c.created_at, u.name as user_name
        FROM comments c
        JOIN users u ON u.id = c.user_id
        WHERE c.post_id = ?
        ORDER BY c.created_at DESC
        LIMIT 15
    ');
    $cstmt->execute([$post_id]);
    $comments = $cstmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'ok', 'post' => $post, 'comments' => $comments]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'DB error']);
}
?>
