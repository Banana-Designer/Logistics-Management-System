<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$user_id = intval($_GET['user_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$user_id]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    // 預設
    $pdo->prepare("INSERT INTO user_settings (user_id) VALUES (?)")->execute([$user_id]);
    $settings = ['sender_protection' => 0, 'delivery_type' => 'home', 'pickup_point' => null];
}
echo json_encode(['success' => true, 'settings' => $settings]);
?>