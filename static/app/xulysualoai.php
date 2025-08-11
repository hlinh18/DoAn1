<?php
session_start();

$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_POST['id'] ?? '';
    $tenloai = $_POST['tenloai'] ?? '';

    if (!empty($id) && !empty($tenloai)) {
        $stmt = $pdo->prepare("UPDATE loai_hang SET ten_loai = :tenloai WHERE id = :id");
        $stmt->bindParam(':tenloai', $tenloai);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $_SESSION['success'] = "✏️ Cập nhật loại hàng thành công!";
    } else {
        $_SESSION['error'] = "⚠️ Không được để trống.";
    }

    header("Location: /danhsachloaihang.php");
    exit();

} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
