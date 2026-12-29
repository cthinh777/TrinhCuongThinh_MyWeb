<?php
$menuItems = [
    "dashboard" => ["label" => "Tổng quan", "url" => "dashboard"],
    "category" => ["label" => "Quản lý danh mục", "url" => "category"],
    "brand" => ["label" => "Quản lý thương hiệu", "url" => "brand"],
    "product" => ["label" => "Quản lý sản phẩm", "url" => "product"],
    "user" => ["label" => "Quản lý người dùng", "url" => "user"]
];
?>
<aside class="admin-sidebar">
    <div class="sidebar-caption">SIDEBAR</div>
    <nav class="sidebar-menu" aria-label="Menu quản trị">
        <?php foreach ($menuItems as $key => $item): ?>
            <a class="sidebar-link <?= (($activePage ?? "") === $key) ? "active" : "" ?>"
                href="index.php?page=<?= htmlspecialchars($item["url"], ENT_QUOTES, "UTF-8") ?>">
                <?= htmlspecialchars($item["label"], ENT_QUOTES, "UTF-8") ?>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>