<?php
// Thông báo kết quả thao tác, dựa vào tham số ?mess=... trên URL.
// Không hiển thị gì khi mở danh sách lần đầu (không có tham số mess).
$messages = [
    "created" => ["success", "Thêm mới thành công."],
    "updated" => ["success", "Cập nhật thành công."],
    "deleted" => ["success", "Xóa thành công."],
    "delete_failed" => ["danger", "Không thể xóa. Dữ liệu không tồn tại hoặc đang được sử dụng."],
];
$mess = $_GET["mess"] ?? "";
?>
<?php if (isset($messages[$mess])): ?>
    <div class="alert alert-<?= $messages[$mess][0] ?>">
        <?= $messages[$mess][1] ?>
    </div>
<?php endif; ?>
