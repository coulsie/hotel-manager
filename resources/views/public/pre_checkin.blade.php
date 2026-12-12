<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pré-Check-in Digital - {{ $setting->hotel_name ?? 'Grand Hôtel Lagune Abidjan' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 50%, #fef3c7 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 20px 14px;
        }
        .container { max-width: 640px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            margin-bottom: 18px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .hero-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #0284c7 100%);
            color: #ffffff;
            padding: 28px 20px;
            text-align: center;
        }
        .hero-header h4 { margin: 8px 0; font-size: 1.35rem; font-weight: 800; }
        .badge {
            display: inline-block;
            background: #facc15;
            color: #1e293b;
            font-weight: 800;
            font-size: 0.78rem;
            padding: 6px 14px;
            border-radius: 999px;
        }
        .card-body { padding: 18px 20px; }
        .row { display: flex; flex-wrap: wrap; gap: 12px; }
        .col-4 { flex: 1 1 30%; text-align: center; background: #f8fafc; padding: 10px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .col-6 { flex: 1 1 47%; }
        .col-8 { flex: 1 1 63%; }
        .text-muted { color: #64748b; font-size: 0.72rem; text-transform: uppercase; font-weight: 700; }
        .fw-bold { font-weight: 700; }
        .text-primary { color: #1d4ed8; }
        .text-success { color: #059669; }
        h6 { margin: 0 0 14px 0; font-size: 0.98rem; color: #1e3a8a; border-left: 4px solid #f59e0b; padding-left: 10px; }
        .mb-2 { margin-bottom: 12px; }
        .mb-0 { margin-bottom: 0; }
        .form-label { display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 4px; }
        .form-control, .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.92rem;
            background: #f8fafc;
            color: #0f172a;
        }
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: 700;
        }
        button[type="submit"] {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3);
        }
        button[type="submit"]:hover { opacity: 0.95; }
        .rounded-circle { border-radius: 50%; }
        .d-none { display: none !important; }
    </style>
</head>


<body>
<div class="container py-4" style="max-width: 680px;">

    <!-- En-tête Premium avec Logo & Dégradé -->
    <div class="card border-0 shadow-lg rounded-4 mb-4 overflow-hidden">
        <div class="hero-header p-4 text-white text-center">
            @php
                $logoFile = $setting->logo_path ?? $setting->logo ?? null;
            @endphp
            @if(!empty($logoFile))
                <img src="{{ asset('storage/' . $logoFile) }}" alt="Logo"
                     class="rounded-circle bg-white p-1 mb-2 shadow"
                     style="width: 72px; height: 72px; object-fit: contain;"
                     onerror="this.style.display='none'; document.getElementById('fallbackLogoBadge').classList.remove('d-none');">
                <div id="fallbackLogoBadge" class="rounded-circle bg-warning text-dark d-none d-inline-flex align-items-center justify-content-center mb-2 shadow fw-bold fs-3"
                     style="width: 68px; height: 68px;">
                    <i class="bi bi-building-fill"></i>
                </div>
            @else
                <div class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center mb-2 shadow fw-bold fs-3"
                     style="width: 68px; height: 68px;">
                    <i class="bi bi-building-fill"></i>
                </div>
            @endif
            <h4 class="fw-bold mb-1">{{ $setting->hotel_name ?? 'Grand Hôtel Lagune Abidjan' }}</h4>
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold shadow-sm">
                <i class="bi bi-stars me-1"></i> Pré-Check-in Digital & Fiche de Police
            </span>
        </div>

        <!-- Récapitulatif coloré du séjour -->
        <div class="card-body p-3 bg-white">
            <div class="row g-2 text-center small">
                <div class="col-4 border-end">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem;">Voyageur</div>
                    <div class="fw-bold text-dark">{{ $reservation->customer->full_name }}</div>
                </div>
                <div class="col-4 border-end">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem;">Chambre</div>
                    <div class="fw-bold text-primary">{{ $reservation->room->number }}</div>
                </div>
                <div class="col-4">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem;">Arrivée</div>
                    <div class="fw-bold text-success">{{ $reservation->check_in_date->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm fw-semibold">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pre_checkin.submit', $reservation->pre_checkin_token) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3">
                <h6 class="fw-bold text-primary mb-2">1. Photo & Lecture Automatique (CNI / Passeport)</h6>
                                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Recto Pièce (Image ou PDF) *</label>
                        <input type="file" name="id_front" id="idFrontInput" accept="image/*,application/pdf,.pdf" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Verso Pièce (Image ou PDF)</label>
                        <input type="file" name="id_back" accept="image/*,application/pdf,.pdf" class="form-control form-control-sm">
                    </div>
                </div>

                <div id="ocrStatus" class="small text-muted mt-2">Prenez une photo nette du recto pour remplir automatiquement vos infos.</div>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3">
                <h6 class="fw-bold text-primary mb-2">2. Identité & Détails du Séjour</h6>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Nom & Prénoms *</label>
                    <input type="text" name="full_name" id="ocrFullName" value="{{ old('full_name', $reservation->customer->full_name) }}" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label small fw-bold">Type *</label>
                        <select name="id_type" id="ocrIdType" class="form-select form-select-sm">
                            <option value="CNI">CNI</option>
                            <option value="Passeport">Passeport</option>
                            <option value="Permis">Permis</option>
                        </select>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-bold">N° Pièce *</label>
                        <input type="text" name="id_card_number" id="ocrIdNumber" value="{{ old('id_card_number', $reservation->customer->id_card_number) }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Nationalité *</label>
                        <input type="text" name="nationality" id="ocrNationality" value="{{ old('nationality', $reservation->customer->nationality ?? 'Ivoirienne') }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Heure d'arrivée</label>
                        <input type="time" name="estimated_arrival_time" value="{{ old('estimated_arrival_time', '14:00') }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Provenance *</label>
                        <input type="text" name="provenance" value="{{ old('provenance', $reservation->provenance) }}" class="form-control form-control-sm" placeholder="Ex: Bouaké" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Destination *</label>
                        <input type="text" name="destination" value="{{ old('destination', $reservation->destination ?? 'Abidjan') }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold">Préférences en chambre</label>
                    <input type="text" name="preferences" value="{{ old('preferences', $reservation->customer->preferences) }}" class="form-control form-control-sm" placeholder="Oreillers, étage calme...">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow">
            Valider mon Pré-Check-in Digital
        </button>
    </form>
</div>
<script>
document.getElementById('idFrontInput')?.addEventListener('change', async function (e) {
    const file = e.target.files[0];
    const status = document.getElementById('ocrStatus');
    if (!file) return;

    if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
        status.innerHTML = '<span class="text-primary fw-bold">📄 Document PDF sélectionné. Complétez ou vérifiez vos informations ci-dessous.</span>';
        return;
    }

    if (!window.Tesseract) {
        status.innerHTML = '<span class="text-success fw-bold">📷 Photo sélectionnée. Vérifiez vos informations ci-dessous.</span>';
        return;
    }

    status.innerHTML = '<span class="text-primary fw-bold">⏳ Lecture OCR de la pièce en cours...</span>';

    try {
        const { data: { text } } = await Tesseract.recognize(file, 'fra+eng');
        const upper = text.toUpperCase();

        const idMatch = upper.match(/\b(CI[0-9]{7,12}|[A-Z]{1,2}[0-9]{6,10})\b/);
        if (idMatch) {
            document.getElementById('ocrIdNumber').value = idMatch[1];
        }
        if (upper.includes('PASSEPORT') || upper.includes('PASSPORT')) {
            document.getElementById('ocrIdType').value = 'Passeport';
        }
        if (upper.includes('IVOIR') || upper.includes('COTE D')) {
            document.getElementById('ocrNationality').value = 'Ivoirienne';
        }

        status.innerHTML = '<span class="text-success fw-bold">✅ Scan terminé ! Vérifiez les champs ci-dessous.</span>';
    } catch (err) {
        status.innerHTML = '<span class="text-warning-emphasis">Photo enregistrée. Complétez manuellement si besoin.</span>';
    }
});
</script>
</body>
</html>

