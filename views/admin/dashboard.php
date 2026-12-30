
<div class="dashboard-home">

    <!-- Tiêu đề -->
    <div class="dashboard-heading">
        <div>
            <span class="dashboard-subtitle">TRUNG TÂM PHỤ KIỆN MÁY TÍNH GEARCT</span>
            <h2>Tổng quan</h2>
            <p>Chào mừng bạn quay trở lại trang quản trị GearCT!</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            <?= date("d/m/Y") ?>
        </div>
    </div>

    <!-- Banner -->
    <div class="dashboard-banner">
        <div class="banner-content">
            <span class="banner-label">WELCOME TO GEARCT</span>

            <h2>GearCT Admin Dashboard</h2>

            <p>
                Quản lý cửa hàng Gaming Gear của bạn
                một cách đơn giản, nhanh chóng và hiệu quả.
            </p>

            <a href="index.php?page=product" class="banner-button">
                Quản lý sản phẩm
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="banner-icon">
            <i class="bi bi-controller"></i>
        </div>
    </div>

    <!-- Các chức năng -->
    <div class="dashboard-section-title">
        <h4>Trung tâm quản lý</h4>
        <p>Chọn chức năng bạn muốn thực hiện</p>
    </div>

    <div class="dashboard-grid">

        <a href="index.php?page=category"
           class="dashboard-card blue">

            <div class="dashboard-card-icon">
                <i class="bi bi-grid-3x3-gap"></i>
            </div>

            <div>
                <h5>Danh mục</h5>
                <p>Quản lý danh mục sản phẩm</p>
            </div>

            <i class="bi bi-arrow-up-right card-arrow"></i>
        </a>

        <a href="index.php?page=brand"
           class="dashboard-card purple">

            <div class="dashboard-card-icon">
                <i class="bi bi-award"></i>
            </div>

            <div>
                <h5>Thương hiệu</h5>
                <p>Quản lý thương hiệu</p>
            </div>

            <i class="bi bi-arrow-up-right card-arrow"></i>
        </a>

        <a href="index.php?page=product"
           class="dashboard-card green">

            <div class="dashboard-card-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h5>Sản phẩm</h5>
                <p>Quản lý sản phẩm cửa hàng</p>
            </div>

            <i class="bi bi-arrow-up-right card-arrow"></i>
        </a>

        <a href="index.php?page=user"
           class="dashboard-card orange">

            <div class="dashboard-card-icon">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <h5>Người dùng</h5>
                <p>Quản lý tài khoản người dùng</p>
            </div>

            <i class="bi bi-arrow-up-right card-arrow"></i>
        </a>

    </div>

    <!-- Thông tin hệ thống -->
    <div class="dashboard-info">
        <div class="dashboard-info-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div>
            <h5>Hệ thống GearCT Admin</h5>
            <p>
                Khu vực quản trị giúp bạn kiểm soát
                danh mục, thương hiệu, sản phẩm và người dùng.
            </p>
        </div>
    </div>

</div>
