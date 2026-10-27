<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$name = trim($data['name'] ?? '');

if (!$email || !$password || !$name) {
    echo json_encode(['success' => false, 'message' => '請填寫完整資料']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");
    $stmt->execute([$email, $hashed, $name]);
    echo json_encode(['success' => true, 'message' => '註冊成功']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '此 Email 已被註冊']);
}
?>