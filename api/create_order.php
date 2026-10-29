<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = intval($data['user_id'] ?? 0);
    $tracking_no = 'SF' . date('Ymd') . rand(1000, 9999);

    $stmt = $pdo->prepare("INSERT INTO orders (
        tracking_no, user_id,
        sender_name, sender_phone, sender_address, sender_email, sender_area_code, sender_region, sender_company,
        receiver_name, receiver_phone, receiver_address, receiver_email, receiver_area_code, receiver_region, receiver_company,
        item_desc, shipping_type, is_fragile,
        sender_method, sender_time_slot, sender_point,
        receiver_method, receiver_time_slot, receiver_point,
        weight, total_fee
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $tracking_no, $user_id,
        $data['sender_name'], $data['sender_phone'], $data['sender_address'], $data['sender_email'],
        $data['sender_area_code'], $data['sender_region'], $data['sender_company'],
        $data['receiver_name'], $data['receiver_phone'], $data['receiver_address'], $data['receiver_email'],
        $data['receiver_area_code'], $data['receiver_region'], $data['receiver_company'],
        $data['item_desc'], $data['shipping_type'], intval($data['is_fragile']),
        $data['sender_method'], $data['sender_time_slot'], $data['sender_point'],
        $data['receiver_method'], $data['receiver_time_slot'], $data['receiver_point'],
        $data['weight'], $data['total_fee']
    ]);

    echo json_encode(['success' => true, 'tracking_no' => $tracking_no]);

    require_once 'send_message.php';

    // 寄件人
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$data['sender_email']]);
    $sender_id = $stmt->fetchColumn();
    if ($sender_id) {
        sendMessage($pdo, $sender_id, 'order', '快件消息',
            $tracking_no . '訂單已建立，訂單狀態為運送中');
    }

    // 收件人
    $stmt->execute([$data['receiver_email']]);
    $receiver_id = $stmt->fetchColumn();
    if ($receiver_id) {
        sendMessage($pdo, $receiver_id, 'order', '快件消息',
            '你有' . $tracking_no . '訂單，訂單狀態為運送中');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '伺服器錯誤：' . $e->getMessage()]);
}
?>