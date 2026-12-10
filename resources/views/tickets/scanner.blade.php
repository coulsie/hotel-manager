@extends('layouts.app')

@section('title', 'Contrôle d\'Accès Spectacle')

@section('content')
<div class="container py-3" style="max-width: 620px;">
    <div class="text-center mb-3">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-qr-code-scan text-primary me-2"></i>Contrôle des Billets & Pass QR
        </h4>
        <p class="text-muted small mb-0">Présentez le QR Code devant la caméra ou scannez avec une douchette USB</p>
    </div>

    <!-- Zone Caméra Smartphone / Webcam -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 bg-dark text-white">
        <div id="reader" style="width: 100%; min-height: 260px;"></div>
        <div id="camera-controls" class="p-2 bg-light text-dark d-flex justify-content-between align-items-center border-top">
            <span id="camera-status" class="small text-muted fw-semibold">
                <i class="bi bi-camera-video me-1"></i> Initialisation de la caméra...
            </span>
            <div class="d-flex gap-2">
                <button type="button" id="btn-start-camera" class="btn btn-sm btn-primary rounded-pill px-3 d-none">
                    <i class="bi bi-camera-fill me-1"></i> Activer la caméra
                </button>
                <label for="qr-input-file" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-0" style="cursor: pointer;">
                    <i class="bi bi-image me-1"></i> Scanner une photo
                </label>
                <input type="file" id="qr-input-file" accept="image/*" capture="environment" class="d-none">
            </div>
        </div>
    </div>

    <!-- Saisie manuelle ou Douchette USB -->
    <form id="manual-scan-form" class="input-group mb-4 shadow-sm">
        <span class="input-group-text bg-white"><i class="bi bi-keyboard text-primary"></i></span>
        <input type="text" id="ticket_code_input" class="form-control form-control-lg font-monospace"
               placeholder="Scanner ou saisir le code (ex: REC-2026...-P01)" autofocus>
        <button class="btn btn-primary fw-bold px-4" type="submit">Vérifier</button>
    </form>

    <!-- Résultat visuel instantané (Vert / Orange / Rouge) -->
    <div id="scan-result" class="alert d-none text-center p-4 rounded-4 shadow" role="alert">
        <h3 id="result-title" class="fw-bold mb-2"></h3>
        <p id="result-details" class="mb-0 fs-5"></p>
    </div>
</div>

<!-- Bibliothèque JS locale html5-qrcode -->
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>

<script>
    let isProcessing = false;
    let html5QrCode = null;

    function playBeep(isSuccess) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = isSuccess ? 'sine' : 'sawtooth';
            osc.frequency.setValueAtTime(isSuccess ? 880 : 220, ctx.currentTime);
            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + (isSuccess ? 0.18 : 0.4));
        } catch (e) {}
    }

    function verifyTicket(code) {
        code = (code || '').trim();
        if (isProcessing || !code) return;
        isProcessing = true;

        fetch("{{ route('tickets.verify') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ ticket_code: code })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            const box = document.getElementById('scan-result');
            const title = document.getElementById('result-title');
            const details = document.getElementById('result-details');

            box.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');

            if (res.status === 200) {
                playBeep(true);
                box.classList.add('alert-success');
                title.innerHTML = '✅ ' + res.body.message;
                details.innerHTML = `<strong>${res.body.holder}</strong> • Pass : <span class="badge bg-success">${res.body.category}</span><br><small class="text-muted">${res.body.event ?? ''}</small>`;
            } else if (res.status === 409) {
                playBeep(false);
                box.classList.add('alert-warning');
                title.innerHTML = '⚠️ ' + res.body.message;
                details.innerHTML = `Titulaire : <strong>${res.body.holder}</strong> (${res.body.category})`;
            } else {
                playBeep(false);
                box.classList.add('alert-danger');
                title.innerHTML = '❌ ' + (res.body.message || 'Billet invalide');
                details.innerHTML = res.body.holder
                    ? `Titulaire : <strong>${res.body.holder}</strong> • ${res.body.event ?? ''}`
                    : 'Vérifiez le code du billet ou la validité du spectacle.';
            }
        })
        .catch(() => {
            alert("Erreur réseau lors de la vérification du billet.");
        })
        .finally(() => {
            setTimeout(() => {
                isProcessing = false;
                const input = document.getElementById('ticket_code_input');
                input.value = '';
                input.focus();
            }, 2500);
        });
    }

    function startCamera() {
        const statusEl = document.getElementById('camera-status');
        const startBtn = document.getElementById('btn-start-camera');

        statusEl.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Recherche de caméra...';
        startBtn.classList.add('d-none');

        Html5Qrcode.getCameras().then(devices => {
            if (!devices || devices.length === 0) {
                throw new Error("Aucune webcam détectée sur cet appareil.");
            }

            // Réinitialise la zone reader avant de démarrer
            document.getElementById('reader').innerHTML = '';
            html5QrCode = new Html5Qrcode("reader");

            const cameraId = devices[devices.length - 1].id;

            return html5QrCode.start(
                cameraId,
                { fps: 10, qrbox: { width: 230, height: 230 } },
                (decodedText) => {
                    verifyTicket(decodedText);
                }
            );
        }).then(() => {
            statusEl.innerHTML = '<i class="bi bi-record-circle text-danger me-1"></i> Caméra active — Présentez le QR Code';
        }).catch(err => {
            const msg = String(err.message || err);
            const isNoCamera = msg.includes('not found') || msg.includes('Aucune webcam');

            statusEl.innerHTML = isNoCamera
                ? '<i class="bi bi-usb-symbol text-info me-1"></i> Mode Douchette USB / Photo prêt'
                : '<i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Caméra bloquée';

            startBtn.classList.remove('d-none');
            document.getElementById('reader').innerHTML =
                `<div class="p-4 text-center text-white-50 small">
                    ${isNoCamera
                        ? 'Aucune webcam détectée sur ce poste.<br>Scannez directement avec votre <strong>douchette USB</strong>, cliquez sur <strong>Scanner une photo</strong> ou saisissez le code ci-dessous.'
                        : 'Autorisez l\'accès à la caméra dans votre navigateur, ou utilisez la douchette USB / saisie manuelle.'}
                </div>`;
        });

    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Html5Qrcode !== 'undefined') {
            startCamera();

            document.getElementById('btn-start-camera').addEventListener('click', startCamera);

            // Lecture depuis une photo / appareil photo mobile (utile en HTTP sans SSL)
            document.getElementById('qr-input-file').addEventListener('change', function(e) {
                if (e.target.files.length === 0) return;
                const imageFile = e.target.files[0];
                if (!html5QrCode) html5QrCode = new Html5Qrcode("reader");

                html5QrCode.scanFile(imageFile, true)
                    .then(decodedText => verifyTicket(decodedText))
                    .catch(() => alert("Aucun QR Code détecté sur cette image."))
                    .finally(() => { e.target.value = ''; });
            });
        } else {
            document.getElementById('reader').innerHTML =
                '<div class="p-4 text-center text-white-50 small">Fichier <code>public/js/html5-qrcode.min.js</code> introuvable : utilisez la douchette USB ou la saisie manuelle.</div>';
        }
    });

    // Gestion de la saisie manuelle / douchette USB
    document.getElementById('manual-scan-form').addEventListener('submit', function(e) {
        e.preventDefault();
        verifyTicket(document.getElementById('ticket_code_input').value);
    });
</script>
@endsection

