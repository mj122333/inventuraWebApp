<!doctype html>
<html lang="hr">
<head>
    <?php require dirname(__DIR__) . '/partials/head.php'; ?>
    <title><?= e($title ?? 'Inventura') ?> · Inventura</title>
</head>
<body>
<div class="auth-wrap">
    <div class="text-center">
        <?= $content ?>
    </div>
</div>
</body>
</html>
