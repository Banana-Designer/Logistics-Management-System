<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$email = trim($_GET['email'] ?? '');
$type  = $_GET['type'] ?? '';
$no    = trim($_GET['no'] ?? '');
$isAdmin = ($email === 'admin@test.com');

if ($no) {
    if ($isAdmin) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE tracking_no = ?");
        $stmt->execute([$no]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE tracking_no = ? AND (sender_email = ? OR receiver_email = ?)");
        $stmt->execute([$no, $email, $email]);
    }
    echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

if ($isAdmin) {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
} elseif ($type === 'send') {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE sender_email = ? ORDER BY id DESC");
    $stmt->execute([$email]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE receiver_email = ? ORDER BY id DESC");
    $stmt->execute([$email]);
}
echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>