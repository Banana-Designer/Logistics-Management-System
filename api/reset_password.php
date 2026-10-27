<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

$email    = trim($data['email'] ?? '');
$code     = trim($data['code'] ?? '');
$password = $data['password'] ?? '';
$confirm  = $data['confirm'] ?? '';

if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => '兩次輸入不相同']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW()");
$stmt->execute([$email, $code]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ?, verify_code = NULL, verify_expire = NULL WHERE id = ?");
$stmt->execute([$hashed, $user['id']]);

echo json_encode(['success' => true, 'message' => '密碼重設成功']);
?>