<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$user_id = intval($data['user_id'] ?? 0);

$stmt = $pdo->prepare("INSERT INTO user_settings (user_id, sender_protection) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE sender_protection = ?");
$val = intval($data['sender_protection'] ?? 0);
$stmt->execute([$user_id, $val, $val]);
echo json_encode(['success' => true]);
?>