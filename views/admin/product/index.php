<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý sản phẩm</h2>
</div>

<div class="alert alert-secondary">
    Lab 06 mới hiển thị danh sách. Chức năng thêm, sửa, xóa và upload hình ảnh sẽ làm ở Lab 07.
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<p>Số lượng sản phẩm: <?= count($products) ?></p>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Thương hiệu</th>
                <th class="text-end">Giá bán</th>
                <th class="text-end">Giá khuyến mãi</th>
                <th class="text-center">Tồn kho</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->id ?></td>
                    <td><?= htmlspecialchars($product->sku ?? "") ?></td>
                    <td><?= htmlspecialchars($product->name) ?></td>
                    <td><?= htmlspecialchars($product->categoryName ?? "") ?></td>
                    <td><?= htmlspecialchars($product->brandName ?? "") ?></td>
                    <td class="text-end"><?= number_format($product->price, 0, ",", ".") ?> đ</td>
                    <td class="text-end">
                        <?= $product->salePrice !== null ? number_format($product->salePrice, 0, ",", ".") . " đ" : "" ?>
                    </td>
                    <td class="text-center"><?= $product->quantity ?></td>
                    <td><?= $product->isFeatured == 1 ? "Có" : "Không" ?></td>
                    <td><?= $product->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($products) === 0): ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">Chưa có sản phẩm nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
