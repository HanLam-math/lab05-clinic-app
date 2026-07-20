<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?= e($title ?? 'Clinic App Lab05') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="/patients">Quản lý Bệnh nhân</a>
        <a href="/patients/create">+ Thêm Bệnh nhân</a>
        <a href="/health">Health Check</a>
    </nav>
    <main class="container">
        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error = flash_get('error')): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </main>
</body>
</html>