<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$type = $data['type'] ?? 'password'; // password 或 code

if ($type === 'password') {
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_verified = 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'name' => $user['username']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => '帳號或密碼錯誤']);
    }
} else {
    // 驗證碼登入
    $email = trim($data['email'] ?? '');
    $code  = trim($data['code'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW() AND is_verified = 1");
    $stmt->execute([$email, $code]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 清除驗證碼
        $pdo->prepare("UPDATE users SET verify_code = NULL, verify_expire = NULL WHERE id = ?")->execute([$user['id']]);

        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'name' => $user['username']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
    }
}
?>