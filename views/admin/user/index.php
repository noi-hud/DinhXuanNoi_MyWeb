<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">
        Thêm người dùng
    </a>
</div>

<?php require __DIR__ . "/../layouts/alert.php"; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<p>Số lượng người dùng: <?= count($users) ?></p>

<?php
// Tên hiển thị và màu của vai trò
$roleLabels = ["admin" => ["Quản trị viên", "danger"], "staff" => ["Nhân viên", "primary"], "customer" => ["Khách hàng", "secondary"]];
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Họ và tên</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Điện thoại</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <?php [$roleText, $roleColor] = $roleLabels[$user->role] ?? [$user->role, "secondary"]; ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= htmlspecialchars($user->fullname) ?></td>
                    <td><?= htmlspecialchars($user->username) ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td><?= htmlspecialchars($user->phone ?? "") ?></td>
                    <td><span class="badge text-bg-<?= $roleColor ?>"><?= htmlspecialchars($roleText) ?></span></td>
                    <td><?= $user->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
                    <td>
                        <a href="index.php?page=user&action=edit&id=<?= $user->id ?>"
                           class="btn btn-warning btn-sm">
                            Sửa
                        </a>
                        <form method="POST" action="index.php?page=user&action=delete"
                              class="d-inline"
                              onsubmit="return confirm('Bạn có muốn xóa người dùng này?')">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($users) === 0): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">Chưa có người dùng nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
