<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Đăng ký tài khoản HLL Mobile">
	<title>Sign Up | AdminKit</title>

	<link href="../css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<?php
session_start();
include '../connect_pdo.php'; // file này bạn dùng để kết nối CSDL bằng PDO

$err_name = $err_password = $err_confirm = "";
$name = $password = $confirm = "";

if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if (empty($name)) {
        $err_name = "Vui lòng nhập tên đăng nhập";
    }

    if (empty($password)) {
        $err_password = "Vui lòng nhập mật khẩu";
    } elseif (strlen($password) < 6) {
        $err_password = "Mật khẩu phải có ít nhất 6 ký tự";
    }

    if ($password !== $confirm) {
        $err_confirm = "Xác nhận mật khẩu không khớp";
    }

    if (empty($err_name) && empty($err_password) && empty($err_confirm)) {
        // Kiểm tra tên đăng nhập có tồn tại chưa
        $stmt = $pdo->prepare("SELECT id FROM users WHERE name = :name");
        $stmt->execute(['name' => $name]);
        if ($stmt->fetch()) {
            $err_name = "Tên đăng nhập đã tồn tại.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, password, role) VALUES (:name, :password, 'user')");
            $stmt->execute(['name' => $name, 'password' => $hashedPassword]);

            $_SESSION['success'] = "Đăng ký thành công. Vui lòng đăng nhập.";
            header("Location: pages-login.php");
            exit;
        }
    }
}
?>


	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<h1 class="h2">Đăng ký tài khoản</h1>
							<p class="lead">Tạo tài khoản quản trị mới cho HLLMobile</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-4">
									<form method="POST" action="">
										<div class="mb-3">
											<label class="form-label">Tên đăng nhập</label>
											<input class="form-control form-control-lg" type="text" name="name" placeholder="Nhập tên" />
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
										<div class="mb-3">
											<label class="form-label">Xác nhận mật khẩu</label>
											<input class="form-control form-control-lg" type="password" name="confirm" placeholder="Nhập lại mật khẩu" />
											<?php if (!empty($err_confirm)) : ?>
												<small class="text-danger"><?= $err_confirm ?></small>
											<?php endif; ?>
										</div>
										<div class="text-center mt-3">
											<button type="submit" name="signup" class="btn btn-lg btn-primary">Đăng Ký</button>
										</div>
									</form>
								</div>
							</div>
						</div>

						<div class="text-center mt-3">
							<small>Đã có tài khoản? <a href="pages-login.php">Đăng nhập</a></small>
						</div>

					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="js/app.js"></script>
</body>

</html>
