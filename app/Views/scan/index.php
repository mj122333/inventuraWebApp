<?php if (!$aktivna): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle"></i>
        Inventura trenutno nije pokrenuta — skeniranje proizvoda neće biti zabilježeno.
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Skeniranje kamerom -->
    <div class="col-12 col-lg-7" id="skenSection">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="h6 fw-bold mb-0"><i class="bi bi-camera-video me-1"></i> Skeniranje kamerom</h3>
                    <div class="btn-group">
                        <button class="btn btn-primary btn-sm" id="startButton"><i class="bi bi-play-fill"></i> Start</button>
                        <button class="btn btn-outline-primary btn-sm" id="resetButton"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </div>

                <video id="video" class="w-100 rounded mb-3" style="background:#000;aspect-ratio:16/10;object-fit:cover"></video>

                <div id="sourceSelectPanel" class="mb-3" style="display:none">
                    <label class="form-label small fw-semibold">Kamera</label>
                    <select id="sourceSelect" class="form-select"></select>
                </div>

                <button class="btn btn-link p-0 small text-brand" onclick="zamjenaUnosa()">
                    <i class="bi bi-pencil-square"></i> Unesi ručno
                </button>
            </div>
        </div>
    </div>

    <!-- Ručni unos -->
    <div class="col-12 col-lg-7" id="rucnoSection" style="display:none">
        <div class="card h-100">
            <div class="card-body p-4">
                <h3 class="h6 fw-bold mb-3"><i class="bi bi-keyboard me-1"></i> Ručni unos</h3>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Barkod / vrijednost</label>
                    <input type="text" id="vrijednost" class="form-control font-monospace">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Učionica</label>
                    <select id="ucionicaSelect" class="form-select">
                        <option value="">Odaberi učionicu</option>
                        <?php foreach ($ucionice as $u): ?>
                            <option value="<?= (int)$u['id'] ?>"><?= e($u['oznaka']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" onclick="posaljiPodatke()"><i class="bi bi-send me-1"></i> Pošalji</button>
                    <button class="btn btn-outline-primary" onclick="zamjenaUnosa()"><i class="bi bi-camera-video me-1"></i> Skeniraj</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Status -->
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <h3 class="h6 fw-bold mb-3">Status</h3>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-secondary fw-normal">Vrijednost</dt>
                    <dd class="col-7 font-monospace" id="result">—</dd>
                    <dt class="col-5 text-secondary fw-normal">Učionica</dt>
                    <dd class="col-7"><span class="chip chip-live" id="ucionica">nije odabrana</span></dd>
                    <dt class="col-5 text-secondary fw-normal">Poruka</dt>
                    <dd class="col-7 fw-semibold" id="response">—</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>
<script>
    const UPLOAD_URL = <?= json_encode(url('upload')) ?>;
    let ucionicaId = null;

    function zamjenaUnosa() {
        $('#skenSection').toggle();
        $('#rucnoSection').toggle();
    }

    function showMsg(sel, data) {
        const el = $(sel);
        el.text(data.message).removeClass('text-success text-danger')
          .addClass(data.status === 'success' ? 'text-success' : 'text-danger');
    }

    function posalji(value, ucionica) {
        const fd = new FormData();
        fd.append('value', value);
        fd.append('standard', 'EAN_13');
        fd.append('ucionica', ucionica);
        return fetch(UPLOAD_URL, { method: 'POST', body: fd }).then(r => r.json());
    }

    function posaljiPodatke() {
        posalji($('#vrijednost').val(), $('#ucionicaSelect').val() || 'null')
            .then(d => showMsg('#response', d))
            .catch(e => console.error(e));
    }

    window.addEventListener('load', function () {
        const codeReader = new ZXing.BrowserMultiFormatReader();
        let selectedDeviceId;

        codeReader.listVideoInputDevices().then(devices => {
            if (!devices.length) return;
            selectedDeviceId = devices[0].deviceId;
            const sel = document.getElementById('sourceSelect');
            devices.forEach(d => {
                const o = document.createElement('option');
                o.text = d.label; o.value = d.deviceId; sel.appendChild(o);
            });
            sel.onchange = () => selectedDeviceId = sel.value;
            document.getElementById('sourceSelectPanel').style.display = 'block';

            document.getElementById('startButton').addEventListener('click', () => {
                codeReader.decodeFromVideoDevice(selectedDeviceId, 'video', (result) => {
                    if (!result) return;
                    if (result.text === document.getElementById('result').textContent) return;
                    document.getElementById('result').textContent = result.text;

                    posalji(result.text, ucionicaId).then(d => {
                        showMsg('#response', d);
                        if (d.vrsta === 'ucionica' && d.status === 'success') {
                            ucionicaId = d.ucionica_id;
                            $('#ucionica').text(d.oznaka);
                        }
                    }).catch(e => console.error(e));
                });
            });

            document.getElementById('resetButton').addEventListener('click', () => {
                codeReader.reset();
                document.getElementById('result').textContent = '—';
            });
        }).catch(e => console.error(e));
    });
</script>
