<?php
session_start();
// Kết nối CSDL
$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lấy danh sách tin tức
    $stmt = $pdo->query("SELECT * FROM tin_tuc ORDER BY id DESC");
    $tinTucs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Danh Sách Tin Tức</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="wrapper">
        <?php include 'slibar.php'; ?>
        <div class="main">
            <main class="content">
                <div class="container-fluid p-0">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <h1 class="mt-4">Danh Sách Tin Tức</h1>
                    <a href="quanlytintuc.php" class="btn btn-success mb-3">+ Thêm Tin Tức</a>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tiêu Đề</th>
                                <th>Nội Dung</th>
                                <th>Hình Ảnh</th>
                                <th>Ngày Đăng</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tinTucs as $index => $tt): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($tt['tieu_de']) ?></td>
                                    <td><?= nl2br(htmlspecialchars(mb_strimwidth($tt['noi_dung'], 0, 100, "..."))) ?></td>
                                    <td>
                                        <?php if (!empty($tt['hinh_anh'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($tt['hinh_anh']) ?>" width="80" alt="">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($tt['ngay_dang']) ?></td>
                                    <td>
                                        <a href="suatintuc.php?id=<?= $tt['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                        <a href="xoatintuc.php?id=<?= $tt['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </main>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row text-muted">
                        <!-- Footer content -->
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
