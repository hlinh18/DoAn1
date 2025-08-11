<?php
session_start();
include 'connect_pdo.php';

$errors = [];
$old = [];

$tensanpham = trim($_POST['tensanpham'] ?? '');
$gia = trim($_POST['gia'] ?? '');
$mota = trim($_POST['mota'] ?? '');
$loai_id = $_POST['loai_id'] ?? '';
$hinhanh = $_FILES['hinhanh'] ?? null;

$old = compact('tensanpham', 'gia', 'mota', 'loai_id');

// Validate tên sản phẩm
if ($tensanpham === '') {
    $errors['tensanpham'] = 'Vui lòng nhập tên sản phẩm.';
} elseif (mb_strlen($tensanpham) > 255) {
    $errors['tensanpham'] = 'Tên sản phẩm quá dài.';
}

// Validate giá
if ($gia === '') {
    $errors['gia'] = 'Vui lòng nhập giá.';
} elseif (!is_numeric($gia) || $gia <= 0) {
    $errors['gia'] = 'Giá phải là số lớn hơn 0.';
}

// Validate mô tả
if ($mota === '') {
    $errors['mota'] = 'Vui lòng nhập mô tả.';
}

// Validate thể loại
if ($loai_id === '') {
    $errors['loai_id'] = 'Vui lòng chọn thể loại.';
} else {
    // Kiểm tra thể loại có tồn tại không
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM loai_hang WHERE id = :id");
    $stmt->execute(['id' => $loai_id]);
    if ($stmt->fetchColumn() == 0) {
        $errors['loai_id'] = 'Thể loại không hợp lệ.';
    }
}

// Validate hình ảnh
if ($hinhanh && $hinhanh['error'] == UPLOAD_ERR_NO_FILE) {
    $errors['hinhanh'] = 'Vui lòng chọn hình ảnh.';
} elseif ($hinhanh && $hinhanh['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($hinhanh['type'], $allowedTypes)) {
        $errors['hinhanh'] = 'Chỉ chấp nhận file ảnh JPEG, PNG, GIF.';
    }
} else {
    $errors['hinhanh'] = 'Lỗi upload hình ảnh.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: quanlysanpham.php'); // sửa lại đường dẫn form nếu cần
    exit();
}

// Xử lý upload ảnh
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir);

$filename = time() . '_' . basename($hinhanh['name']);
$uploadFile = $uploadDir . $filename;

if (!move_uploaded_file($hinhanh['tmp_name'], $uploadFile)) {
    $_SESSION['error'] = "Lỗi khi lưu hình ảnh.";
    $_SESSION['old'] = $old;
    header('Location: quanlysanpham.php');
    exit();
}

// Thêm sản phẩm vào CSDL
$stmt = $pdo->prepare("INSERT INTO san_pham (ten_san_pham, gia, mo_ta, hinh_anh, loai_id) 
VALUES (:tensanpham, :gia, :mota, :hinhanh, :loai_id)");

$stmt->execute([
    ':tensanpham' => $tensanpham,
    ':gia' => $gia,
    ':mota' => $mota,
    ':hinhanh' => $filename,
    ':loai_id' => $loai_id
]);

$_SESSION['success'] = "Thêm sản phẩm thành công!";
header('Location: danhsachsanpham.php');
exit();
