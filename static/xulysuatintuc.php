<?php
session_start();
include 'connect_pdo.php';

$id = (int)($_POST['id'] ?? 0);
$tieude = trim($_POST['tieude'] ?? '');
$noidung = trim($_POST['noidung'] ?? '');
$ngaydang = $_POST['ngaydang'] ?? '';
$hinhanh = $_FILES['hinhanh'] ?? null;

$errors = [];

// Kiểm tra tồn tại tin tức
$stmt = $pdo->prepare("SELECT * FROM tin_tuc WHERE id = :id");
$stmt->execute([':id' => $id]);
$tintuc = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$tintuc) {
    $_SESSION['error'] = "Không tìm thấy tin tức cần sửa.";
    header('Location: danhsachtintuc.php');
    exit();
}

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

// Validate hình ảnh mới (nếu có)
$newImage = null;
if ($hinhanh && $hinhanh['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($hinhanh['type'], $allowedTypes)) {
        $errors['hinhanh'] = 'Chỉ chấp nhận hình ảnh JPEG, PNG, GIF.';
    } else {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $newImage = time() . '_' . basename($hinhanh['name']);
        $uploadFile = $uploadDir . $newImage;

        if (!move_uploaded_file($hinhanh['tmp_name'], $uploadFile)) {
            $errors['hinhanh'] = 'Lỗi khi upload hình ảnh.';
        }
    }
}

// Nếu có lỗi, quay về lại form sửa
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header("Location: suatintuc.php?id=" . $id);
    exit();
}

// Nếu có hình ảnh mới => xoá hình cũ
if ($newImage) {
    $oldPath = 'uploads/' . $tintuc['hinh_anh'];
    if (file_exists($oldPath)) {
        unlink($oldPath);
    }
} else {
    $newImage = $tintuc['hinh_anh']; // giữ lại hình cũ nếu không thay đổi
}

// Cập nhật tin tức vào DB
$stmt = $pdo->prepare("UPDATE tin_tuc SET tieu_de = :tieude, noi_dung = :noidung, hinh_anh = :hinhanh, ngay_dang = :ngaydang WHERE id = :id");
$stmt->execute([
    ':tieude' => $tieude,
    ':noidung' => $noidung,
    ':hinhanh' => $newImage,
    ':ngaydang' => $ngaydang,
    ':id' => $id
]);

$_SESSION['success'] = "Cập nhật tin tức thành công!";
header('Location: danhsachtintuc.php');
exit();
