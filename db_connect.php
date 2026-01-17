<?php
// Thông tin kết nối database
$host = 'localhost';
$dbname = 'buoi2_php';
$username = 'root';
$password = '';

try {
    // Tạo kết nối PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
} catch(PDOException $e) {
    die("Hệ thống đang bảo trì, vui lòng quay lại sau");
}
