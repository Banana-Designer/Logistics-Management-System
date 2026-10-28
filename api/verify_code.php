<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$code  = trim($data['code'] ?? '');

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW()");
$stmt->execute([$email, $code]);

if ($stmt->fetch()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
}
?>