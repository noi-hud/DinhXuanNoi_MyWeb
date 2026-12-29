<?php

ob_start();
echo "<p>Nội dung này nằm trong bộ đệm.</p>";
$content1 = ob_get_clean();


ob_start();
echo "xin chào output buffering";
$content2 = strtoupper(ob_get_clean());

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
