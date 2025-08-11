<?php
session_start();
// Kết nối CSDL
$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lấy danh sách sản phẩm + tên loại
    $stmt = $pdo->query("SELECT sp.*, lh.ten_loai 
                         FROM san_pham sp 
                         LEFT JOIN loai_hang lh ON sp.loai_id = lh.id 
                         ORDER BY sp.id DESC");
    $sanPhams = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Danh Sách Sản Phẩm</title>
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

                    <h1 class="mt-4">Danh Sách Sản Phẩm</h1>
                    <a href="quanlysanpham.php" class="btn btn-success mb-3">+ Thêm Sản Phẩm</a>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên Sản Phẩm</th>
                                <th>Giá</th>
                                <th>Mô Tả</th>
                                <th>Hình Ảnh</th>
                                <th>Hãng </th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sanPhams as $index => $sp): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($sp['ten_san_pham']) ?></td>
                                    <td><?= number_format($sp['gia']) ?> VNĐ</td>
                                    <td>
                                    <?php
                                        $moTa = htmlspecialchars($sp['mo_ta']);
                                        if (mb_strlen($moTa) > 200) { 
                                            $moTaNgan = mb_substr($moTa, 0, 200) . '...';
                                            echo '<span class="short-text">' . $moTaNgan . '</span>';
                                            echo '<span class="full-text d-none">' . $moTa . '</span>';
                                            echo ' <a href="#" class="toggle-text">Xem thêm</a>';
                                        } else {
                                            echo $moTa;
                                        }
                                    ?>
                                </td>

                                    <td>
                                        <?php if (!empty($sp['hinh_anh'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($sp['hinh_anh']) ?>" width="80" alt="">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($sp['ten_loai'] ?? 'Không xác định') ?></td>
                                    <td>
                                        <a href="suasanpham.php?id=<?= $sp['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                        <a href="xoasanpham.php?id=<?= $sp['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</a>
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
    <script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".toggle-text").forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            let td = btn.closest("td");
            let shortText = td.querySelector(".short-text");
            let fullText = td.querySelector(".full-text");

            if (fullText.classList.contains("d-none")) {
                shortText.classList.add("d-none");
                fullText.classList.remove("d-none");
                btn.textContent = "Thu gọn";
            } else {
                fullText.classList.add("d-none");
                shortText.classList.remove("d-none");
                btn.textContent = "Xem thêm";
            }
        });
    });
});
</script>
</body>
</html>
