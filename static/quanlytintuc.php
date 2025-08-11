<?php include 'header.php' ?>

<body>
	<div class="wrapper">
		<?php include 'slibar.php'; ?>
		<div class="main">
			<main class="content">
				<div class="container-fluid p-0">
					<h1 class="h3 mb-3">Thêm Tin Tức</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<form action="xulytintuc.php" method="POST" enctype="multipart/form-data">
										<div class="mb-3">
											<label for="tieude" class="form-label">Tiêu Đề</label>
											<input type="text" class="form-control" id="tieude" name="tieude" required>
										</div>

										<div class="mb-3">
											<label for="noidung" class="form-label">Nội Dung</label>
											<textarea class="form-control" id="noidung" name="noidung" rows="5" required></textarea>
										</div>

										<div class="mb-3">
											<label for="hinhanh" class="form-label">Hình Ảnh</label>
											<input type="file" class="form-control" id="hinhanh" name="hinhanh" accept="image/*" required>
										</div>

										<div class="mb-3">
											<label for="ngaydang" class="form-label">Ngày Đăng</label>
											<input type="date" class="form-control" id="ngaydang" name="ngaydang" required>
										</div>

										<button type="submit" class="btn btn-primary">Thêm Tin Tức</button>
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
