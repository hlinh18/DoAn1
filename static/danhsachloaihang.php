<?php
session_start();
// Kết nối CSDL
$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lấy danh sách loại hàng
    $stmt = $pdo->query("SELECT * FROM loai_hang ORDER BY id DESC");
    $loaiHangs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Admin & Dashboard Template based on Bootstrap 5">
    <meta name="author" content="AdminKit">
    <meta name="keywords"
        content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, php, theme, front-end, ui kit, web">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />

    <link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.php" />

    <title>Danh Sách Loại Hàng</title>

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
                            <?= $_SESSION['success'];
                            unset($_SESSION['success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['error'];
                            unset($_SESSION['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <h1 class="mt-4">Danh Sách Loại Hàng</h1>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên Loại</th>
                                <th>Thao Tác</th> <!-- Mới thêm -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loaiHangs as $index => $loai): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($loai['ten_loai']) ?></td>
                                    <td>
                                        <!-- Nút xóa -->
                                        <a href="../app/xoaloaihang.php?id=<?= $loai['id'] ?>"
                                            onclick="return confirm('Bạn có chắc muốn xóa?')"
                                            class="btn btn-sm btn-danger">Xóa</a>

                                       <a href="sualoai.php?id=<?= $loai['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                            
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </main>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row text-muted">
                        <!-- Nội dung footer -->
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="../js/app.js"></script>
</body>

</html>