<div class="page-heading">
    <div>
        <h1>Sửa danh mục</h1>
        <p class="text-muted mb-0">Cập nhật thông tin danh mục sản phẩm.</p>
    </div>
</div>

<?php if (!empty($error)): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
    </div>

<?php elseif (!empty($category)): ?>

    <div class="card">
        <div class="card-body">

            <form action="index.php?page=category&action=update"
                  method="POST">

                <input type="hidden"
                       name="id"
                       value="<?= (int)$category->id ?>">

                <div class="mb-3">
                    <label class="form-label">Tên danh mục</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($category->name, ENT_QUOTES, "UTF-8") ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>

                    <input type="text"
                           name="slug"
                           class="form-control"
                           value="<?= htmlspecialchars($category->slug ?? "", ENT_QUOTES, "UTF-8") ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"><?= htmlspecialchars($category->description ?? "", ENT_QUOTES, "UTF-8") ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>

                    <select name="status" class="form-select">
                        <option value="1"
                            <?= $category->status == 1 ? "selected" : "" ?>>
                            Hoạt động
                        </option>

                        <option value="0"
                            <?= $category->status == 0 ? "selected" : "" ?>>
                            Ẩn
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Lưu thay đổi
                </button>

                <a href="index.php?page=category"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

<?php endif; ?>