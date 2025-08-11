<?php
session_start();
include 'connect_pdo.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'ID sản phẩm không hợp lệ.';
    header('Location: quanlysanpham.php');
    exit();
}

$id = (int)$_GET['id'];

// Lấy thông tin ảnh để xóa file ảnh cũ nếu có
$stmt = $pdo->prepare("SELECT hinh_anh FROM san_pham WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error'] = 'Sản phẩm không tồn tại.';
    header('Location: quanlysanpham.php');
    exit();
}

// Xóa ảnh sản phẩm
$filepath = 'uploads/' . $product['hinh_anh'];
if (file_exists($filepath)) {
    unlink($filepath);
}

// Xóa sản phẩm trong CSDL
$stmt = $pdo->prepare("DELETE FROM san_pham WHERE id = :id");
$stmt->execute([':id' => $id]);

$_SESSION['success'] = 'Xóa sản phẩm thành công.';
header('Location: danhsachsanpham.php');
exit();
?>
