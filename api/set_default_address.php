<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$user_id = intval($data['user_id']);
$id = intval($data['id']);

// 先取消全部預設
$pdo->prepare("UPDATE address_book SET is_default=0 WHERE user_id=?")->execute([$user_id]);
// 設定新預設
$pdo->prepare("UPDATE address_book SET is_default=1 WHERE id=? AND user_id=?")->execute([$id, $user_id]);
echo json_encode(['success' => true]);
?>