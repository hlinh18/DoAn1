<?php
session_start();
include 'connect_pdo.php';

$errors = [];
$old = [];

$id = $_POST['id'] ?? '';
$tensanpham = trim($_POST['tensanpham'] ?? '');
$gia = trim($_POST['gia'] ?? '');
$mota = trim($_POST['mota'] ?? '');
$loai_id = $_POST['loai_id'] ?? '';
$hinhanh = $_FILES['hinhanh'] ?? null;

$old = compact('id', 'tensanpham', 'gia', 'mota', 'loai_id');

// Kiểm tra ID hợp lệ
if (!$id || !is_numeric($id)) {
    $_SESSION['error'] = "ID sản phẩm không hợp lệ.";
    header('Location: danhsachsanpham.php');
    exit();
}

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
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM loai_hang WHERE id = :id");
    $stmt->execute(['id' => $loai_id]);
    if ($stmt->fetchColumn() == 0) {
        $errors['loai_id'] = 'Thể loại không hợp lệ.';
    }
}

// Kiểm tra nếu có hình ảnh mới thì kiểm tra định dạng
$filename = '';
if ($hinhanh && $hinhanh['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($hinhanh['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($hinhanh['type'], $allowedTypes)) {
            $errors['hinhanh'] = 'Chỉ chấp nhận file ảnh JPEG, PNG, GIF.';
        }
    } else {
        $errors['hinhanh'] = 'Lỗi upload hình ảnh.';
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: suasanpham.php?id=" . $id);
    exit();
}

// Nếu có upload hình ảnh mới
if ($hinhanh && $hinhanh['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir);

    $filename = time() . '_' . basename($hinhanh['name']);
    $uploadFile = $uploadDir . $filename;

    if (!move_uploaded_file($hinhanh['tmp_name'], $uploadFile)) {
        $_SESSION['error'] = "Lỗi khi lưu hình ảnh.";
        $_SESSION['old'] = $old;
        header("Location: suasanpham.php?id=" . $id);
        exit();
    }

    // Cập nhật có hình ảnh mới
    $sql = "UPDATE san_pham SET ten_san_pham = :tensanpham, gia = :gia, mo_ta = :mota, hinh_anh = :hinhanh, loai_id = :loai_id WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tensanpham' => $tensanpham,
        ':gia' => $gia,
        ':mota' => $mota,
        ':hinhanh' => $filename,
        ':loai_id' => $loai_id,
        ':id' => $id
    ]);
} else {
    // Không thay đổi hình ảnh
    $sql = "UPDATE san_pham SET ten_san_pham = :tensanpham, gia = :gia, mo_ta = :mota, loai_id = :loai_id WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tensanpham' => $tensanpham,
        ':gia' => $gia,
        ':mota' => $mota,
        ':loai_id' => $loai_id,
        ':id' => $id
    ]);
}

$_SESSION['success'] = "Cập nhật sản phẩm thành công!";
header('Location: danhsachsanpham.php');
exit();
