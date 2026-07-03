<?php use App\Core\Auth; $u = Auth::user(); ?>

<div class="mb-4">
    <h2 class="h4 fw-bold mb-1">Dobrodošli, <?= e($u['ime'] ?? '') ?> 👋</h2>
    <p class="text-secondary mb-0">Pregled sustava za vođenje inventure.</p>
</div>

<?php if ($inventuraAktivna): ?>
    <div class="card bg-brand-soft border-0 mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <span class="chip chip-live"><i class="bi bi-broadcast"></i> Inventura u tijeku</span>
            <span class="text-secondary small">Započeta: <?= e($pocetak) ?></span>
            <a href="<?= url('scan') ?>" class="btn btn-primary btn-sm ms-auto">
                <i class="bi bi-upc-scan me-1"></i> Skeniraj
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-secondary d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-pause-circle"></i> Trenutno nema aktivne inventure.
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card stat-card card-hover h-100">
            <div class="card-body">
                <div class="stat-label">Proizvodi</div>
                <div class="stat-value"><?= (int)$brojProizvoda ?></div>
                <i class="bi bi-pc-display stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card stat-card card-hover h-100">
            <div class="card-body">
                <div class="stat-label">Učionice</div>
                <div class="stat-value"><?= (int)$brojUcionica ?></div>
                <i class="bi bi-door-open stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <a href="<?= url('scan') ?>" class="card stat-card card-hover h-100 text-decoration-none">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="stat-label">Brza akcija</div>
                <div class="h5 fw-bold mb-0 text-brand"><i class="bi bi-upc-scan me-1"></i> Skeniraj opremu</div>
                <i class="bi bi-arrow-right-circle stat-icon"></i>
            </div>
        </a>
    </div>
</div>
