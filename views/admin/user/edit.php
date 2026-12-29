<h2>Cập nhật người dùng</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($user !== null): ?>
    <form method="POST" action="index.php?page=user&action=update">
        <input type="hidden" name="id" value="<?= $user->id ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" required
                       value="<?= htmlspecialchars($user->fullname) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" required
                       value="<?= htmlspecialchars($user->username) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required
                       value="<?= htmlspecialchars($user->email) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <!-- Không hiển thị mật khẩu hoặc hash. Để trống nghĩa là giữ nguyên mật khẩu cũ. -->
                <input type="password" name="password" class="form-control" minlength="6"
                       autocomplete="new-password" placeholder="Để trống nếu không đổi mật khẩu">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($user->phone ?? "") ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-control"
                       value="<?= htmlspecialchars($user->address ?? "") ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select">
                    <?php foreach (["admin" => "Quản trị viên", "staff" => "Nhân viên", "customer" => "Khách hàng"] as $value => $text): ?>
                        <option value="<?= $value ?>" <?= $user->role === $value ? "selected" : "" ?>><?= $text ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= $user->status == 1 ? "selected" : "" ?>>Hoạt động</option>
                    <option value="0" <?= $user->status == 0 ? "selected" : "" ?>>Bị khóa</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
    </form>
<?php endif; ?>
