<?php
$host = 'localhost';
$dbname = 'logistics_db';
$username = 'root';
$password = '';          // XAMPP 預設是空，Laragon 通常也是空

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['success' => false, 'message' => '資料庫連線失敗']));
}
?>