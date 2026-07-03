<div class="card auth-card">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold mb-3">Prijava</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('login') ?>">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Korisničko ime</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" value="<?= e($username ?? '') ?>" autofocus required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Lozinka</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Prijavi se</button>
        </form>

        <p class="text-center small text-secondary mt-3 mb-0">
            Nemate račun? <a href="<?= url('register') ?>" class="text-brand fw-semibold">Registrirajte se</a>
        </p>
    </div>
</div>
