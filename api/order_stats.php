<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$email = trim($_GET['email'] ?? '');
$isAdmin = ($email === 'admin@test.com');

if ($isAdmin) {
    // 全站統計
    $total = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $shipping = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = '運送中'")->fetchColumn();
    $delivering = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = '派送中'")->fetchColumn();
    $done = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = '已簽收'")->fetchColumn();
    $express = $pdo->query("SELECT COUNT(*) FROM orders WHERE shipping_type = 'express'")->fetchColumn();
    $cold = $pdo->query("SELECT COUNT(*) FROM orders WHERE shipping_type = 'cold'")->fetchColumn();
} else {
    // 個人：自己寄出 + 自己收到
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE sender_email = ? OR receiver_email = ?");
    $stmt->execute([$email, $email]);
    $total = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE (sender_email = ? OR receiver_email = ?) AND status = '運送中'");
    $stmt->execute([$email, $email]);
    $shipping = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE (sender_email = ? OR receiver_email = ?) AND status = '派送中'");
    $stmt->execute([$email, $email]);
    $delivering = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE (sender_email = ? OR receiver_email = ?) AND status = '已簽收'");
    $stmt->execute([$email, $email]);
    $done = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE sender_email = ?");
    $stmt->execute([$email]);
    $sent = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE receiver_email = ?");
    $stmt->execute([$email]);
    $received = $stmt->fetchColumn();
}

$result = [
    'success' => true,
    'total' => intval($total),
    'shipping' => intval($shipping),
    'delivering' => intval($delivering),
    'done' => intval($done)
];

if ($isAdmin) {
    $result['express'] = intval($express);
    $result['cold'] = intval($cold);
} else {
    $result['sent'] = intval($sent);
    $result['received'] = intval($received);
}

echo json_encode($result);
?>