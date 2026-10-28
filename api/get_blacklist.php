<?php
header('Content-Type: application/json');
require_once '../config/db.php';
$user_id = intval($_GET['user_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM email_blacklist WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>