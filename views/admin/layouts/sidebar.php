
<?php
$menuItems = [
    "dashboard" => [
        "label" => "Tổng quan",
        "url" => "dashboard",
        "icon" => "bi-speedometer2"
    ],
    "category" => [
        "label" => "Quản lý danh mục",
        "url" => "category",
        "icon" => "bi-grid"
    ],
    "brand" => [
        "label" => "Quản lý thương hiệu",
        "url" => "brand",
        "icon" => "bi-award"
    ],
    "product" => [
        "label" => "Quản lý sản phẩm",
        "url" => "product",
        "icon" => "bi-box-seam"
    ],
    "user" => [
        "label" => "Quản lý người dùng",
        "url" => "user",
        "icon" => "bi-people"
    ]
];
?>

<aside class="admin-sidebar">

    <div class="sidebar-caption">
        <i class="bi bi-grid-fill"></i>
        MENU QUẢN TRỊ
    </div>

    <nav class="sidebar-menu" aria-label="Menu quản trị">

        <?php foreach ($menuItems as $key => $item): ?>

            <a class="sidebar-link <?= (($activePage ?? "") === $key) ? "active" : "" ?>"
               href="index.php?page=<?= htmlspecialchars($item["url"], ENT_QUOTES, "UTF-8") ?>">

                <i class="bi <?= $item["icon"] ?>"></i>

                <span>
                    <?= htmlspecialchars($item["label"], ENT_QUOTES, "UTF-8") ?>
                </span>

                <?php if (($activePage ?? "") === $key): ?>
                    <i class="bi bi-chevron-right sidebar-arrow"></i>
                <?php endif; ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-footer-line"></div>
        <i class="bi bi-shield-check"></i>
        <span>GearCT Admin Panel</span>
    </div>

</aside>
