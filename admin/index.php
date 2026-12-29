<?php
// Danh sách chức năng Admin
$pages = [
    'tong-quan' => 'Tổng quan',
    'danh-muc' => 'Quản lý danh mục',
    'thuong-hieu' => 'Quản lý thương hiệu',
    'san-pham' => 'Quản lý sản phẩm',
    'nguoi-dung' => 'Quản lý người dùng'
];

// Lấy chức năng được chọn
$page = $_GET['page'] ?? 'tong-quan';

// Kiểm tra chức năng hợp lệ
if (!array_key_exists($page, $pages)) {
    $page = 'tong-quan';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/index.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- HEADER -->
    <header class="header">
        <div class="logo">MyShop Admin</div>

        <div class="admin-account">
            Admin <span>▼</span>
        </div>
    </header>

    <!-- MAIN -->
    <div class="main">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-title">SIDEBAR</div>

            <a href="?page=tong-quan"
               class="menu-item <?= $page == 'tong-quan' ? 'active' : '' ?>">
                Tổng quan
            </a>

            <a href="?page=danh-muc"
               class="menu-item <?= $page == 'danh-muc' ? 'active' : '' ?>">
                Quản lý danh mục
            </a>

            <a href="?page=thuong-hieu"
               class="menu-item <?= $page == 'thuong-hieu' ? 'active' : '' ?>">
                Quản lý thương hiệu
            </a>

            <a href="?page=san-pham"
               class="menu-item <?= $page == 'san-pham' ? 'active' : '' ?>">
                Quản lý sản phẩm
            </a>

            <a href="?page=nguoi-dung"
               class="menu-item <?= $page == 'nguoi-dung' ? 'active' : '' ?>">
                Quản lý người dùng
            </a>

        </aside>

        <!-- CONTENT -->
        <main class="content">

            <div class="content-title">CONTENT</div>

            <div class="content-box">

                <h3><?= htmlspecialchars($pages[$page]) ?></h3>

                <p>
                    <?php
                    switch ($page) {
                        case 'tong-quan':
                            echo 'Chào mừng bạn đến với trang quản trị MyShop!';
                            break;

                        case 'danh-muc':
                            echo 'Nội dung quản lý danh mục.';
                            break;

                        case 'thuong-hieu':
                            echo 'Nội dung quản lý thương hiệu.';
                            break;

                        case 'san-pham':
                            echo 'Nội dung quản lý sản phẩm.';
                            break;

                        case 'nguoi-dung':
                            echo 'Nội dung quản lý người dùng.';
                            break;
                    }
                    ?>
                </p>

            </div>

        </main>

    </div>

    <!-- FOOTER -->
    <footer class="footer">
        Footer - © MyShop Admin
    </footer>

</div>

</body>
</html>
