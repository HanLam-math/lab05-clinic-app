<?php ob_start(); ?>
<h1>Quản lý Bệnh nhân</h1>

<form method="get" action="/patients" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm tên, email, sđt..." style="width: 250px; margin: 0;">
    
    <!-- Điểm cộng: Filter theo Status -->
    <select name="status_filter" style="width: 150px; margin: 0;">
        <option value="">Tất cả trạng thái</option>
        <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>
    
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <button type="submit" class="btn primary">Lọc / Tìm kiếm</button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th><a href="/patients?<?= e(query_string(['sort' => 'name', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) ?>">Họ Tên</a></th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Giới tính</th>
            <th>Trạng thái</th>
            <th><a href="/patients?<?= e(query_string(['sort' => 'created_at', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) ?>">Ngày tạo</a></th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= e($p['id']) ?></td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['email']) ?></td>
            <td><?= e($p['phone']) ?></td>
            <td><?= e($p['gender']) ?></td>
            <td><span class="badge"><?= e($p['status']) ?></span></td>
            <td><?= e($p['created_at']) ?></td>
            <td>
                <a href="/patients/edit?id=<?= e($p['id']) ?>" class="link">Sửa</a> |
                <form method="post" action="/patients/delete" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                    <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                    <button type="submit" class="link danger">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/patients?<?= e(query_string(['page' => $page - 1])) ?>">Trước</a>
    <?php endif; ?>
    
    <span>Trang <?= e($page) ?> / <?= e($totalPages) ?></span>
    
    <?php if ($page < $totalPages): ?>
        <a href="/patients?<?= e(query_string(['page' => $page + 1])) ?>">Sau</a>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Danh sách Bệnh nhân';
require __DIR__ . '/../layout.php';