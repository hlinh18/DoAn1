<?php
session_start();
include 'connect_pdo.php';

$tieude = trim($_POST['tieude'] ?? '');
$noidung = trim($_POST['noidung'] ?? '');
$ngaydang = $_POST['ngaydang'] ?? '';
$hinhanh = $_FILES['hinhanh'] ?? null;

$errors = [];

// Validate tiêu đề
if ($tieude === '') {
    $errors['tieude'] = 'Vui lòng nhập tiêu đề.';
} elseif (mb_strlen($tieude) > 255) {
    $errors['tieude'] = 'Tiêu đề quá dài.';
}

// Validate nội dung
if ($noidung === '') {
    $errors['noidung'] = 'Vui lòng nhập nội dung.';
}

// Validate ngày đăng
if ($ngaydang === '') {
    $errors['ngaydang'] = 'Vui lòng chọn ngày đăng.';
}

// Validate hình ảnh
if ($hinhanh && $hinhanh['error'] == UPLOAD_ERR_NO_FILE) {
    $errors['hinhanh'] = 'Vui lòng chọn hình ảnh.';
} elseif ($hinhanh && $hinhanh['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($hinhanh['type'], $allowedTypes)) {
        $errors['hinhanh'] = 'Chỉ chấp nhận hình ảnh JPEG, PNG, GIF.';
    }
} else {
    $errors['hinhanh'] = 'Lỗi upload hình ảnh.';
}

// Nếu có lỗi, lưu vào session và quay về form
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: themtintuc.php'); // hoặc form thêm tin tức
    exit();
}

// Xử lý upload hình ảnh
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$filename = time() . '_' . basename($hinhanh['name']);
$uploadFile = $uploadDir . $filename;

if (!move_uploaded_file($hinhanh['tmp_name'], $uploadFile)) {
    $_SESSION['error'] = "Lỗi khi lưu hình ảnh.";
    $_SESSION['old'] = $_POST;
    header('Location: themtintuc.php');
    exit();
}

// Thêm tin tức vào CSDL
$stmt = $pdo->prepare("INSERT INTO tin_tuc (tieu_de, noi_dung, hinh_anh, ngay_dang) VALUES (:tieude, :noidung, :hinhanh, :ngaydang)");
$stmt->execute([
    ':tieude' => $tieude,
    ':noidung' => $noidung,
    ':hinhanh' => $filename,
    ':ngaydang' => $ngaydang
]);

$_SESSION['success'] = "Thêm tin tức thành công!";
header('Location: danhsachtintuc.php'); // bạn nên có trang hiển thị danh sách tin tức
exit();

