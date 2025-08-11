<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    // Chuyển hướng nếu không phải admin
    header("Location: ../client/index.php");
    exit;
}

// Hiển thị tên người dùng
$user_name = $_SESSION['user_name'] ?? 'User';
include 'header.php';

// Kết nối CSDL
include 'connect_pdo.php'; // kết nối PDO

// Đếm số lượng
$so_loai_san_pham = (int)($pdo->query("SELECT COUNT(*) FROM loai_hang")->fetchColumn() ?? 0);
$so_san_pham = (int)($pdo->query("SELECT COUNT(*) FROM san_pham")->fetchColumn() ?? 0);
$so_tin_tuc = (int)($pdo->query("SELECT COUNT(*) FROM tin_tuc")->fetchColumn() ?? 0);
$so_nguoi_dung = (int)($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?? 0);
// Đếm số lượng đơn hàn
?>

<!-- rest of your html -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<body>
    <div class="wrapper">
        <?php include 'slibar.php'; ?>
        <div class="main">
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <a class="sidebar-toggle js-sidebar-toggle">
                    <i class="hamburger align-self-center"></i>
                </a>

                <div class="container-fluid">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center">
                            <h2 class="h5 mb-0">Trang quản trị</h2>
                            <div class="ms-3">
                               <span class="badge bg-primary">
    <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Khách'; ?>
</span>

                        </div>
                        <div class="ms-auto">
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                       
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="#">Thông tin cá nhân</a></li>
                                        <li><a class="dropdown-item" href="#">Cài đặt</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="pages-login.php">Đăng xuất</a></li>
                                    </ul>
                                </li>
                    </div>
                </div>
            </nav>
            <div class="content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-12">
                            <h2 class="h4 mb-3">Thống kê</h2>
                            <p>Dưới đây là các thống kê về hệ thống của bạn.</p>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Biểu đồ thống kê</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="thongKeChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mt-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Loại sản phẩm</h5>
                                    <p class="card-text fs-3"><?php echo $so_loai_san_pham; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Sản phẩm</h5>
                                    <p class="card-text fs-3"><?php echo $so_san_pham; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body">
                                    <h5 class="card-title">Tin tức</h5>
                                    <p class="card-text fs-3"><?php echo $so_tin_tuc; ?></p>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Người dùng</h5>
                                    <p class="card-text fs-3"><?php echo $so_nguoi_dung; ?></p>
                                    
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
    </div>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row text-muted">
                <div class="col-6 text-start">

                </div>
            </div>
        </div>
    </footer>
    </div>
    </div>

    <script src="js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/feather.min.js"></script>
    <script src="js/app.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.css" rel="stylesheet">
    <link href="css/app.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js/dist/Chart.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.css" rel="stylesheet">
    <script>
        feather.replace()
    </script>
    <script>
        const ctx = document.getElementById('thongKeChart').getContext('2d');
        const thongKeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Loại sản phẩm', 'Sản phẩm', 'Tin tức', 'Người dùng'],
                datasets: [{
                    label: 'Số lượng',
                    data: [
                        <?php echo json_encode($so_loai_san_pham); ?>,
                        <?php echo json_encode($so_san_pham); ?>,
                        <?php echo json_encode($so_tin_tuc); ?>,
                        <?php echo json_encode($so_nguoi_dung); ?>
                    ],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(153, 102, 255, 0.7)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        min: 0,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

</body>

</php>