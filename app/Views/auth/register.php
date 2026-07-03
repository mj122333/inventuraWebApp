<div class="card auth-card">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold mb-3">Registracija</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success py-2 small"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('register') ?>">
            <div class="row g-2">
                <div class="col-6 mb-2">
                    <label class="form-label small fw-semibold">Ime</label>
                    <input type="text" name="ime" class="form-control" value="<?= e($data['ime'] ?? '') ?>" required>
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label small fw-semibold">Prezime</label>
                    <input type="text" name="prezime" class="form-control" value="<?= e($data['prezime'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Korisničko ime</label>
                <input type="text" name="username" class="form-control" value="<?= e($data['username'] ?? '') ?>" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold">E-mail</label>
                <input type="email" name="email" class="form-control" value="<?= e($data['email'] ?? '') ?>" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Lozinka</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
                <div class="form-text small">Najmanje 8 znakova.</div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Pozivni kod <span class="text-secondary fw-normal">(nije obavezno)</span></label>
                <input type="text" name="kod" class="form-control" placeholder="npr. a1b2c3d4">
            </div>
            <button type="submit" class="btn btn-primary w-100">Registriraj se</button>
        </form>

        <p class="text-center small text-secondary mt-3 mb-0">
            Već imate račun? <a href="<?= url('login') ?>" class="text-brand fw-semibold">Prijavite se</a>
        </p>
    </div>
</div>
