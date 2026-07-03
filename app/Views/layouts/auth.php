<?php
$flashSuccess = flash('success');
?><!doctype html>
<html lang="hr">
<head>
    <?php require dirname(__DIR__) . '/partials/head.php'; ?>
    <title><?= e($title ?? 'Prijava') ?> · Inventura</title>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <span class="logo-dot d-inline-grid mb-2" style="width:52px;height:52px;font-size:1.6rem;">
                <i class="bi bi-boxes"></i>
            </span>
            <h1 class="h4 fw-bold mb-0">Inventura</h1>
            <p class="text-secondary small">Sustav za vođenje inventure opreme</p>
        </div>
        <?= $content ?>
    </div>
</div>
</body>
</html>
