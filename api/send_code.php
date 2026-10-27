<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$type  = $data['type'] ?? 'register';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
    exit;
}

$code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
$expire = date('Y-m-d H:i:s', strtotime('+48 hours'));

if ($type === 'register') {
    // 檢查是否已正式註冊
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '此電郵已被註冊']);
        exit;
    }

    // 先刪除舊的暫存資料
    $pdo->prepare("DELETE FROM users WHERE email = ? AND is_verified = 0")->execute([$email]);

    // 插入新的暫存資料
    $tempUser = 'temp_' . time();
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, name, verify_code, verify_expire, is_verified) 
                           VALUES (?, ?, '', '', ?, ?, 0)");
    $stmt->execute([$tempUser, $email, $code, $expire]);
} else {
    // 登入或重設密碼
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '此電郵尚未註冊']);
        exit;
    }
    $stmt = $pdo->prepare("UPDATE users SET verify_code = ?, verify_expire = ? WHERE email = ?");
    $stmt->execute([$code, $expire, $email]);
}

echo json_encode([
    'success' => true,
    'message' => '驗證碼已發送',
    'debug_code' => $code
]);
?>