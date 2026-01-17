<?php
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Bật chế độ báo lỗi cho PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Không hiển thị lỗi kỹ thuật
    die("Hệ thống đang bảo trì, vui lòng quay lại sau");
}
