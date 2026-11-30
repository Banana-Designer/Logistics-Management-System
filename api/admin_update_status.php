<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';
require_once 'send_message.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = intval($data['id'] ?? 0);
$status = $data['status'] ?? '';

if (!in_array($status, ['運送中','派送中','已簽收','例外','取消'], true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

$stmt = $pdo->prepare("SELECT tracking_no, sender_email, receiver_email FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

$pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);

if ($order) {
    $content = $order['tracking_no'] . '變更狀態為' . $status;
    foreach ([$order['sender_email'], $order['receiver_email']] as $em) {
        $s = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
        $s->execute([$em]);
        $uid = $s->fetchColumn();
        if ($uid) sendMessage($pdo, $uid, 'order', '快件消息', $content);
    }
}
echo json_encode(['success' => true]);
?>