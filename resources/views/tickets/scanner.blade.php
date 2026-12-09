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
    <div id="reader" class="border rounded-4 overflow-hidden shadow-sm mb-3 bg-light" style="min-height: 260px;"></div>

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

<!-- Bibliothèque JS officielle html5-qrcode -->
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>

<script>
    let isProcessing = false;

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
            // Pause de 2,5 secondes avant le prochain scan pour éviter les doubles lectures
            setTimeout(() => {
                isProcessing = false;
                const input = document.getElementById('ticket_code_input');
                input.value = '';
                input.focus();
            }, 2500);
        });
    }

    // Initialisation du lecteur caméra QR Code
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Html5QrcodeScanner !== 'undefined') {
            const html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                { fps: 10, qrbox: { width: 240, height: 240 } },
                false
            );
            html5QrcodeScanner.render((decodedText) => {
                verifyTicket(decodedText);
            });
        } else {
            document.getElementById('reader').innerHTML =
                '<div class="p-4 text-center text-muted small">Lecteur caméra indisponible hors-ligne : utilisez la douchette USB ou la saisie manuelle ci-dessous.</div>';
        }
    });

    // Gestion de la saisie manuelle / douchette USB
    document.getElementById('manual-scan-form').addEventListener('submit', function(e) {
        e.preventDefault();
        verifyTicket(document.getElementById('ticket_code_input').value);
    });
</script>
@endsection
