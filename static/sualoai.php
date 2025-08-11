
<?php
session_start();
$dsn = "mysql:host=localhost;dbname=admin_mobile;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'] ?? null;
    if (!$id) {
        $_SESSION['error'] = "⚠️ Không tìm thấy ID loại hàng cần sửa.";
        header("Location: quanlyloaihang.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM loai_hang WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $loai = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$loai) {
        $_SESSION['error'] = "⚠️ Loại hàng không tồn tại.";
        header("Location: quanlyloaihang.php");
        exit();
    }

} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>

<?php include 'header.php' ?>
<body>
	<div class="wrapper">
		<?php include 'slibar.php'; ?>
		<div class="main">
			<main class="content">
				<div class="container-fluid p-0">
					<h1 class="h3 mb-3">Quản Lý Loại Hàng</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Sửa Loại Hàng</h5>
								</div>
								<div class="card-body">
									<form action="../app/xulysualoai.php" method="POST">
                                        <input type="hidden" name="id" value="<?= $loai['id'] ?>">
										<div class="mb-3">
											<label for="tenloai" class="form-label">Tên Loại Hàng</label>
											<input type="text" name="tenloai" id="tenloai" class="form-control" value="<?= htmlspecialchars($loai['ten_loai']) ?>" required>
										</div>
										<button type="submit" class="btn btn-success">Cập Nhật</button>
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