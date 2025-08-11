    <?php
    session_start();
    include '../connect_pdo.php';

    $err_name = $err_password = "";
    $name = $password = "";

    if (isset($_POST['login'])) {
        $name = trim($_POST['name']);
        $password = trim($_POST['password']);

        if (empty($name)) {
            $err_name = "Vui lòng nhập tên đăng nhập";
        }

        if (empty($password)) {
            $err_password = "Vui lòng nhập mật khẩu";
        }

        if (empty($err_name) && empty($err_password)) {
            // Kiểm tra user trong CSDL
            $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE name = :name");
            $stmt->execute(['name' => $name]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
        // Đăng nhập thành công, lưu session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Phân quyền chuyển trang
        if ($user['role'] === 'admin') {
            header("Location: ../index.php");
        } elseif ($user['role'] === 'user') {
            header("Location: index.php");
        } else {
            // Nếu role không hợp lệ, có thể chuyển về trang đăng nhập hoặc báo lỗi
            $err_name = "Tài khoản không có quyền truy cập";
        }
        exit;
            } else {
                $err_name = "Tên đăng nhập hoặc mật khẩu không đúng";
            }
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Đăng nhập | HL Mobile</title>
        <link href="../css/app.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    </head>

    <body>
        <main class="d-flex w-100">
            <div class="container d-flex flex-column">
                <div class="row vh-100">
                    <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                        <div class="d-table-cell align-middle">

                            <div class="text-center mt-4">
                                <h1 class="h2">Đăng nhập tài khoản</h1>
                                <p class="lead">Nhập thông tin đăng nhập để tiếp tục</p>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <div class="m-sm-4">
                                        <?php if (isset($_SESSION['success'])): ?>
                                            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                                        <?php endif; ?>
                                        <form method="POST" action="">
                                            <div class="mb-3">
                                                <label class="form-label">Tên đăng nhập</label>
                                                <input class="form-control form-control-lg" type="text" name="name" placeholder="Nhập tên đăng nhập" value="<?= htmlspecialchars($name) ?>" />
                                                <?php if (!empty($err_name)) : ?>
                                                    <small class="text-danger"><?= $err_name ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Mật khẩu</label>
                                                <input class="form-control form-control-lg" type="password" name="password" placeholder="Nhập mật khẩu" />
                                                <?php if (!empty($err_password)) : ?>
                                                    <small class="text-danger"><?= $err_password ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-center mt-3">
                                                <button type="submit" name="login" class="btn btn-lg btn-primary">Đăng nhập</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <small>Chưa có tài khoản? <a href="../dangky.php">Đăng ký</a></small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </main>

        <script src="js/app.js"></script>
    </body>

    </html>
