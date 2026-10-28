<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$user_id = intval($data['user_id'] ?? 0);
$email = trim($data['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
    exit;
}
try {
    $stmt = $pdo->prepare("INSERT INTO email_blacklist (user_id, email) VALUES (?, ?)");
    $stmt->execute([$user_id, $email]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '此電郵已在黑名單中']);
}
?>