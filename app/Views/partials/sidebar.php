<?php
use App\Core\Auth;

/** Aktivna ruta za isticanje stavke izbornika. */
$current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
if (BASE_URL !== '' && strpos('/' . $current, BASE_URL) === 0) {
    $current = trim(substr('/' . $current, strlen(BASE_URL)), '/');
}
$isActive = fn(string $route) => $current === $route ? 'active' : '';
$user = Auth::user();
?>
<aside class="sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <span class="logo-dot"><i class="bi bi-boxes"></i></span>
        <span>Inventura</span>
    </div>

    <nav class="flex-grow-1 overflow-auto">
        <a href="<?= url('home') ?>" class="nav-link-app <?= $isActive('home') ?: $isActive('') ?>">
            <i class="bi bi-house-door"></i> Početna
        </a>
        <a href="<?= url('scan') ?>" class="nav-link-app <?= $isActive('scan') ?>">
            <i class="bi bi-upc-scan"></i> Skeniranje
        </a>

        <?php if (Auth::isAdmin()): ?>
            <div class="sidebar-section">Administracija</div>
            <a href="<?= url('admin') ?>" class="nav-link-app <?= $isActive('admin') ?>">
                <i class="bi bi-speedometer2"></i> Nadzorna ploča
            </a>
            <a href="<?= url('admin/proizvodi') ?>" class="nav-link-app <?= $isActive('admin/proizvodi') ?>">
                <i class="bi bi-pc-display"></i> Proizvodi
            </a>
            <a href="<?= url('admin/ucionice') ?>" class="nav-link-app <?= $isActive('admin/ucionice') ?>">
                <i class="bi bi-door-open"></i> Učionice
            </a>
            <a href="<?= url('admin/profesori') ?>" class="nav-link-app <?= $isActive('admin/profesori') ?>">
                <i class="bi bi-people"></i> Profesori
            </a>
            <a href="<?= url('admin/evidencija') ?>" class="nav-link-app <?= $isActive('admin/evidencija') ?>">
                <i class="bi bi-list-check"></i> Evidencija
            </a>
            <a href="<?= url('admin/stanje') ?>" class="nav-link-app <?= $isActive('admin/stanje') ?>">
                <i class="bi bi-boxes"></i> Stanje
            </a>
            <a href="<?= url('admin/usporedba') ?>" class="nav-link-app <?= $isActive('admin/usporedba') ?>">
                <i class="bi bi-arrow-left-right"></i> Usporedba
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= url('profile') ?>" class="nav-link-app <?= $isActive('profile') ?>">
            <span class="avatar-circle"><?= e(mb_strtoupper(mb_substr($user['ime'] ?? '?', 0, 1))) ?></span>
            <span class="text-truncate">
                <span class="d-block fw-semibold text-truncate"><?= e(($user['ime'] ?? '') . ' ' . ($user['prezime'] ?? '')) ?></span>
                <small class="text-secondary"><?= e($user['role'] ?? '') ?></small>
            </span>
        </a>
        <a href="<?= url('logout') ?>" class="nav-link-app text-danger">
            <i class="bi bi-box-arrow-right"></i> Odjava
        </a>
    </div>
</aside>
