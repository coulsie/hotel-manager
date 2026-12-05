@extends('layouts.app')

@section('title', 'Contrôle d\'Accès Spectacle')

@section('content')
<div class="container py-3" style="max-width: 600px;">
    <h4 class="fw-bold text-center mb-3"><i class="bi bi-qr-code-scan text-primary me-2"></i>Contrôle des Billets</h4>

    <!-- Zone Caméra Smartphone -->
    <div id="reader" class="border rounded-4 overflow-hidden shadow-sm mb-3 bg-dark"></div>

    <!-- Saisie manuelle ou Douchette USB -->
    <form id="manual-scan-form" class="input-group mb-4 shadow-sm">
        <input type="text" id="ticket_code_input" class="form-control form-control-lg" placeholder="Scanner ou saisir le code (ex: REC-...)" autofocus>
        <button class="btn btn-primary fw-bold px-4" type="submit">Vérifier</button>
    </form>

    <!-- Résultat visuel instantané (Vert / Orange / Rouge) -->
    <div id="scan-result" class="alert d-none text-center p-4 rounded-4 shadow" role="alert">
        <h3 id="result-title" class="fw-bold mb-2"></h3>
        <p id="result-details" class="mb-0 fs-5"></p>
    </div>
</div>

<!-- Bibliothèque JS de scan caméra -->
<script src="https://unpkg.com" type="text/javascript"></script>
<script>
    let isProcessing = false;

    function verifyTicket(code) {
        if (isProcessing || !code) return;
        isProcessing = true;

        fetch("{{ route('tickets.verify') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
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
                box.classList.add('alert-success');
                title.innerHTML = '✅ ' + res.body.message;
                details.innerHTML = `<strong>${res.body.holder}</strong> • Pass : ${res.body.category}`;
            } else if (res.status === 409) {
                box.classList.add('alert-warning');
                title.innerHTML = '⚠️ ' + res.body.message;
                details.innerHTML = `Titulaire : <strong>${res.body.holder}</strong> (${res.body.category})`;
            } else {
                box.classList.add('alert-danger');
                title.innerHTML = '❌ ' + res.body.message;
                details.innerHTML = 'Vérifiez le numéro du reçu.';
            }

            // Pause de 2,5 secondes avant le prochain scan pour éviter les doubles lectures
            setTimeout(() => {
                isProcessing = false;
                document.getElementById('ticket_code_input').value = '';
            }, 2500);
        });
    }

    // Initialisation de la caméra arrière du téléphone
    const html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render((decodedText) => {
        verifyTicket(decodedText);
    });

    // Gestion de la saisie manuelle / douchette USB
    document.getElementById('manual-scan-form').addEventListener('submit', function(e) {
        e.preventDefault();
        verifyTicket(document.getElementById('ticket_code_input').value);
    });
</script>
@endsection
