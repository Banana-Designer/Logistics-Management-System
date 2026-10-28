<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = trim($data['email'] ?? '');
    $type  = $data['type'] ?? 'register';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
        exit;
    }

    $code   = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $expire = date('Y-m-d H:i:s', strtotime('+48 hours'));

    if ($type === 'register') {
        // 檢查是否已被正式註冊
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => '此電郵已被使用']);
            exit;
        }

        // 先刪除舊的暫存資料
        $pdo->prepare("DELETE FROM users WHERE email = ? AND is_verified = 0")->execute([$email]);

        // 插入暫存資料（只放必要欄位）
        $tempUser = 'temp_' . time() . rand(100, 999);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, verify_code, verify_expire, is_verified) 
                               VALUES (?, ?, '', ?, ?, 0)");
        $stmt->execute([$tempUser, $email, $code, $expire]);

    } else {
        // login / reset：電郵必須已存在且已驗證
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

} catch (Exception $e) {
    // 確保任何錯誤都回傳 JSON，而不是 HTML
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>