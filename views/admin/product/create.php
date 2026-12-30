<div class="product-form-page">
    <div class="product-heading">
        <div><span class="product-eyebrow">PRODUCT MANAGEMENT</span><h1>Thêm sản phẩm mới</h1><p>Điền thông tin để thêm sản phẩm vào cửa hàng GearCT.</p></div>
        <a href="index.php?page=product" class="product-back-button"><i class="bi bi-arrow-left"></i> Danh sách sản phẩm</a>
    </div>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
    <form method="post" action="index.php?page=product&action=create" class="product-form-card" enctype="multipart/form-data">
        <div class="form-section-title"><i class="bi bi-info-circle"></i><div><strong>Thông tin cơ bản</strong><small>Tên, mã và phân loại sản phẩm</small></div></div>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Tên sản phẩm <span class="text-danger">*</span></label><input class="form-control" id="name" name="name" required maxlength="200" value="<?= htmlspecialchars((string)$form['name'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Ví dụ: Razer DeathAdder V3"></div>
            <div class="col-md-6"><label class="form-label" for="sku">Mã SKU</label><input class="form-control" id="sku" name="sku" maxlength="50" value="<?= htmlspecialchars((string)$form['sku'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Ví dụ: SP021"></div>
            <div class="col-md-6"><label class="form-label" for="category_id">Danh mục <span class="text-danger">*</span></label><select class="form-select" id="category_id" name="category_id" required><option value="">-- Chọn danh mục --</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category->id ?>" <?= (int)$form['category_id'] === (int)$category->id ? 'selected' : '' ?>><?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label" for="brand_id">Thương hiệu</label><select class="form-select" id="brand_id" name="brand_id"><option value="0">-- Chưa chọn --</option><?php foreach ($brands as $brand): ?><option value="<?= (int)$brand->id ?>" <?= (int)$form['brand_id'] === (int)$brand->id ? 'selected' : '' ?>><?= htmlspecialchars($brand->name, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-section-title mt-4"><i class="bi bi-cash-coin"></i><div><strong>Giá bán và kho hàng</strong><small>Thiết lập giá và số lượng tồn kho</small></div></div>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="price">Giá bán (đ) <span class="text-danger">*</span></label><input type="number" class="form-control" id="price" name="price" min="0" step="1" required value="<?= htmlspecialchars((string)$form['price'], ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="sale_price">Giá khuyến mãi (đ)</label><input type="number" class="form-control" id="sale_price" name="sale_price" min="0" step="1" value="<?= htmlspecialchars((string)$form['sale_price'], ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="quantity">Số lượng tồn kho <span class="text-danger">*</span></label><input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" required value="<?= htmlspecialchars((string)$form['quantity'], ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
        <div class="form-section-title mt-4"><i class="bi bi-card-text"></i><div><strong>Thông tin bổ sung</strong><small>Mô tả và trạng thái hiển thị</small></div></div>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="image">Ảnh sản phẩm</label><input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp"><small class="text-muted">JPG, PNG hoặc WEBP; tối đa 2 MB.</small></div>
            <div class="col-12"><label class="form-label" for="description">Mô tả sản phẩm</label><textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars((string)$form['description'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><label class="form-label" for="status">Trạng thái</label><select class="form-select" id="status" name="status"><option value="1">Hoạt động</option><option value="0">Ẩn</option></select></div>
            <div class="col-md-6 d-flex align-items-end pb-2"><div class="form-check"><input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"><label class="form-check-label" for="is_featured">Đánh dấu sản phẩm nổi bật</label></div></div>
        </div>
        <div class="product-form-actions"><a href="index.php?page=product" class="product-back-button">Hủy</a><button type="submit" class="product-add-button"><i class="bi bi-check2"></i> Lưu sản phẩm</button></div>
    </form>
</div>
