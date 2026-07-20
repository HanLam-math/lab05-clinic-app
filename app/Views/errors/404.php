<?php ob_start(); ?>
<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 80px; margin: 0; color: #dc2626;">404</h1>
    <h2>Không tìm thấy trang</h2>
    <p style="color: #64748b;">Xin lỗi, đường dẫn bạn đang cố truy cập không tồn tại hoặc đã bị xóa.</p>
    <a href="/patients" class="btn primary" style="margin-top: 20px;">Quay lại trang chủ</a>
</div>
<?php
$content = ob_get_clean();
$title = '404 - Không tìm thấy trang';
require __DIR__ . '/../layout.php';