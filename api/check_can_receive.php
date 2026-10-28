<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $sender_email   = trim($data['sender_email'] ?? '');
    $receiver_email = trim($data['receiver_email'] ?? '');

    if (!$sender_email || !$receiver_email) {
        echo json_encode(['success' => false, 'message' => '資料不完整']);
        exit;
    }

    // 找出收件人
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$receiver_email]);
    $receiver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$receiver) {
        echo json_encode(['success' => false, 'message' => '收件人電郵未登記']);
        exit;
    }

    $receiver_id = $receiver['id'];

    // 1. 檢查收件人的黑名單（寄件人是否在收件人的黑名單中）
    $stmt = $pdo->prepare("SELECT id FROM email_blacklist WHERE user_id = ? AND email = ?");
    $stmt->execute([$receiver_id, $sender_email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '對方拒絕接收']);
        exit;
    }

    // 2. 檢查收件人是否開啟寄件保護
    $stmt = $pdo->prepare("SELECT sender_protection FROM user_settings WHERE user_id = ?");
    $stmt->execute([$receiver_id]);
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);

    $protectionOn = $settings && $settings['sender_protection'] == 1;

    if ($protectionOn) {
        // 寄件人的電郵必須存在於「收件人的地址簿」
        $stmt = $pdo->prepare("SELECT id FROM address_book WHERE user_id = ? AND email = ?");
        $stmt->execute([$receiver_id, $sender_email]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => '對方拒絕接收']);
            exit;
        }
    }

    // 通過所有檢查
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>