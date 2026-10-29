<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$user_id = intval($_GET['user_id'] ?? 0);
$type    = $_GET['type'] ?? '';
$unread  = isset($_GET['unread']);

if ($unread) {
    $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM messages WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'count' => intval($row['cnt'])]);
    exit;
}

if ($type) {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE user_id = ? AND type = ? ORDER BY id DESC");
    $stmt->execute([$user_id, $type]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$user_id]);
}
echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>