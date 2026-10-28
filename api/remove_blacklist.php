<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("DELETE FROM email_blacklist WHERE id = ? AND user_id = ?");
$stmt->execute([intval($data['id']), intval($data['user_id'])]);
echo json_encode(['success' => true]);
?>