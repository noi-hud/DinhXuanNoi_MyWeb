<?php
// Mục menu: page => tên hiển thị
$menuItems = [
    "dashboard" => "Tổng quan",
    "category" => "Quản lý danh mục",
    "brand" => "Quản lý thương hiệu",
    "product" => "Quản lý sản phẩm",
    "user" => "Quản lý người dùng",
];
$currentPage = $_GET["page"] ?? "dashboard";
?>
<div class="list-group list-group-flush">
    <?php foreach ($menuItems as $key => $label): ?>
        <a href="index.php?page=<?= $key ?>"
           class="list-group-item list-group-item-action <?= $currentPage === $key ? "active" : "" ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>
