<form class="card mb-3" method="get" action="<?= url('admin/evidencija') ?>">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pretraga proizvoda</label>
                <input type="text" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="naziv...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Učionica</label>
                <select name="u" class="form-select">
                    <option value="">Sve</option>
                    <?php foreach ($ucionice as $u): ?>
                        <option value="<?= e($u['oznaka']) ?>" <?= $filters['ucionica'] === $u['oznaka'] ? 'selected' : '' ?>><?= e($u['oznaka']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Inventura ID</label>
                <input type="number" name="i" class="form-control" value="<?= e($filters['inventura']) ?>" placeholder="zadnja">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i> Filtriraj</button>
                <a href="<?= url('admin/evidencija') ?>" class="btn btn-light border">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="d-flex align-items-center gap-2 mb-2">
    <span class="text-secondary small"><?= count($evidencija) ?> zapisa</span>
    <button class="btn btn-sm btn-outline-danger ms-auto" id="deleteSelected">
        <i class="bi bi-trash me-1"></i> Poništi označeno
    </button>
</div>

<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th style="width:36px"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                    <th>Proizvod</th><th>Barkod</th><th>Učionica</th><th>Profesor</th><th>Datum</th><th>Vrijeme</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($evidencija)): ?>
                    <tr><td colspan="7" class="text-center text-secondary py-4">Nema zapisa.</td></tr>
                <?php endif; ?>
                <?php foreach ($evidencija as $e): ?>
                    <tr>
                        <td><input type="checkbox" class="form-check-input row-check" value="<?= (int)$e['id'] ?>"></td>
                        <td class="fw-semibold"><?= e($e['naziv']) ?></td>
                        <td class="font-monospace small"><?= e($e['barkod']) ?></td>
                        <td><span class="chip chip-nema"><?= e($e['ucionica']) ?></span></td>
                        <td><?= e($e['ime'] . ' ' . $e['prezime']) ?> <small class="text-secondary">@<?= e($e['username']) ?></small></td>
                        <td class="small"><?= e($e['datum']) ?></td>
                        <td class="small"><?= e($e['vrijeme']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('checkAll').addEventListener('change', function () {
        document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked);
    });

    document.getElementById('deleteSelected').addEventListener('click', function () {
        const ids = [...document.querySelectorAll('.row-check:checked')].map(c => +c.value);
        if (!ids.length) { Swal.fire({ icon: 'info', title: 'Ništa nije označeno', confirmButtonColor: '#f4a261' }); return; }
        Swal.fire({
            title: 'Poništiti ' + ids.length + ' zapisa?', icon: 'warning',
            showCancelButton: true, confirmButtonText: 'Da, poništi', cancelButtonText: 'Odustani',
            confirmButtonColor: '#f4a261'
        }).then(res => {
            if (!res.isConfirmed) return;
            fetch(<?= json_encode(url('api/delete-evidencija')) ?>, {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids })
            }).then(r => r.json()).then(() => location.reload());
        });
    });
</script>
