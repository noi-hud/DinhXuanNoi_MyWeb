<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý danh mục</h2>
    <a href="index.php?page=category&action=create" class="btn btn-primary">
        Thêm danh mục
    </a>
</div>

<?php require __DIR__ . "/../layouts/alert.php"; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<p>Số lượng danh mục: <?= count($categories) ?></p>

<table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Slug</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category->id ?></td>
                <td><?= htmlspecialchars($category->name) ?></td>
                <td><?= htmlspecialchars($category->slug ?? "") ?></td>
                <td>
                    <?= $category->status == 1
                        ? "Hoạt động"
                        : "Ngừng hoạt động" ?>
                </td>
                <td>
                    <a href="index.php?page=category&action=edit&id=<?= $category->id ?>"
                       class="btn btn-warning btn-sm">
                        Sửa
                    </a>
                    <form method="POST" action="index.php?page=category&action=delete"
                          class="d-inline"
                          onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                        <input type="hidden" name="id" value="<?= $category->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">
                            Xóa
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (count($categories) === 0): ?>
            <tr>
                <td colspan="5" class="text-center text-muted">Chưa có danh mục nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
