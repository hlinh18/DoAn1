<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="index.php">
            <span class="align-middle">ADMIN HLL MOBILE</span>
        </a>

        <ul class="sidebar-nav">
            <li class="sidebar-item active">
                <a class="sidebar-link" href="index.php">
                    <i class="align-middle" data-feather="sliders"></i> 
                    <span class="align-middle">Bảng Điều Khiển</span>
                </a>
            </li>

            <li class="sidebar-header">Quản Lý</li>

            <!-- Quản lý loại hãng -->
            <li class="sidebar-item">
                <a data-bs-target="#loaihang" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="book"></i> 
                    <span class="align-middle">Quản Lý Loại Hãng</span>
                </a>
                <ul id="loaihang" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item"><a class="sidebar-link" href="quanlyloaihang.php">Thêm Loại Hãng</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="danhsachloaihang.php">Danh Sách Loại Hãng</a></li>
                </ul>
            </li>

            <!-- Quản lý sản phẩm -->
            <li class="sidebar-item">
                <a data-bs-target="#sanpham" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="box"></i> 
                    <span class="align-middle">Quản Lý Sản Phẩm</span>
                </a>
                <ul id="sanpham" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item"><a class="sidebar-link" href="quanlysanpham.php">Thêm Sản Phẩm</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="danhsachsanpham.php">Danh Sách Sản Phẩm</a></li>
                </ul>
            </li>

            <!-- Quản lý tin tức -->
            <li class="sidebar-item">
                <a data-bs-target="#tintuc" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="file-text"></i> 
                    <span class="align-middle">Quản Lý Tin Tức</span>
                </a>
                <ul id="tintuc" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item"><a class="sidebar-link" href="quanlytintuc.php">Thêm Tin Tức</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="danhsachtintuc.php">Danh Sách Tin Tức</a></li>
                </ul>
            </li>

            <!-- Quản lý tài khoản -->
            <li class="sidebar-item">
                <a data-bs-target="#taikhoan" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Quản Lý Tài Khoản</span>
                </a>
                <ul id="taikhoan" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item"><a class="sidebar-link" href="danhsachnguoidung.php">Danh Sách Tài Khoản</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
