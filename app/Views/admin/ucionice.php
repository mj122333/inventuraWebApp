<div class="d-flex align-items-center gap-2 mb-3">
    <button class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#ucionicaModal">
        <i class="bi bi-plus-lg me-1"></i> Nova učionica
    </button>
</div>

<div class="row g-3">
    <?php if (empty($ucionice)): ?>
        <div class="col-12 text-center text-secondary py-4">Nema učionica.</div>
    <?php endif; ?>
    <?php foreach ($ucionice as $u): ?>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <h3 class="h5 fw-bold mb-1"><?= e($u['oznaka']) ?></h3>
                            <p class="text-secondary small mb-2"><?= e($u['opis']) ?></p>
                        </div>
                        <button class="btn btn-sm btn-light border edit-btn"
                                data-id="<?= (int)$u['id'] ?>"
                                data-oznaka="<?= e($u['oznaka']) ?>"
                                data-opis="<?= e($u['opis']) ?>"
                                data-bs-toggle="modal" data-bs-target="#urediModal">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                    <?php if (!empty($u['barkod'])): ?>
                        <img src="<?= asset('barcodes/code_' . e($u['barkod']) . '.svg') ?>" alt="barkod"
                             class="img-fluid mt-2" style="max-height:60px;background:#fff;border-radius:6px;padding:4px">
                        <div class="font-monospace small text-secondary mt-1"><?= e($u['barkod']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal: nova učionica -->
<div class="modal fade" id="ucionicaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('admin/ucionice') ?>">
            <div class="modal-header"><h5 class="modal-title">Nova učionica</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Oznaka</label>
                    <input type="text" name="oznaka" class="form-control" maxlength="4" placeholder="npr. 12" required>
                </div>
                <div class="mb-1">
                    <label class="form-label small fw-semibold">Opis</label>
                    <input type="text" name="opis" class="form-control" placeholder="npr. Informatička učionica">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Odustani</button>
                <button type="submit" name="dodaj_ucionicu" value="1" class="btn btn-primary">Spremi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: uredi učionicu -->
<div class="modal fade" id="urediModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('admin/ucionice') ?>">
            <input type="hidden" name="id" id="edit-id">
            <div class="modal-header"><h5 class="modal-title">Uredi učionicu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Oznaka</label>
                    <input type="text" name="oznaka" id="edit-oznaka" class="form-control" maxlength="4" required>
                </div>
                <div class="mb-1">
                    <label class="form-label small fw-semibold">Opis</label>
                    <input type="text" name="opis" id="edit-opis" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Odustani</button>
                <button type="submit" name="uredi_ucionicu" value="1" class="btn btn-primary">Spremi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.edit-btn').forEach(btn => btn.addEventListener('click', () => {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-oznaka').value = btn.dataset.oznaka;
        document.getElementById('edit-opis').value = btn.dataset.opis;
    }));
</script>
