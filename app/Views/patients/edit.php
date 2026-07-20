<?php ob_start(); ?>
<h1>Sửa thông tin Bệnh nhân</h1>
<form method="post" action="/patients/update" class="card form-card">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    
    <label>Họ và Tên</label>
    <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>">
    <?php if (!empty($errors['name'])): ?><div class="error-text"><?= e($errors['name']) ?></div><?php endif; ?>

    <label>Email</label>
    <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>">
    <?php if (!empty($errors['email'])): ?><div class="error-text"><?= e($errors['email']) ?></div><?php endif; ?>

    <label>Số điện thoại</label>
    <input type="text" name="phone" value="<?= e($old['phone'] ?? '') ?>">
    <?php if (!empty($errors['phone'])): ?><div class="error-text"><?= e($errors['phone']) ?></div><?php endif; ?>

    <label>Giới tính</label>
    <select name="gender">
        <option value="male" <?= ($old['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
        <option value="female" <?= ($old['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
        <option value="other" <?= ($old['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
    </select>

    <label>Trạng thái</label>
    <select name="status">
        <option value="active" <?= ($old['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>

    <div style="margin-top: 10px;">
        <button class="btn primary" type="submit">Cập nhật</button>
        <a class="btn" href="/patients" style="background: #e2e8f0; color: #0f172a;">Quay lại</a>
    </div>
</form>
<?php
$content = ob_get_clean();
$title = 'Sửa Bệnh nhân';
require __DIR__ . '/../layout.php';