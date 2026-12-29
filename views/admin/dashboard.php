<h2>Tổng quan</h2>
<div class="alert alert-info">
    Chào mừng bạn đến với hệ thống quản trị Nội Tea.
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php
// Thông tin các thẻ thống kê: [nhãn, số lượng, liên kết, màu]
$cards = [
    ["Danh mục", $stats["categories"], "category", "primary"],
    ["Thương hiệu", $stats["brands"], "brand", "success"],
    ["Sản phẩm", $stats["products"], "product", "warning"],
    ["Người dùng", $stats["users"], "user", "danger"],
];
?>
<div class="row g-3">
    <?php foreach ($cards as [$label, $number, $page, $color]): ?>
        <div class="col-sm-6 col-lg-3">
            <a href="index.php?page=<?= $page ?>" class="text-decoration-none">
                <div class="card border-<?= $color ?> h-100 stat-card">
                    <div class="card-body">
                        <div class="text-muted"><?= $label ?></div>
                        <div class="display-5 fw-bold text-<?= $color ?>"><?= (int)$number ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
