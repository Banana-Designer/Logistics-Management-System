<?php
// 不要直接被前端呼叫，給其他 PHP include 用
function sendMessage($pdo, $user_id, $type, $title, $content) {
    $stmt = $pdo->prepare("INSERT INTO messages (user_id, type, title, content) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $type, $title, $content]);
}
?>