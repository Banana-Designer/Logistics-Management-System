<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);

    $user_id   = intval($data['user_id'] ?? 0);
    $old_email = trim($data['old_email'] ?? '');
    $new_email = trim($data['new_email'] ?? '');
    $new_code  = trim($data['new_code'] ?? '');

    if (!$user_id || !$new_email || !$new_code) {
        echo json_encode(['success' => false, 'message' => '資料不完整']);
        exit;
    }

    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
        exit;
    }

    // 1. 檢查新電郵的驗證碼是否正確（針對暫存資料）
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW() AND is_verified = 0");
    $stmt->execute([$new_email, $new_code]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
        exit;
    }

    // 2. 檢查新電郵是否已被「正式用戶」使用
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1 AND id != ?");
    $stmt->execute([$new_email, $user_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '此電郵已被使用']);
        exit;
    }

    // 3. 先刪除新電郵的暫存資料（關鍵！避免唯一鍵衝突）
    $pdo->prepare("DELETE FROM users WHERE email = ? AND is_verified = 0")->execute([$new_email]);

    // 4. 再更新正式用戶的電郵
    $stmt = $pdo->prepare("UPDATE users SET email = ?, verify_code = NULL, verify_expire = NULL WHERE id = ?");
    $stmt->execute([$new_email, $user_id]);

    echo json_encode(['success' => true, 'message' => '電郵修改成功']);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>