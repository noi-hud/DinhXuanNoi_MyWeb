<?php
// Minh họa Output Buffering (bộ đệm đầu ra) với 3 trường hợp.

// Trường hợp 1: nội dung echo bị giữ lại trong bộ đệm, lấy ra bằng ob_get_clean()
ob_start();
echo "<p>Nội dung này nằm trong bộ đệm.</p>";
$content1 = ob_get_clean();

// Trường hợp 2: lưu vào biến rồi mới in ra, có thể xử lý chuỗi trước khi in
ob_start();
echo "xin chào output buffering";
$content2 = strtoupper(ob_get_clean());

// Trường hợp 3: nạp file view vào biến (cách layout main.php hoạt động)
$title = "Trường hợp 3";
ob_start();
?>
<p>Đây là nội dung view, được lưu vào biến $content3.</p>
<?php
$content3 = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Test Output Buffering</title></head>
<body>
<h2>Test Output Buffering</h2>
<h3>Trường hợp 1</h3><?= $content1 ?>
<h3>Trường hợp 2</h3><p><?= $content2 ?></p>
<h3><?= $title ?></h3><?= $content3 ?>
</body>
</html>
