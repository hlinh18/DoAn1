
 <?php include_once 'header.php'; ?>

    


    <!-- Featured Start -->
    
    <!-- Featured End -->


    <!-- Categories Start -->
   
    <!-- Categories End -->


    <!-- Offer Start -->
    
    <!-- Offer End -->


    <!-- Products Start -->
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
           <h2 class="section-title px-5">
    <span class="px-2">
        <?php
        if (isset($loai_id)) {
            foreach ($loaiHangs as $loai) {
                if ($loai['id'] == $loai_id) {
                    echo "Loại: " . htmlspecialchars($loai['ten_loai']);
                    break;
                }
            }
        } else {
            echo "Sản Phẩm Tham Khảo";
        }
        ?>
    </span>
</h2>
        </div>
        <div class="row px-xl-5 pb-3">
            
           <div class="container py-5">
    <div class="row">
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card h-100">
                    <div class="bg-light text-center p-2">
                        <img src="../uploads/<?= htmlspecialchars($row['hinh_anh']) ?>" class="img-fluid" style="height: 200px; object-fit: contain;" alt="<?= htmlspecialchars($row['ten_san_pham']) ?>">
                    </div>
                    <div class="card-body text-center">
                        <h6 class="text-truncate"><?= htmlspecialchars($row['ten_san_pham']) ?></h6>
                        <p class="text-danger font-weight-bold mb-0"><?= number_format($row['gia'], 0, ',', '.') ?>₫</p>
                    </div>
                    <div class="card-footer text-center bg-light py-2">
    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary px-4 d-block mx-auto">Chi tiết</a>
</div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

        </div>
        
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Trước</a></li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Sau</a></li>
        <?php endif; ?>
    </ul>
</nav>
    </div>
        
           
    </div>
    <!-- Products End -->


    <!-- Subscribe Start -->
    
    <!-- Subscribe End -->


    <!-- Products Start -->
   
    <!-- Products End -->


    <!-- Vendor Start -->
   
    <!-- Vendor End -->


    <!-- Footer Start -->
    <?php include_once 'footer.php'; ?>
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