<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div class="me-auto d-flex flex-wrap gap-1">
        <?php foreach ($tipovi as $t): ?>
            <span class="chip chip-nema"><?= e($t['tip']) ?> · <?= (int)$t['kolicina'] ?></span>
        <?php endforeach; ?>
    </div>
    <button class="btn btn-light border" data-bs-toggle="modal" data-bs-target="#tipModal">
        <i class="bi bi-tag me-1"></i> Novi tip
    </button>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#proizvodModal">
        <i class="bi bi-plus-lg me-1"></i> Novi proizvod
    </button>
</div>

<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th>Slika</th><th>Naziv</th><th>Tip</th><th>Barkod</th>
                    <th class="text-end">Poč. vrij.</th><th class="text-end">Knjig. vrij.</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($proizvodi)): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Nema proizvoda.</td></tr>
                <?php endif; ?>
                <?php foreach ($proizvodi as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['slika'])): ?>
                                <img src="<?= asset('images/' . $p['slika']) ?>" alt="" width="42" height="42" class="rounded object-fit-cover">
                            <?php else: ?>
                                <span class="avatar-circle"><i class="bi bi-box"></i></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= e($p['naziv']) ?></td>
                        <td><span class="chip chip-nema"><?= e($p['tip']) ?></span></td>
                        <td class="font-monospace small"><?= e($p['barkod']) ?></td>
                        <td class="text-end"><?= number_format((float)$p['pocetna_vrij'], 2, ',', '.') ?> €</td>
                        <td class="text-end"><?= number_format((float)$p['vrij_knjig'], 2, ',', '.') ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: novi proizvod -->
<div class="modal fade" id="proizvodModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('admin/proizvodi') ?>" enctype="multipart/form-data">
            <div class="modal-header"><h5 class="modal-title">Novi proizvod</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Naziv</label>
                        <input type="text" name="naziv" class="form-control" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Tip</label>
                        <select name="tip" class="form-select" required>
                            <?php foreach ($tipovi as $t): ?>
                                <option value="<?= (int)$t['tip_id'] ?>"><?= e($t['tip']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Opis</label>
                        <textarea name="opis" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Količina</label>
                        <input type="number" name="kolicina" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Vrijednost (€)</label>
                        <input type="number" step="0.01" name="vrij" class="form-control" value="1" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Koeficijent</label>
                        <input type="number" step="0.01" name="koef" class="form-control" value="0.8" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Učionica</label>
                        <select name="ucionica" class="form-select" required>
                            <?php foreach ($ucionice as $u): ?>
                                <option value="<?= (int)$u['id'] ?>"><?= e($u['oznaka']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Slika (JPG/PNG)</label>
                        <input type="file" name="slika" class="form-control" accept="image/png,image/jpeg">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Odustani</button>
                <button type="submit" name="dodaj_proizvod" value="1" class="btn btn-primary">Spremi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: novi tip -->
<div class="modal fade" id="tipModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('admin/proizvodi') ?>">
            <div class="modal-header"><h5 class="modal-title">Novi tip proizvoda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label small fw-semibold">Naziv tipa</label>
                <input type="text" name="tip_naziv" class="form-control" placeholder="npr. Projektor" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Odustani</button>
                <button type="submit" name="dodaj_tip" value="1" class="btn btn-primary">Spremi</button>
            </div>
        </form>
    </div>
</div>
