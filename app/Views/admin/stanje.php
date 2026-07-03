<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th>Slika</th><th>Proizvod</th><th>Barkod</th><th>Učionica</th><th class="text-end">Količina</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stanje)): ?>
                    <tr><td colspan="5" class="text-center text-secondary py-4">Nema zabilježenog stanja.</td></tr>
                <?php endif; ?>
                <?php foreach ($stanje as $s): ?>
                    <tr>
                        <td>
                            <?php if (!empty($s['slika'])): ?>
                                <img src="<?= asset('images/' . $s['slika']) ?>" alt="" width="42" height="42" class="rounded object-fit-cover">
                            <?php else: ?>
                                <span class="avatar-circle"><i class="bi bi-box"></i></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= e($s['naziv']) ?></td>
                        <td class="font-monospace small"><?= e($s['barkod']) ?></td>
                        <td><span class="chip chip-nema"><?= e($s['ucionica']) ?></span></td>
                        <td class="text-end fw-bold"><?= (int)$s['kolicina'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
