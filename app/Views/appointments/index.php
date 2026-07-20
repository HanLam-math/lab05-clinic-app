<?php ob_start(); ?>
<h1>Quản lý Lịch hẹn</h1>
<a href="/appointments/create" class="btn primary">+ Thêm Lịch hẹn</a>

<form method="get" action="/appointments" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Mã APT, tên, email..." style="width: 250px;">
    <select name="status_filter">
        <option value="">Tất cả trạng thái</option>
        <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn primary">Lọc</button>
</form>

<table>
    <thead>
        <tr>
            <th>Mã</th>
            <th>Bệnh nhân</th>
            <th>Ngày hẹn</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td><?= e($a['appointment_code']) ?></td>
            <td><?= e($a['patient_name']) ?></td>
            <td><?= e($a['appointment_date']) ?></td>
            <td><span class="badge"><?= e($a['status']) ?></span></td>
            <td>
                <a href="/appointments/edit?id=<?= e($a['id']) ?>" class="link">Sửa</a> |
                <form method="post" action="/appointments/delete" class="inline" onsubmit="return confirm('Xóa lịch này?')">
                    <input type="hidden" name="id" value="<?= e($a['id']) ?>">
                    <button type="submit" class="link danger">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php if ($page > 1): ?> <a href="/appointments?<?= e(query_string(['page' => $page - 1])) ?>">Trước</a> <?php endif; ?>
    <span>Trang <?= e($page) ?> / <?= e($totalPages) ?></span>
    <?php if ($page < $totalPages): ?> <a href="/appointments?<?= e(query_string(['page' => $page + 1])) ?>">Sau</a> <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Lịch hẹn';
require __DIR__ . '/../layout.php';