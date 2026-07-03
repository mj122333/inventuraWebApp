<?php
$flashSuccess = flash('success');
?><!doctype html>
<html lang="hr">
<head>
    <?php require dirname(__DIR__) . '/partials/head.php'; ?>
    <title><?= e($title ?? 'Inventura') ?> · Inventura</title>
</head>
<body>
<div class="app-shell">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-main">
        <header class="topbar">
            <button class="btn btn-light border menu-toggle" id="menuToggle" aria-label="Izbornik">
                <i class="bi bi-list"></i>
            </button>
            <h1><?= e($title ?? '') ?></h1>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-light border" id="themeToggle" aria-label="Promijeni temu">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>
        </header>

        <main class="content">
            <?= $content ?>
        </main>
    </div>
</div>

<?php if ($flashSuccess): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            toast: true, position: 'bottom-end', icon: 'success',
            title: <?= json_encode(strip_tags($flashSuccess)) ?>,
            showConfirmButton: false, timer: 3200, timerProgressBar: true
        });
    });
</script>
<?php endif; ?>

<script>
    // Prebacivanje teme
    (function () {
        const btn = document.getElementById('themeToggle');
        const icon = btn.querySelector('i');
        const sync = t => icon.className = t === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        sync(document.documentElement.getAttribute('data-bs-theme'));
        btn.addEventListener('click', () => {
            const t = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', t);
            localStorage.setItem('theme', t);
            sync(t);
        });
    })();

    // Mobilni sidebar
    (function () {
        const sb = document.getElementById('appSidebar');
        const bd = document.getElementById('sidebarBackdrop');
        const tg = document.getElementById('menuToggle');
        const open = () => { sb.classList.add('open'); bd.classList.add('show'); };
        const close = () => { sb.classList.remove('open'); bd.classList.remove('show'); };
        tg && tg.addEventListener('click', open);
        bd && bd.addEventListener('click', close);
    })();
</script>
</body>
</html>
