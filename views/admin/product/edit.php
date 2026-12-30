<div class="page-heading mb-4">
    <div>
        <h1>Sửa sản phẩm</h1>
        <p class="text-muted mb-0">Cập nhật thông tin sản phẩm.</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<?php if ($product !== null): ?>
<form method="post" enctype="multipart/form-data" action="index.php?page=product&action=edit&id=<?= (int)$product->id ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="sku" class="form-label">Mã SKU</label>
            <input type="text" class="form-control" id="sku" name="sku" maxlength="50" value="<?= htmlspecialchars($product->sku ?? "", ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div class="col-md-6">
            <label for="name" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" maxlength="200" required value="<?= htmlspecialchars($product->name, ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div class="col-md-6">
            <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category->id ?>" <?= (int)$product->category_id === (int)$category->id ? "selected" : "" ?>><?= htmlspecialchars($category->name, ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="brand_id" class="form-label">Thương hiệu</label>
            <select class="form-select" id="brand_id" name="brand_id">
                <option value="0">-- Không chọn --</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int)$brand->id ?>" <?= (int)$product->brand_id === (int)$brand->id ? "selected" : "" ?>><?= htmlspecialchars($brand->name, ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label for="price" class="form-label">Giá bán (đ) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required value="<?= htmlspecialchars((string)$product->price, ENT_QUOTES, "UTF-8") ?>">
        </div>
        <div class="col-md-4">
            <label for="sale_price" class="form-label">Giá khuyến mãi (đ)</label>
            <input type="number" class="form-control" id="sale_price" name="sale_price" min="0" step="0.01" value="<?= $product->sale_price !== null ? htmlspecialchars((string)$product->sale_price, ENT_QUOTES, "UTF-8") : "" ?>">
        </div>
        <div class="col-md-4">
            <label for="quantity" class="form-label">Số lượng <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" required value="<?= (int)$product->quantity ?>">
        </div>
        <div class="col-12">
            <label for="image" class="form-label">Ảnh sản phẩm mới</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted">Để trống nếu muốn giữ ảnh hiện tại. JPG, PNG hoặc WEBP; tối đa 2 MB.</small>
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($product->description ?? "", ENT_QUOTES, "UTF-8") ?></textarea>
        </div>
        <div class="col-md-6">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-select" id="status" name="status">
                <option value="1" <?= (int)$product->status === 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= (int)$product->status === 0 ? "selected" : "" ?>>Ẩn</option>
            </select>
        </div>
        <div class="col-md-6 d-flex align-items-end pb-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= (int)$product->is_featured === 1 ? "checked" : "" ?>>
                <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
    </div>
</form>
<?php endif; ?>
