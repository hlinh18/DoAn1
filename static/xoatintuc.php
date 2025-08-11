<?php
session_start();
include 'connect_pdo.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Kiểm tra ID hợp lệ
if ($id <= 0) {
    $_SESSION['error'] = "ID không hợp lệ.";
    header('Location: danhsachtintuc.php');
    exit();
}

// Lấy thông tin hình ảnh cần xóa
$stmt = $pdo->prepare("SELECT hinh_anh FROM tin_tuc WHERE id = :id");
$stmt->execute([':id' => $id]);
$tintuc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tintuc) {
    $_SESSION['error'] = "Không tìm thấy tin tức.";
    header('Location: danhsachtintuc.php');
    exit();
}

// Xóa hình ảnh nếu có
if ($tintuc['hinh_anh']) {
    $filePath = 'uploads/' . $tintuc['hinh_anh'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// Xóa bản ghi tin tức
$stmt = $pdo->prepare("DELETE FROM tin_tuc WHERE id = :id");
$stmt->execute([':id' => $id]);

$_SESSION['success'] = "Xóa tin tức thành công.";
header('Location: danhsachtintuc.php');
exit();
