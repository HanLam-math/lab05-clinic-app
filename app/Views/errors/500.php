<?php ob_start(); ?>
<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 80px; margin: 0; color: #dc2626;">500</h1>
    <h2>Lỗi hệ thống</h2>
    <p style="color: #64748b;">Đã có lỗi nghiêm trọng xảy ra trên máy chủ (ví dụ: mất kết nối Database). Vui lòng thử lại sau.</p>
    <a href="/patients" class="btn primary" style="margin-top: 20px;">Thử lại</a>
</div>
<?php
$content = ob_get_clean();
$title = '500 - Lỗi hệ thống';
require __DIR__ . '/../layout.php';