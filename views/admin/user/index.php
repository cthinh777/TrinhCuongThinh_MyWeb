<div class="page-heading">
    <div>
        <h1>Quản lý người dùng</h1>
        <p class="text-muted mb-0">Danh sách tài khoản người dùng.</p>
    </div><span class="badge text-bg-primary">Tổng: <?= count($users) ?></span>
</div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$users): ?><tr>
                        <td colspan="6" class="text-center text-muted">Chưa có người dùng.</td>
                    </tr><?php else: foreach ($users as $user): ?><tr>
                            <td><?= (int)$user->id ?></td>
                            <td><?= htmlspecialchars($user->fullname, ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($user->username, ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($user->email, ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($user->role, ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= ((int)$user->status === 1) ? '<span class="badge text-bg-success">Hoạt động</span>' : '<span class="badge text-bg-secondary">Khóa</span>' ?></td>
                        </tr><?php endforeach;
                                                                                                                        endif; ?>
            </tbody>
        </table>
    </div><?php endif; ?>