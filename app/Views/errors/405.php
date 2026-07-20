<?php ob_start(); ?>
<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 80px; margin: 0; color: #d97706;">405</h1>
    <h2>Phương thức không hợp lệ</h2>
    <p style="color: #64748b;">Hành động này không được phép thực hiện thông qua đường dẫn này.</p>
    <a href="/patients" class="btn primary" style="margin-top: 20px;">Quay lại trang chủ</a>
</div>
<?php
$content = ob_get_clean();
$title = '405 - Phương thức không hợp lệ';
require __DIR__ . '/../layout.php';