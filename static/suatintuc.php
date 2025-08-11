<?php
include 'header.php';
include 'connect_pdo.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy dữ liệu tin tức từ DB
$stmt = $pdo->prepare("SELECT * FROM tin_tuc WHERE id = :id");
$stmt->execute([':id' => $id]);
$tintuc = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu không tìm thấy tin tức
if (!$tintuc) {
    echo "<div class='alert alert-danger'>Tin tức không tồn tại.</div>";
    exit();
}
?>

<body>
	<div class="wrapper">
		<?php include 'slibar.php'; ?>
		<div class="main">
			<main class="content">
				<div class="container-fluid p-0">
					<h1 class="h3 mb-3">Sửa Tin Tức</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<form action="xulysuatintuc.php" method="POST" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?= $tintuc['id'] ?>">

										<div class="mb-3">
											<label for="tieude" class="form-label">Tiêu Đề</label>
											<input type="text" class="form-control" id="tieude" name="tieude" value="<?= htmlspecialchars($tintuc['tieu_de']) ?>" required>
										</div>

										<div class="mb-3">
											<label for="noidung" class="form-label">Nội Dung</label>
											<textarea class="form-control" id="noidung" name="noidung" rows="5" required><?= htmlspecialchars($tintuc['noi_dung']) ?></textarea>
										</div>

										<div class="mb-3">
											<label>Hình Ảnh Hiện Tại:</label><br>
											<img src="uploads/<?= htmlspecialchars($tintuc['hinh_anh']) ?>" width="150" alt="">
										</div>

										<div class="mb-3">
											<label for="hinhanh" class="form-label">Thay Hình Ảnh (nếu cần)</label>
											<input type="file" class="form-control" id="hinhanh" name="hinhanh" accept="image/*">
										</div>

										<div class="mb-3">
											<label for="ngaydang" class="form-label">Ngày Đăng</label>
											<input type="date" class="form-control" id="ngaydang" name="ngaydang" value="<?= $tintuc['ngay_dang'] ?>" required>
										</div>

										<button type="submit" class="btn btn-success">Cập Nhật Tin Tức</button>
										<a href="danhsachtintuc.php" class="btn btn-secondary">Quay Lại</a>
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
						<!-- Footer content -->
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="js/app.js"></script>
</body>
</html>
