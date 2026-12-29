<h2>Thêm người dùng</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?page=user&action=store">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullname" class="form-control" required
                   value="<?= htmlspecialchars($old["fullname"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required
                   value="<?= htmlspecialchars($old["username"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required
                   value="<?= htmlspecialchars($old["email"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required minlength="6"
                   autocomplete="new-password">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($old["phone"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($old["address"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <?php foreach (["admin" => "Quản trị viên", "staff" => "Nhân viên", "customer" => "Khách hàng"] as $value => $text): ?>
                    <option value="<?= $value ?>" <?= ($old["role"] ?? "customer") === $value ? "selected" : "" ?>><?= $text ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= ($old["status"] ?? 1) == 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= ($old["status"] ?? 1) == 0 ? "selected" : "" ?>>Bị khóa</option>
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>
