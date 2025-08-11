<?php
session_start();

$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM loai_hang WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $_SESSION['success'] = "🗑️ Xóa loại hàng thành công!";
    } else {
        $_SESSION['error'] = "⚠️ Không xác định được loại hàng để xóa.";
    }

    header("Location: /danhsachloaihang.php");
    exit();

} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
