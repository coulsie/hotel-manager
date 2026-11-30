@'
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Devis Proforma DEV-{{ str_pad($inquiry->id, 4, '0', STR_PAD_LEFT) }}</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background: #fff; font-family: 'Segoe UI', sans-serif; color: #1e293b; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4 p-md-5">
    <div class="container" style="max-width: 820px;">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Retour aux devis</a>
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Imprimer / Enregistrer PDF</button>
        </div>

        <div class="border rounded-4 p-4 p-md-5 shadow-sm">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                <div>
                    <h3 class="fw-bold text-primary mb-1">{{ strtoupper(config('hotel.name', 'HOTEL MANAGER RESORT')) }}</h3>
                    <div class="small text-muted">{{ config('hotel.address', 'Abidjan') }} • {{ config('hotel.city', 'Abidjan') }}, {{ config('hotel.country', "Côte d'Ivoire") }}</div>
                    <div class="small text-muted">Tél : {{ config('hotel.phone', '+225 07 07 58 43 96') }} • {{ config('hotel.email', 'reservation@hotelmanager.ci') }}</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark px-3 py-2 fs-6">DEVIS PROFORMA</span>
                    <div class="fw-bold mt-2">N° DEV-{{ str_pad($inquiry->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="small text-muted">Émis le {{ now()->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <small class="text-uppercase text-muted fw-bold d-block">Client / Organisation</small>
                    <div class="fw-bold fs-6">{{ $inquiry->full_name }}</div>
                    @if(!empty($inquiry->company_name))<div>{{ $inquiry->company_name }}</div>@endif
                    <div class="small text-muted">Tél : {{ $inquiry->phone }}</div>
                </div>
                <div class="col-6 text-end">
                    <small class="text-uppercase text-muted fw-bold d-block">Détails de l'événement</small>
                    <div class="fw-bold text-primary">{{ $inquiry->space_type }}</div>
                    <div class="small">Date prévue : <strong>{{ \Carbon\Carbon::parse($inquiry->event_date)->format('d/m/Y') }}</strong></div>
                    <div class="small">Capacité : <strong>{{ $inquiry->guests_count }} participants</strong></div>
                </div>
            </div>

            <table class="table table-bordered align-middle mb-4">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Désignation des prestations</th>
                        <th class="text-center" style="width: 15%;">Qté</th>
                        <th class="text-end" style="width: 18%;">P.U. (F)</th>
                        <th class="text-end" style="width: 22%;">Montant (F CFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @if(($inquiry->room_rental_fee ?? 0) > 0)
                    <tr>
                        <td>Location privative : <strong>{{ $inquiry->space_type }}</strong></td>
                        <td class="text-center">Forfait</td>
                        <td class="text-end">{{ number_format($inquiry->room_rental_fee, 0, ',', ' ') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($inquiry->room_rental_fee, 0, ',', ' ') }}</td>
                    </tr>
                    @endif

                    @if(($inquiry->package_total ?? 0) > 0)
                    <tr>
                        <td>Forfait Séminaire / Coworking</td>
                        <td class="text-center">{{ $inquiry->package_count }} pers.</td>
                        <td class="text-end">{{ number_format($inquiry->package_unit_price, 0, ',', ' ') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($inquiry->package_total, 0, ',', ' ') }}</td>
                    </tr>
                    @endif

                    @if(($inquiry->coffee_total ?? 0) > 0)
                    <tr>
                        <td>Pause-Café</td>
                        <td class="text-center">{{ $inquiry->coffee_count }} pers.</td>
                        <td class="text-end">{{ number_format($inquiry->coffee_unit_price, 0, ',', ' ') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($inquiry->coffee_total, 0, ',', ' ') }}</td>
                    </tr>
                    @endif

                    @if(($inquiry->restaurant_total ?? 0) > 0)
                    <tr>
                        <td>Restauration / Déjeuner</td>
                        <td class="text-center">{{ $inquiry->restaurant_count }} pers.</td>
                        <td class="text-end">{{ number_format($inquiry->restaurant_unit_price, 0, ',', ' ') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($inquiry->restaurant_total, 0, ',', ' ') }}</td>
                    </tr>
                    @endif

                    @if(($inquiry->equipment_fee ?? 0) > 0)
                    <tr>
                        <td>Sonorisation, vidéoprojection & équipements techniques</td>
                        <td class="text-center">Forfait</td>
                        <td class="text-end">{{ number_format($inquiry->equipment_fee, 0, ',', ' ') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($inquiry->equipment_fee, 0, ',', ' ') }}</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="3" class="text-end fs-5">TOTAL NET À PAYER</th>
                        <th class="text-end fs-5 text-primary">{{ number_format($inquiry->quoted_total ?? 0, 0, ',', ' ') }} F CFA</th>
                    </tr>
                </tfoot>
            </table>

            @if(!empty($inquiry->admin_notes))
                <div class="p-3 bg-light rounded-3 small mb-4">
                    <strong>Conditions & Prestations incluses :</strong><br>
                    {{ $inquiry->admin_notes }}
                </div>
            @endif

            <div class="row pt-4 mt-4 border-top small text-muted">
                <div class="col-6">Bon pour accord (Signature & Cachet Client) :</div>
                <div class="col-6 text-end">La Direction Commerciale</div>
            </div>
        </div>
    </div>
</body>
</html>
'@ | Set-Content -Path "resources\views\admin\event-inquiries\print.blade.php" -Encoding UTF8; php artisan view:clear
