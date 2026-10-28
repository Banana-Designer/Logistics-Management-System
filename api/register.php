<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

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

// 密碼強度檢查
function checkPasswordStrength($password) {
    if (strlen($password) < 8) return false;
    if (!preg_match('/[A-Z]/', $password)) return false;
    if (!preg_match('/[a-z]/', $password)) return false;
    if (!preg_match('/[0-9]/', $password)) return false;
    if (!preg_match('/[!@#$*_]/', $password)) return false;
    if (!preg_match('/^[A-Za-z0-9!@#$*_]+$/', $password)) return false;
    return true;
}

if (!checkPasswordStrength($password)) {
    echo json_encode([
        'success' => false,
        'message' => "1. 8個字元或以上\n2. A-Z 至少一個\n3. a-z 至少一個\n4. 0-9 至少一個\n5. !, @, #, $, *, _ 至少一個"
    ]);
    exit;
}

// 檢查驗證碼
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW()");
$stmt->execute([$email, $code]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
    exit;
}

// 檢查帳戶名是否已被使用
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND is_verified = 1");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => '此帳戶名已被使用']);
    exit;
}

// 檢查電郵是否已被正式註冊
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => '此電郵已被使用']);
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