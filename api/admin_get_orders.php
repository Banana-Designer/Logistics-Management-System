<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';
$stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>