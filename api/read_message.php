<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND user_id = ?")
    ->execute([intval($data['id']), intval($data['user_id'])]);
echo json_encode(['success' => true]);
?>