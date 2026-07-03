<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="stat-label">Proizvodi</div><div class="stat-value"><?= (int)$brojProizvoda ?></div>
            <i class="bi bi-pc-display stat-icon"></i>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="stat-label">Učionice</div><div class="stat-value"><?= (int)$brojUcionica ?></div>
            <i class="bi bi-door-open stat-icon"></i>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="stat-label">Korisnici</div><div class="stat-value"><?= (int)$brojKorisnika ?></div>
            <i class="bi bi-people stat-icon"></i>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="stat-label">Inventura</div>
            <div class="h5 fw-bold mb-0 mt-2">
                <?php if ($inventuraAktivna): ?>
                    <span class="chip chip-live"><i class="bi bi-broadcast"></i> Aktivna</span>
                <?php else: ?>
                    <span class="chip chip-nema">Neaktivna</span>
                <?php endif; ?>
            </div>
            <i class="bi bi-clipboard-check stat-icon"></i>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100"><div class="card-body p-4">
            <h3 class="h6 fw-bold mb-3">Oprema po učionicama</h3>
            <canvas id="chartUcionice" height="120"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card h-100"><div class="card-body p-4">
            <h3 class="h6 fw-bold mb-3">Proizvodi po tipu</h3>
            <canvas id="chartTipovi"></canvas>
        </div></div>
    </div>

    <div class="col-12">
        <div class="card"><div class="card-body p-4 d-flex flex-wrap align-items-center gap-3">
            <div>
                <h3 class="h6 fw-bold mb-1">Upravljanje inventurom</h3>
                <p class="text-secondary small mb-0">Pokreni ili zaustavi popis te izvrši obračun vrijednosti.</p>
            </div>
            <div class="ms-auto d-flex flex-wrap gap-2">
                <form method="post" action="<?= url('admin/inventura') ?>">
                    <?php if ($inventuraAktivna): ?>
                        <button class="btn btn-outline-primary"><i class="bi bi-stop-circle me-1"></i> Zaustavi inventuru</button>
                    <?php else: ?>
                        <button class="btn btn-primary"><i class="bi bi-play-circle me-1"></i> Pokreni inventuru</button>
                    <?php endif; ?>
                </form>
                <button class="btn btn-outline-primary" id="obracunBtn"><i class="bi bi-calculator me-1"></i> Obračun</button>
                <a href="<?= url('admin/usporedba') ?>" class="btn btn-light border"><i class="bi bi-arrow-left-right me-1"></i> Usporedba</a>
            </div>
        </div></div>
    </div>
</div>

<script>
    const BRAND = '#f4a261';
    const PALETTE = ['#f4a261','#e76f51','#2a9d8f','#e9c46a','#8ab17d','#264653','#f79341','#c1666b'];

    Chart.defaults.font.family = "Segoe UI, system-ui, sans-serif";
    Chart.defaults.color = getComputedStyle(document.body).color;

    fetch(<?= json_encode(url('api/chart/ucionice')) ?>).then(r => r.json()).then(data => {
        new Chart(document.getElementById('chartUcionice'), {
            type: 'bar',
            data: {
                labels: data.map(d => d.oznaka),
                datasets: [{ label: 'Količina', data: data.map(d => d.kolicina_sum), backgroundColor: BRAND, borderRadius: 6 }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    });

    fetch(<?= json_encode(url('api/chart/tipovi')) ?>).then(r => r.json()).then(data => {
        new Chart(document.getElementById('chartTipovi'), {
            type: 'doughnut',
            data: {
                labels: data.map(d => d.tip),
                datasets: [{ data: data.map(d => d.kolicina), backgroundColor: PALETTE }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    });

    document.getElementById('obracunBtn').addEventListener('click', function () {
        Swal.fire({
            title: 'Izvršiti obračun?',
            text: 'Umanjuje knjigovodstvenu vrijednost svih proizvoda.',
            icon: 'question', showCancelButton: true,
            confirmButtonText: 'Da, izvrši', cancelButtonText: 'Odustani',
            confirmButtonColor: BRAND
        }).then(res => {
            if (!res.isConfirmed) return;
            fetch(<?= json_encode(url('api/obracun')) ?>).then(r => r.json()).then(() => {
                Swal.fire({ icon: 'success', title: 'Obračun izvršen', confirmButtonColor: BRAND });
            });
        });
    });
</script>
