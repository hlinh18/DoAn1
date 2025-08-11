<?php
include_once '../connect_pdo.php';
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: pages-login.php");
    exit;
}

$user_name = $_SESSION['user_name'];

// Lấy danh sách loại hàng
$loaiStmt = $pdo->query("SELECT * FROM loai_hang");
$loaiHangs = $loaiStmt->fetchAll(PDO::FETCH_ASSOC);

// Thiết lập phân trang
$limit = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Xử lý lọc loại và tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$loai_id = isset($_GET['loai']) && is_numeric($_GET['loai']) ? (int)$_GET['loai'] : null;

$sql = "SELECT * FROM san_pham WHERE 1";
$countSql = "SELECT COUNT(*) FROM san_pham WHERE 1";
$params = [];
$countParams = [];

// Thêm điều kiện tìm kiếm
if ($search !== '') {
    $sql .= " AND ten_san_pham LIKE :search";
    $countSql .= " AND ten_san_pham LIKE :search";
    $params[':search'] = $countParams[':search'] = "%$search%";
}

// Thêm điều kiện loại sản phẩm
if ($loai_id) {
    $sql .= " AND loai_id = :loai_id";
    $countSql .= " AND loai_id = :loai_id";
    $params[':loai_id'] = $countParams[':loai_id'] = $loai_id;
}

// Sắp xếp & phân trang
$sql .= " ORDER BY id DESC LIMIT :start, :limit";
$params[':start'] = $start;
$params[':limit'] = $limit;

// Lấy sản phẩm
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, in_array($key, [':start', ':limit']) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->execute();

// Đếm tổng số dòng
$countStmt = $pdo->prepare($countSql);
foreach ($countParams as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}
$countStmt->execute();
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>EShopper - Bootstrap Shop Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
   
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <!-- Navbar Start -->
<div class="container-fluid mb-5">
    <div class="row border-top px-xl-5">
        <!-- Danh mục bên trái -->
        <div class="col-lg-3 d-none d-lg-block">
            <a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100"
               data-toggle="collapse" href="#navbar-vertical"
               style="height: 65px; margin-top: -1px; padding: 0 30px;">
                <h6 class="m-0">Danh mục sản phẩm</h6>
                <i class="fa fa-angle-down text-dark"></i>
            </a>
            <nav class="collapse show navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0"
                 id="navbar-vertical">
                <div class="navbar-nav w-100 overflow-hidden" style="height: 410px">
                    <a href="shop.php" class="nav-item nav-link <?= !isset($_GET['loai']) ? 'active' : '' ?>">Tất cả</a>
                    <?php foreach ($loaiHangs as $loai): ?>
                        <a href="shop.php?loai=<?= $loai['id'] ?>" class="nav-item nav-link <?= (isset($_GET['loai']) && $_GET['loai'] == $loai['id']) ? 'active' : '' ?>">
                            <?= htmlspecialchars($loai['ten_loai']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </nav>
        </div>

        <!-- Navbar menu bên phải -->
        <div class="col-lg-9">
            <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                <a href="#" class="text-decoration-none d-block d-lg-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold">
                        <span class="text-primary font-weight-bold border px-3 mr-1">E</span>Shopper
                    </h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Sửa phần này để tất cả nằm cùng hàng -->
                <div class="collapse navbar-collapse d-flex align-items-center justify-content-between" id="navbarCollapse">

                    <!-- Menu bên trái -->
                    <div class="navbar-nav d-flex align-items-center">
                        <a href="index.php" class="nav-item nav-link active">Trang Chủ</a>
                        <a href="shop.php" class="nav-item nav-link">Sản phẩm</a>
                        <a href="contact.php" class="nav-item nav-link">Liên hệ</a>
                    </div>

                    <!-- Form tìm kiếm bên phải -->
                    <form method="GET" action="" class="form-inline d-flex align-items-center ml-3">
    <input type="text" name="search" class="form-control mr-2" placeholder="Tìm sản phẩm..." 
        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
</form>

                    <!-- Tài khoản bên phải cuối -->
                    <div class="navbar-nav ml-3 d-flex align-items-center">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <span class="nav-item nav-link">Xin chào, <?= htmlspecialchars($user_name) ?></span>
                            <a href="logout.php" class="nav-item nav-link">Đăng xuất</a>
                        <?php else: ?>
                            <a href="pages-login.php" class="nav-item nav-link">Đăng nhập</a>
                            <a href="dangky.php" class="nav-item nav-link">Đăng ký</a>
                        <?php endif; ?>
                    </div>
                </div>
                
            </nav>
            

            <!-- 🎯 Banner quảng cáo ngay bên dưới menu -->
                <!-- Navbar Start -->
    <div class="container-fluid">
        <div class="row border-top px-xl-5">
                <div id="header-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active" style="height: 410px;">
                            <img class="img-fluid w-100" src="img/thietkehaithanh-banner-1-1.jpg" alt="Image">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <a href="" class="btn btn-light py-2 px-3">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item" style="height: 410px;">
                            <img class="img-fluid" src="img/sddefault.jpg" alt="Image">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <a href="" class="btn btn-light py-2 px-3">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-prev-icon mb-n2"></span>
                        </div>
                    </a>
                    <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-next-icon mb-n2"></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Navbar End -->
                </div>
            </div>
        </div> <!-- end col-lg-9 -->
    </div> <!-- end row -->
</div> <!-- end container-fluid -->
<!-- Navbar End -->
