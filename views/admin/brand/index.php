<div class="page-heading">
    <div>
        <h1>Quản lý thương hiệu</h1>
        <p class="text-muted mb-0">Danh sách thương hiệu.</p>
    </div><span class="badge text-bg-primary">Tổng: <?= count($brands) ?></span>
</div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên thương hiệu</th>
                    <th>Slug</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$brands): ?><tr>
                        <td colspan="4" class="text-center text-muted">Chưa có thương hiệu.</td>
                    </tr><?php else: foreach ($brands as $brand): ?><tr>
                            <td><?= (int)$brand->id ?></td>
                            <td><?= htmlspecialchars($brand->name, ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($brand->slug ?? "", ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= ((int)$brand->status === 1) ? '<span class="badge text-bg-success">Hoạt động</span>' : '<span class="badge text-bg-secondary">Ẩn</span>' ?></td>
                        </tr><?php endforeach;
                                                                                                                        endif; ?>
            </tbody>
        </table>
    </div><?php endif; ?>