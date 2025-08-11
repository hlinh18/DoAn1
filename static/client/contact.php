<?php
include '../connect_pdo.php';
session_start();
// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: pages-login.php");
    exit;
}

$user_name = $_SESSION['user_name'];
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
    <div class="container-fluid">
        <div class="row border-top px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
               
    <div class="col-lg-3 d-none d-lg-block">
                <a href="" class="text-decoration-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">HLL</span>Mobile</h1>
                </a>
            </div>
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">E</span>Shopper</h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                       <?php
                        $current_page = basename($_SERVER['PHP_SELF']);
                        ?>
                        <div class="navbar-nav d-flex align-items-center">
                            <a href="index.php" 
                            class="nav-item nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>">
                            Trang Chủ
                            </a>
                            <a href="shop.php" 
                            class="nav-item nav-link <?= $current_page == 'shop.php' ? 'active' : '' ?>">
                            Sản phẩm
                            </a>
                            <a href="contact.php" 
                            class="nav-item nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>">
                            Liên hệ
                            </a>
                        </div>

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
                
                    </div>
                </nav>
            </div>
        </div>
    </div>


    <!-- Contact Start -->
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5" style="font-family: 'Open Sans', serif;"><span class="px-2">Liên Hệ Với Chúng Tôi</span>
</h2>
        </div>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                <div class="contact-form">
                    <form method="POST" action="send_mail.php">
                        <div class="form-group">
                            <input name="name" type="text" class="form-control" placeholder="Tên của bạn" required>
                        </div>
                        <div class="form-group">
                            <input name="email" type="email" class="form-control" placeholder="Email của bạn" required>
                        </div>
                        <div class="form-group">
                            <input name="subject" type="text" class="form-control" placeholder="Chủ đề" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="6" placeholder="Nội dung" required></textarea>
                        </div>
                        <div>
                            <button class="btn btn-primary py-2 px-4" type="submit">Gửi</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5 mb-5">
                <h5 class="font-weight-semi-bold mb-3">Thông tin liên hệ</h5>
                <p>Nếu bạn có bất kỳ câu hỏi nào, hãy liên hệ ngay với chúng tôi.</p>
                <p><i class="fa fa-map-marker-alt text-primary mr-2"></i>An Bình, Ninh Kiều, Cần Thơ</p>
                <p><i class="fa fa-envelope text-primary mr-2"></i>hlinhh18@gmail.com</p>
                <p><i class="fa fa-envelope text-primary mr-2"></i>diemliel2004hg@gmail.com</p>
                <p><i class="fa fa-phone-alt text-primary mr-2"></i>+84 47978612</p>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Footer Start -->
    <?php include 'footer.php'; ?>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>