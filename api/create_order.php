<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $data['user_id'] ?? 0;
// 產生運單號
$tracking_no = 'SF' . date('Ymd') . rand(1000, 9999);

$stmt = $pdo->prepare("INSERT INTO orders 
    (tracking_no, user_id, sender_name, sender_phone, sender_address, 
     receiver_name, receiver_phone, receiver_address, item_desc) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->execute([
    $tracking_no,
    $user_id,
    $data['sender_name'],
    $data['sender_phone'],
    $data['sender_address'],
    $data['receiver_name'],
    $data['receiver_phone'],
    $data['receiver_address'],
    $data['item_desc']
]);

echo json_encode([
    'success' => true,
    'tracking_no' => $tracking_no,
    'message' => '運單建立成功'
]);
?>