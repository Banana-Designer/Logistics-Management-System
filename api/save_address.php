<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = intval($data['user_id'] ?? 0);
    $id = intval($data['id'] ?? 0);

    if ($id > 0) {
        // 更新
        $stmt = $pdo->prepare("UPDATE address_book SET 
            name = ?, 
            region1 = ?, 
            region2 = ?, 
            region3 = ?, 
            address = ?, 
            area_code = ?, 
            phone = ?, 
            email = ?, 
            company = ? 
            WHERE id = ? AND user_id = ?");
        $stmt->execute([
            $data['name'],
            $data['region1'],
            $data['region2'],
            $data['region3'],
            $data['address'],
            $data['area_code'],
            $data['phone'],
            $data['email'],
            $data['company'],
            $id,
            $user_id
        ]);
    } else {
        // 新增
        $stmt = $pdo->prepare("INSERT INTO address_book 
            (user_id, name, region1, region2, region3, address, area_code, phone, email, company) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id,
            $data['name'],
            $data['region1'],
            $data['region2'],
            $data['region3'],
            $data['address'],
            $data['area_code'],
            $data['phone'],
            $data['email'],
            $data['company']
        ]);
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '伺服器錯誤：' . $e->getMessage()
    ]);
}
?>