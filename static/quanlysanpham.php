<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<title>Thêm Sản Phẩm | AdminKit</title>
	<link href="css/app.css" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
	<link rel="icon" type="image/x-icon" href="/favicon.ico">
</head>

<body>
	<div class="wrapper">
		<?php include 'slibar.php'; ?>

		<div class="main">
			<main class="content">
				<div class="container-fluid p-0">
					<h1 class="h3 mb-3">Thêm Sản Phẩm</h1>

					<?php
					if (isset($_SESSION['success'])) {
						echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'
							. $_SESSION['success'] .
							'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						unset($_SESSION['success']);
					}
					if (isset($_SESSION['error'])) {
						echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
							. $_SESSION['error'] .
							'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						unset($_SESSION['error']);
					}
					$errors = $_SESSION['errors'] ?? [];
					$old = $_SESSION['old'] ?? [];

					unset($_SESSION['errors'], $_SESSION['old']);

					include 'connect_pdo.php';

					$stmt = $pdo->query("SELECT id, ten_loai FROM loai_hang");
					$loai_hang = $stmt->fetchAll(PDO::FETCH_ASSOC);
					?>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<form action="xulythemsanpham.php" method="POST" enctype="multipart/form-data" novalidate>
										<div class="mb-3">
											<label for="tensanpham" class="form-label">Tên Sản Phẩm</label>
											<input type="text" class="form-control <?= isset($errors['tensanpham']) ? 'is-invalid' : '' ?>" id="tensanpham" name="tensanpham"
												value="<?= htmlspecialchars($old['tensanpham'] ?? '') ?>" required>
											<div class="invalid-feedback"><?= $errors['tensanpham'] ?? '' ?></div>
										</div>

										<div class="mb-3">
											<label for="gia" class="form-label">Giá</label>
											<input type="number" class="form-control <?= isset($errors['gia']) ? 'is-invalid' : '' ?>" id="gia" name="gia"
												value="<?= htmlspecialchars($old['gia'] ?? '') ?>" required>
											<div class="invalid-feedback"><?= $errors['gia'] ?? '' ?></div>
										</div>

										<div class="mb-3">
											<label for="mota" class="form-label">Mô Tả</label>
											<textarea class="form-control <?= isset($errors['mota']) ? 'is-invalid' : '' ?>" id="mota" name="mota" rows="3" required><?= htmlspecialchars($old['mota'] ?? '') ?></textarea>
											<div class="invalid-feedback"><?= $errors['mota'] ?? '' ?></div>
										</div>

										<div class="mb-3">
											<label for="hinhanh" class="form-label">Hình Ảnh</label>
											<input type="file" class="form-control <?= isset($errors['hinhanh']) ? 'is-invalid' : '' ?>" id="hinhanh" name="hinhanh" accept="image/*" required>
											<div class="invalid-feedback"><?= $errors['hinhanh'] ?? '' ?></div>
										</div>

										<div class="mb-3">
											<label for="loai_id" class="form-label">Thể Loại</label>
											<select class="form-control <?= isset($errors['loai_id']) ? 'is-invalid' : '' ?>" id="loai_id" name="loai_id" required>
												<option value="">-- Chọn thể loại --</option>
												<?php foreach ($loai_hang as $loai): ?>
													<option value="<?= $loai['id'] ?>" <?= (isset($old['loai_id']) && $old['loai_id'] == $loai['id']) ? 'selected' : '' ?>>
														<?= htmlspecialchars($loai['ten_loai']) ?>
													</option>
												<?php endforeach; ?>
											</select>
											<div class="invalid-feedback"><?= $errors['loai_id'] ?? '' ?></div>
										</div>

										<button type="submit" class="btn btn-primary">Thêm Sản Phẩm</button>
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
						<!-- footer content -->
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="js/app.js"></script>
</body>

</html>
