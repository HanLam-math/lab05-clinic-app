<?php ob_start(); ?>
<h1>Thêm Lịch hẹn mới</h1>
<form method="post" action="/appointments/store" class="card form-card">
    <label>Mã lịch hẹn</label>
    <input type="text" name="appointment_code" value="<?= e($old['appointment_code'] ?? '') ?>">
    <?php if (!empty($errors['appointment_code'])): ?><div class="error-text"><?= e($errors['appointment_code']) ?></div><?php endif; ?>

    <label>Tên bệnh nhân</label>
    <input type="text" name="patient_name" value="<?= e($old['patient_name'] ?? '') ?>">
    
    <label>Email bệnh nhân</label>
    <input type="email" name="patient_email" value="<?= e($old['patient_email'] ?? '') ?>">
    
    <label>Ngày giờ hẹn</label>
    <input type="datetime-local" name="appointment_date" value="<?= e($old['appointment_date'] ?? '') ?>">
    
    <label>Trạng thái</label>
    <select name="status">
        <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= ($old['status'] ?? 'pending') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Ghi chú</label>
    <textarea name="note"><?= e($old['note'] ?? '') ?></textarea>

    <button class="btn primary" type="submit">Lưu</button>
    <a href="/appointments" class="btn" style="background: #e2e8f0;">Quay lại</a>
</form>
<?php
$content = ob_get_clean();
$title = 'Tạo Lịch hẹn';
require __DIR__ . '/../layout.php';