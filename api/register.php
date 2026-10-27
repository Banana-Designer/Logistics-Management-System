<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

// 除錯用：把收到的資料記錄下來（之後可刪）
file_put_contents('debug_register.txt', print_r($data, true));

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$confirm  = $data['confirm'] ?? '';
$email    = trim($data['email'] ?? '');
$code     = trim($data['code'] ?? '');

if ($username === '' || $password === '' || $confirm === '' || $email === '' || $code === '') {
    echo json_encode(['success' => false, 'message' => '請填寫完整資料']);
    exit;
}

if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => '兩次輸入不相同']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
    exit;
}

// 檢查驗證碼是否正確且未過期
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW()");
$stmt->execute([$email, $code]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
    exit;
}

// 檢查帳戶名是否已被使用
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND email != ?");
$stmt->execute([$username, $email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => '此帳戶名已被使用']);
    exit;
}

// 更新為正式帳號
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET 
    username = ?, 
    password = ?, 
    name = ?, 
    is_verified = 1, 
    verify_code = NULL, 
    verify_expire = NULL 
    WHERE email = ?");
$stmt->execute([$username, $hashed, $username, $email]);

echo json_encode(['success' => true, 'message' => '註冊成功']);
?>