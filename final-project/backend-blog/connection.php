<?php
header('Content-Type: application/json');

$DB_HOST = 'localhost';
$DB_NAME = 'blog_api';
$DB_USER = 'root';
$DB_PASS = ''; 

try {
    $conn = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>'db connection failed']);
    exit;
}
?>
