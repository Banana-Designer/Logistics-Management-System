<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $data['user_id'] ?? 0;
$new_username = trim($data['new_username'] ?? '');

if (!$user_id || $new_username === '') {
    echo json_encode(['success' => false, 'message' => '資料不完整']);
    exit;
}

// 檢查是否已被使用
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
$stmt->execute([$new_username, $user_id]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => '此帳戶名已被使用']);
    exit;
}

$stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
$stmt->execute([$new_username, $user_id]);

echo json_encode(['success' => true, 'message' => '修改成功']);
?>