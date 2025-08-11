<?php
session_start();

$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tenloai = trim($_POST['tenloai'] ?? '');

    $errors = [];

    if (empty($tenloai)) {
        $errors['tenloai'] = "Tên loại hàng không được để trống.";
    } elseif (mb_strlen($tenloai) > 50) {
        $errors['tenloai'] = "Tên loại hàng không được vượt quá 50 ký tự.";
    } else {
        // Kiểm tra trùng tên loại hàng
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM loai_hang WHERE ten_loai = :tenloai");
        $stmt_check->bindParam(':tenloai', $tenloai);
        $stmt_check->execute();
        if ($stmt_check->fetchColumn() > 0) {
            $errors['tenloai'] = "Tên loại hàng đã tồn tại.";
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['tenloai' => $tenloai];
        header("Location: ../quanlyloaihang.php");
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO loai_hang (ten_loai) VALUES (:tenloai)");
    $stmt->bindParam(':tenloai', $tenloai);
    $stmt->execute();

    $_SESSION['success'] = "Thêm loại hàng thành công!";
    header("Location: ../quanlyloaihang.php");
    exit();

} catch (PDOException $e) {
    $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
    header("Location: ../quanlyloaihang.php");
    exit();
}
