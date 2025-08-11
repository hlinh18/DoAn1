<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Quản Lý Loại Hàng</title>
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

					<h1 class="h3 mb-3">Quản Lý Loại Hàng</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Thêm Loại Hàng</h5>
								</div>
								<div class="card-body">
									<?php
									$err_tenloai = "";
									$tenloai = "";

									if (isset($_SESSION['errors'])) {
										$errors = $_SESSION['errors'];
										$err_tenloai = $errors['tenloai'] ?? "";
										unset($_SESSION['errors']);
									}

									if (isset($_SESSION['old'])) {
										$tenloai = $_SESSION['old']['tenloai'] ?? "";
										unset($_SESSION['old']);
									}
									?>

									<form action="../app/xuly.php" method="POST" novalidate>
										<div class="mb-3">
											<label for="tenloai" class="form-label">Tên Loại Hàng</label>
											<input
												type="text"
												class="form-control <?= !empty($err_tenloai) ? 'is-invalid' : '' ?>"
												id="tenloai"
												name="tenloai"
												value="<?= htmlspecialchars($tenloai) ?>"
												required
											>
											<?php if (!empty($err_tenloai)) : ?>
												<div class="invalid-feedback"><?= $err_tenloai ?></div>
											<?php endif; ?>
										</div>
										<button type="submit" class="btn btn-primary">Thêm</button>
									</form>
								</div>
							</div>
						</div>
					</div>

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

	<script src="js/app.js"></script>
</body>

</html>
