<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<title>Sửa Sản Phẩm | AdminKit</title>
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
					<h1 class="h3 mb-3">Sửa Sản Phẩm</h1>

					<?php
					include 'connect_pdo.php';

					$id = $_GET['id'] ?? 0;
					$stmt = $pdo->prepare("SELECT * FROM san_pham WHERE id = ?");
					$stmt->execute([$id]);
					$sanpham = $stmt->fetch(PDO::FETCH_ASSOC);

					if (!$sanpham) {
						echo '<div class="alert alert-danger">Sản phẩm không tồn tại.</div>';
						exit;
					}

					$stmtLoai = $pdo->query("SELECT id, ten_loai FROM loai_hang");
					$loai_hang = $stmtLoai->fetchAll(PDO::FETCH_ASSOC);
					?>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<form action="xulysuasanpham.php" method="POST" enctype="multipart/form-data" novalidate>
										<input type="hidden" name="id" value="<?= $sanpham['id'] ?>">

										<div class="mb-3">
											<label for="tensanpham" class="form-label">Tên Sản Phẩm</label>
											<input type="text" class="form-control" id="tensanpham" name="tensanpham" value="<?= htmlspecialchars($sanpham['ten_san_pham']) ?>" required>
										</div>

										<div class="mb-3">
											<label for="gia" class="form-label">Giá</label>
											<input type="number" class="form-control" id="gia" name="gia" value="<?= $sanpham['gia'] ?>" required>
										</div>

										<div class="mb-3">
											<label for="mota" class="form-label">Mô Tả</label>
											<textarea class="form-control" id="mota" name="mota" rows="3" required><?= htmlspecialchars($sanpham['mo_ta']) ?></textarea>
										</div>

										<div class="mb-3">
											<label for="hinhanh" class="form-label">Hình Ảnh (nếu muốn thay đổi)</label>
											<input type="file" class="form-control" id="hinhanh" name="hinhanh" accept="image/*">
											<p>Hình ảnh hiện tại: <img src="uploads/<?= $sanpham['hinh_anh'] ?>" alt="" width="100"></p>
										</div>

										<div class="mb-3">
											<label for="loai_id" class="form-label">Thể Loại</label>
											<select class="form-control" id="loai_id" name="loai_id" required>
												<option value="">-- Chọn thể loại --</option>
												<?php foreach ($loai_hang as $loai): ?>
													<option value="<?= $loai['id'] ?>" <?= ($sanpham['loai_id'] == $loai['id']) ? 'selected' : '' ?>>
														<?= htmlspecialchars($loai['ten_loai']) ?>
													</option>
												<?php endforeach; ?>
											</select>
										</div>

										<button type="submit" class="btn btn-primary">Cập Nhật</button>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</main>
		</div>
	</div>
	<script src="js/app.js"></script>
</body>
</html>
