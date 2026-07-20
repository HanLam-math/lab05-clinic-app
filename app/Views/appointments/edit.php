<?php ob_start(); ?>
<h1>Sửa Lịch hẹn</h1>
<form method="post" action="/appointments/update" class="card form-card">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    
    <label>Mã lịch hẹn</label>
    <input type="text" name="appointment_code" value="<?= e($old['appointment_code'] ?? '') ?>">
    
    <label>Tên bệnh nhân</label>
    <input type="text" name="patient_name" value="<?= e($old['patient_name'] ?? '') ?>">
    
    <label>Email</label>
    <input type="email" name="patient_email" value="<?= e($old['patient_email'] ?? '') ?>">
    
    <label>Ngày giờ hẹn</label>
    <input type="datetime-local" name="appointment_date" value="<?= e($old['appointment_date'] ?? '') ?>">
    
    <label>Trạng thái</label>
    <select name="status">
        <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= ($old['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Ghi chú</label>
    <textarea name="note"><?= e($old['note'] ?? '') ?></textarea>

    <button class="btn primary" type="submit">Cập nhật</button>
</form>
<?php
$content = ob_get_clean();
$title = 'Sửa Lịch hẹn';
require __DIR__ . '/../layout.php';