<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);

    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $confirm  = $data['confirm'] ?? '';
    $email    = trim($data['email'] ?? '');
    $code     = trim($data['code'] ?? '');

    if ($username === '' || $password === '' || $confirm === '' || $email === '' || $code === '') {
        echo json_encode(['success' => false, 'message' => '請填寫完整資料']);
        exit;
    }
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => '兩次輸入不相同']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => '電郵格式錯誤']);
        exit;
    }

    // 密碼強度
    if (strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[!@#$*_]/', $password) ||
        preg_match('/[^A-Za-z0-9!@#$*_]/', $password)) {
        echo json_encode(['success' => false, 'message' => "1. 8個字元或以上\n2. A-Z 至少一個\n3. a-z 至少一個\n4. 0-9 至少一個\n5. !, @, #, $, *, _ 至少一個（不可使用其他特殊符號）"]);
        exit;
    }

    // 驗證碼
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND verify_code = ? AND verify_expire > NOW()");
    $stmt->execute([$email, $code]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '驗證碼錯誤']);
        exit;
    }

    // 帳戶名重複
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND is_verified = 1");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '此帳戶名已被使用']);
        exit;
    }

    // 電郵重複
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '此電郵已被使用']);
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, is_verified = 1, verify_code = NULL, verify_expire = NULL WHERE email = ?");
    $stmt->execute([$username, $hashed, $email]);

    echo json_encode(['success' => true, 'message' => '註冊成功']);
    require_once 'send_message.php';
    
    // 取得剛完成的 user id
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $uid = $stmt->fetchColumn();
    sendMessage($pdo, $uid, 'service', '服務通知', '歡迎使用物流管理系統^_^！');

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '伺服器錯誤：' . $e->getMessage()]);
}
?>