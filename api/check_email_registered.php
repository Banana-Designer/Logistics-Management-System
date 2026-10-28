<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => '收件人電郵未登記']);
}
?>