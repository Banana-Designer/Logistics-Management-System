<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = intval($data['user_id'] ?? 0);

    $tracking_no = 'SF' . date('Ymd') . rand(1000, 9999);

    $stmt = $pdo->prepare("INSERT INTO orders 
        (tracking_no, user_id, 
         sender_name, sender_phone, sender_address, sender_email, sender_area_code, sender_region, sender_company,
         receiver_name, receiver_phone, receiver_address, receiver_email, receiver_area_code, receiver_region, receiver_company,
         item_desc) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $tracking_no, $user_id,
        $data['sender_name'], $data['sender_phone'], $data['sender_address'], $data['sender_email'],
        $data['sender_area_code'], $data['sender_region'], $data['sender_company'],
        $data['receiver_name'], $data['receiver_phone'], $data['receiver_address'], $data['receiver_email'],
        $data['receiver_area_code'], $data['receiver_region'], $data['receiver_company'],
        $data['item_desc']
    ]);

    echo json_encode([
        'success' => true,
        'tracking_no' => $tracking_no,
        'message' => '運單建立成功'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>