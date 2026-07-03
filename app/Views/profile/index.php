<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body text-center p-4">
                <span class="avatar-circle mx-auto mb-3" style="width:72px;height:72px;font-size:1.8rem;">
                    <?= e(mb_strtoupper(mb_substr($user['ime'] ?? '?', 0, 1))) ?>
                </span>
                <h2 class="h5 fw-bold mb-0"><?= e(($user['ime'] ?? '') . ' ' . ($user['prezime'] ?? '')) ?></h2>
                <p class="text-secondary mb-2">@<?= e($user['username'] ?? '') ?></p>
                <span class="badge text-bg-primary"><?= e($user['role'] ?? '') ?></span>
                <hr>
                <div class="text-start small text-secondary">
                    <div class="d-flex justify-content-between py-1">
                        <span>E-mail</span><span class="text-body"><?= e($user['email'] ?? '') ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Registriran</span><span class="text-body"><?= e($user['datum_registracije'] ?? '') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="h6 fw-bold mb-3">Uredi podatke</h3>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success py-2 small"><?= e($success) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= url('profile') ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ime</label>
                            <input type="text" name="ime" class="form-control" value="<?= e($user['ime'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Prezime</label>
                            <input type="text" name="prezime" class="form-control" value="<?= e($user['prezime'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Korisničko ime</label>
                            <input type="text" name="username" class="form-control" value="<?= e($user['username'] ?? '') ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="update_user" value="1" class="btn btn-primary mt-3">
                        <i class="bi bi-check2 me-1"></i> Spremi promjene
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
