<?php
$message = $_GET["message"] ?? "";
$messages = [
    "created" => ["success", "Thêm sản phẩm thành công."],
    "updated" => ["success", "Cập nhật sản phẩm thành công."],
    "deleted" => ["success", "Xóa sản phẩm thành công."],
    "not_found" => ["warning", "Không tìm thấy sản phẩm."],
    "delete_error" => ["danger", "Không thể xóa sản phẩm. Sản phẩm có thể đang được dữ liệu khác tham chiếu."]
];
?>

<div class="product-page">
    <div class="product-heading">
        <div>
            <span class="product-eyebrow">GEARCT INVENTORY</span>
            <h1>Quản lý sản phẩm</h1>
            <p>Quản lý danh sách, giá bán và tình trạng kho hàng.</p>
        </div>
        <a href="index.php?page=product&action=create" class="product-add-button">
            <i class="bi bi-plus-lg"></i> Thêm sản phẩm
        </a>
    </div>

    <?php if (isset($messages[$message])): ?>
        <div class="alert alert-<?= $messages[$message][0] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($messages[$message][1], ENT_QUOTES, "UTF-8") ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
    <?php else: ?>
        <div class="product-summary-row">
            <div class="product-summary-card">
                <span class="summary-icon"><i class="bi bi-box-seam"></i></span>
                <div><small>Sản phẩm tìm thấy</small><strong><?= count($products) ?></strong></div>
            </div>
            <div class="product-summary-card">
                <span class="summary-icon summary-green"><i class="bi bi-check-circle"></i></span>
                <div><small>Đang kinh doanh</small><strong><?= count(array_filter($products, fn($p) => (int)$p->status === 1)) ?></strong></div>
            </div>
            <div class="product-summary-card">
                <span class="summary-icon summary-orange"><i class="bi bi-exclamation-triangle"></i></span>
                <div><small>Sắp hết hàng</small><strong><?= count(array_filter($products, fn($p) => (int)$p->quantity > 0 && (int)$p->quantity <= 10)) ?></strong></div>
            </div>
            <div class="product-summary-card">
                <span class="summary-icon summary-red"><i class="bi bi-x-circle"></i></span>
                <div><small>Hết hàng</small><strong><?= count(array_filter($products, fn($p) => (int)$p->quantity === 0)) ?></strong></div>
            </div>
        </div>

        <form method="get" action="index.php" class="product-filter-panel">
            <input type="hidden" name="page" value="product">
            <div class="product-search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>" placeholder="Tìm tên sản phẩm hoặc mã SKU...">
            </div>
            <select name="category_id" aria-label="Lọc danh mục">
                <option value="0">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category->id ?>" <?= $categoryFilter === (int)$category->id ? "selected" : "" ?>><?= htmlspecialchars($category->name, ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
            <select name="brand_id" aria-label="Lọc thương hiệu">
                <option value="0">Tất cả thương hiệu</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int)$brand->id ?>" <?= $brandFilter === (int)$brand->id ? "selected" : "" ?>><?= htmlspecialchars($brand->name, ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" aria-label="Lọc trạng thái">
                <option value="">Tất cả trạng thái</option>
                <option value="1" <?= $statusFilter === "1" ? "selected" : "" ?>>Đang hoạt động</option>
                <option value="0" <?= $statusFilter === "0" ? "selected" : "" ?>>Đang ẩn</option>
            </select>
            <button type="submit" class="product-filter-button">Lọc</button>
            <a href="index.php?page=product" class="product-reset-button" title="Xóa bộ lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
        </form>

        <div class="product-table-card">
            <div class="product-table-topline">
                <div><h3>Danh sách sản phẩm</h3><p>Thông tin sản phẩm trong cửa hàng GearCT</p></div>
                <span class="product-count-pill">Tổng: <?= count($products) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table product-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Mã SKU</th>
                            <th>Danh mục / Thương hiệu</th>
                            <th>Giá bán</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$products): ?>
                        <tr><td colspan="7" class="product-empty">Không tìm thấy sản phẩm phù hợp.</td></tr>
                    <?php else: foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="product-identity">
                                    <?php if (!empty($product->image)): ?>
                                        <img class="product-thumb product-thumb-image" src="../<?= htmlspecialchars(ltrim($product->image, "/"), ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($product->name, ENT_QUOTES, "UTF-8") ?>">
                                    <?php else: ?>
                                        <div class="product-thumb"><i class="bi bi-controller"></i></div>
                                    <?php endif; ?>
                                    <div><strong><?= htmlspecialchars($product->name, ENT_QUOTES, "UTF-8") ?></strong>
                                        <?php if ((int)$product->is_featured === 1): ?><span class="featured-tag"><i class="bi bi-star-fill"></i> Nổi bật</span><?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><span class="sku-text"><?= htmlspecialchars($product->sku ?: "Chưa có", ENT_QUOTES, "UTF-8") ?></span></td>
                            <td><strong><?= htmlspecialchars($categoryNames[(int)$product->category_id] ?? "Chưa phân loại", ENT_QUOTES, "UTF-8") ?></strong><small class="product-brand-name"><?= htmlspecialchars($brandNames[(int)$product->brand_id] ?? "Chưa có thương hiệu", ENT_QUOTES, "UTF-8") ?></small></td>
                            <td><strong class="product-price"><?= number_format((float)$product->price, 0, ',', '.') ?> đ</strong>
                                <?php if ($product->sale_price !== null && $product->sale_price > 0): ?><small class="product-sale-price">KM: <?= number_format((float)$product->sale_price, 0, ',', '.') ?> đ</small><?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int)$product->quantity === 0): ?><span class="stock-badge stock-out">Hết hàng</span>
                                <?php elseif ((int)$product->quantity <= 10): ?><span class="stock-badge stock-low">Còn <?= (int)$product->quantity ?></span>
                                <?php else: ?><span class="stock-badge stock-good">Còn <?= (int)$product->quantity ?></span><?php endif; ?>
                            </td>
                            <td><?= ((int)$product->status === 1) ? '<span class="status-badge status-active">Hoạt động</span>' : '<span class="status-badge status-hidden">Đang ẩn</span>' ?></td>
                            <td class="text-end text-nowrap">
                                <a class="product-action-edit" href="index.php?page=product&action=edit&id=<?= (int)$product->id ?>" title="Sửa sản phẩm"><i class="bi bi-pencil-square"></i></a>
                                <form method="post" action="index.php?page=product&action=delete" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                    <input type="hidden" name="id" value="<?= (int)$product->id ?>">
                                    <button type="submit" class="product-action-delete" title="Xóa sản phẩm"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
