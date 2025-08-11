<?php
try {
    $dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
    $username = "root";
    $password = "";

    $pdo = new PDO($dsn, $username, $password);

    // Thiết lập chế độ lỗi
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "Kết nối thành công!";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
?>
