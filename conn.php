
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<?php
error_reporting(E_ALL & ~E_NOTICE);

// Timezone
date_default_timezone_set('Asia/Bangkok');

// Database Configuration
$serverName = "mysql";       // ชื่อ service ใน docker-compose
$userName = "app_user";
$userPassword = "app123";
$dbName = "my_database";
$dbPort = 3306;

// Connect Database
$conn = mysqli_connect(
    $serverName,
    $userName,
    $userPassword,
    $dbName,
    $dbPort
);

if (!$conn) {
    die("ไม่สามารถเชื่อมต่อฐานข้อมูลได้: " . mysqli_connect_error());
}

// UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Website Detail
$title_web = "เว็บไซต์จำหน่ายแก้ว Yeti";
$url_web = "http://localhost:8080/shop_yeti";
$contact_web = "ใส่ที่อยู่ติดต่อ";
?>
