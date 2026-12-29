<div class="page-heading">
    <div><h1>Quản lý danh mục</h1><p class="text-muted mb-0">Danh sách danh mục sản phẩm.</p></div>
    <span class="badge text-bg-primary">Tổng: <?= count($categories) ?></span>
</div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php else: ?>
<div class="table-responsive"><table class="table table-bordered table-hover align-middle">
<thead class="table-light"><tr><th>ID</th><th>Tên danh mục</th><th>Slug</th><th>Trạng thái</th></tr></thead><tbody>
<?php if (!$categories): ?><tr><td colspan="4" class="text-center text-muted">Chưa có danh mục.</td></tr><?php else: foreach ($categories as $category): ?>
<tr><td><?= (int)$category->id ?></td><td><?= htmlspecialchars($category->name, ENT_QUOTES, "UTF-8") ?></td><td><?= htmlspecialchars($category->slug ?? "", ENT_QUOTES, "UTF-8") ?></td><td><?= ((int)$category->status === 1) ? '<span class="badge text-bg-success">Hoạt động</span>' : '<span class="badge text-bg-secondary">Ẩn</span>' ?></td></tr>
<?php endforeach; endif; ?></tbody></table></div><?php endif; ?>
