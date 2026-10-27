<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$tracking_no = $_GET['no'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE tracking_no = ?");
$stmt->execute([$tracking_no]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if ($order) {
    echo json_encode(['success' => true, 'order' => $order]);
} else {
    echo json_encode(['success' => false, 'message' => '查無此運單']);
}
?>