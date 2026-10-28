<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $user_id = intval($_GET['user_id'] ?? 0);
    $stmt = $pdo->prepare("SELECT id, user_id, name, region1, region2, region3, address, area_code, phone, email, company, is_default, created_at 
                           FROM address_book 
                           WHERE user_id = ? 
                           ORDER BY is_default DESC, id DESC");
    $stmt->execute([$user_id]);
    echo json_encode(['success' => true, 'list' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>