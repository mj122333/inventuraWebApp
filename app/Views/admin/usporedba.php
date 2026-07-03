<div class="d-flex align-items-center gap-2 mb-3">
    <p class="text-secondary small mb-0">
        Usporedba popisane evidencije sa zabilježenim stanjem. Potvrdite promjene za ažuriranje stanja.
    </p>
    <button class="btn btn-primary btn-sm ms-auto" id="applyAll">
        <i class="bi bi-check2-all me-1"></i> Primijeni sve
    </button>
</div>

<?php
$aktivnePromjene = array_filter($promjene, fn($p) => in_array($p['promjena'], ['novo', 'kolicina', 'nestalo'], true));
?>

<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th>Proizvod</th><th>Učionica</th><th>Promjena</th><th class="text-end">Razlika</th><th class="text-end">Akcija</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($aktivnePromjene)): ?>
                    <tr><td colspan="5" class="text-center text-secondary py-4">Nema promjena — stanje odgovara evidenciji.</td></tr>
                <?php endif; ?>
                <?php foreach ($aktivnePromjene as $p):
                    // Izračunaj apsolutnu količinu koja se šalje pri primjeni
                    if ($p['promjena'] === 'novo') {
                        $sendKolicina = (int)$p['kolicina'];
                    } elseif ($p['promjena'] === 'kolicina') {
                        $sendKolicina = (int)($p['prijasnja_kolicina'] ?? 0) + (int)$p['kolicina'];
                    } else {
                        $sendKolicina = 0;
                    }
                    $chip = ['novo' => 'chip-novo', 'kolicina' => 'chip-kolicina', 'nestalo' => 'chip-nestalo'][$p['promjena']];
                    $delta = (int)$p['kolicina'];
                ?>
                    <tr data-proizvod="<?= (int)$p['proizvod_id'] ?>"
                        data-ucionica="<?= (int)$p['ucionica_id'] ?>"
                        data-vrsta="<?= e($p['promjena']) ?>"
                        data-kolicina="<?= $sendKolicina ?>">
                        <td class="fw-semibold"><?= e($p['naziv']) ?></td>
                        <td><span class="chip chip-nema"><?= e($p['ucionica']) ?></span></td>
                        <td><span class="chip <?= $chip ?>"><?= e(ucfirst($p['promjena'])) ?></span></td>
                        <td class="text-end fw-bold <?= $delta < 0 ? 'text-danger' : 'text-success' ?>">
                            <?= $delta > 0 ? '+' : '' ?><?= $delta ?>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary apply-one"><i class="bi bi-check2"></i> Primijeni</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const PROMJENA_URL = <?= json_encode(url('api/promjena-stanja')) ?>;

    function apply(row) {
        return fetch(PROMJENA_URL, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'promjena_stanja', data: {
                proizvod_id: +row.dataset.proizvod,
                ucionica_id: +row.dataset.ucionica,
                kolicina: +row.dataset.kolicina,
                vrsta: row.dataset.vrsta
            }})
        }).then(r => r.json());
    }

    document.querySelectorAll('.apply-one').forEach(btn => btn.addEventListener('click', function () {
        const row = btn.closest('tr');
        apply(row).then(() => { row.style.opacity = .4; btn.disabled = true; btn.innerHTML = '<i class="bi bi-check2"></i> Gotovo'; });
    }));

    document.getElementById('applyAll').addEventListener('click', function () {
        Swal.fire({
            title: 'Primijeniti sve promjene?', icon: 'question',
            showCancelButton: true, confirmButtonText: 'Da', cancelButtonText: 'Odustani', confirmButtonColor: '#f4a261'
        }).then(res => {
            if (!res.isConfirmed) return;
            const rows = [...document.querySelectorAll('tr[data-proizvod]')];
            Promise.all(rows.map(apply)).then(() => location.reload());
        });
    });
</script>
