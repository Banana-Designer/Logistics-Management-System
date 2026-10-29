<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';
require_once 'send_message.php';

$user_id = intval($_GET['user_id'] ?? 0);
$current = trim(@file_get_contents('../version.txt') ?: 'V0.2.0');

// 用一個簡單標記檔記住上次通知的版本（全站共用）
$flagFile = '../last_notified_version.txt';
$last = trim(@file_get_contents($flagFile) ?: '');

if ($last && $last !== $current && $user_id) {
    // 只在版本真的變了時，給當前登入用戶發一次（簡化處理）
    $stmt = $pdo->prepare("SELECT id FROM messages WHERE user_id = ? AND content LIKE ?");
    $stmt->execute([$user_id, '%' . $current . '%']);
    if (!$stmt->fetch()) {
        sendMessage($pdo, $user_id, 'service', '服務通知',
            '版本已由' . $last . '更新成' . $current);
    }
}
// 更新標記
file_put_contents($flagFile, $current);
echo json_encode(['success' => true, 'version' => $current]);
?>