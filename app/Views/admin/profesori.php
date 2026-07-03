<?php $invite = flash('invite'); ?>

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="<?= url('admin/invite') ?>" class="btn btn-primary ms-auto">
        <i class="bi bi-person-plus me-1"></i> Generiraj pozivni kod
    </a>
</div>

<?php if ($invite): ?>
    <div class="alert alert-success d-flex align-items-center gap-2">
        <i class="bi bi-check-circle"></i>
        Pozivni kod: <code class="fs-6"><?= e($invite) ?></code>
        <button class="btn btn-sm btn-light border ms-2" onclick="navigator.clipboard.writeText('<?= e($invite) ?>')">
            <i class="bi bi-clipboard"></i> Kopiraj
        </button>
    </div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($korisnici as $k): ?>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="avatar-circle"><?= e(mb_strtoupper(mb_substr($k['ime'], 0, 1))) ?></span>
                        <div class="min-w-0">
                            <a href="<?= url('admin/evidencija?p=' . (int)$k['id'] . '&i=' . (int)$zadnjaInventura) ?>"
                               class="fw-semibold text-body text-decoration-none d-block text-truncate">
                                <?= e($k['ime'] . ' ' . $k['prezime']) ?>
                            </a>
                            <small class="text-secondary">@<?= e($k['username']) ?></small>
                        </div>
                        <span class="badge ms-auto <?= $k['role'] === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' ?>">
                            <?= e($k['role']) ?>
                        </span>
                    </div>
                    <?php if ((int)$k['id'] !== $jaId): ?>
                        <button class="btn btn-sm btn-outline-primary w-100"
                                onclick="changeRole(<?= (int)$k['id'] ?>, '<?= $k['role'] === 'admin' ? 'user' : 'admin' ?>')">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            <?= $k['role'] === 'admin' ? 'Postavi kao korisnika' : 'Postavi kao admina' ?>
                        </button>
                    <?php else: ?>
                        <div class="text-secondary small text-center py-1">(vaš račun)</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
    function changeRole(id, role) {
        fetch(<?= json_encode(url('api/change-role')) ?>, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'change_role', data: { id, role } })
        })
        .then(r => r.json())
        .then(() => location.reload())
        .catch(e => console.error(e));
    }
</script>
