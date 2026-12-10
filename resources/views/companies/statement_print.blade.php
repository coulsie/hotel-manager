<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé Mensuel B2B - {{ $company->name }} ({{ $selectedMonth }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 850px;">
        <div class="d-flex justify-content-end mb-3 no-print">
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold">Imprimer / Enregistrer PDF</button>
        </div>

        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
                <div class="d-flex align-items-center">
                        @php
                        $logoBase64 = null;
                        if (!empty($setting->logo)) {
                            $relPath = ltrim($setting->logo, '/');
                            $candidates = [
                                storage_path('app/public/' . $relPath),
                                storage_path('app/private/' . $relPath),
                                storage_path('app/' . $relPath),
                                public_path('storage/' . $relPath),
                            ];

                            foreach ($candidates as $filePath) {
                                if (is_file($filePath)) {
                                    $mime = mime_content_type($filePath) ?: 'image/jpeg';
                                    $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($filePath));
                                    break;
                                }
                            }
                        }
                    @endphp

                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}"
                            alt="Logo {{ $setting->hotel_name }}"
                            style="max-height: 75px; max-width: 170px; object-fit: contain;"
                            class="me-3">
                    @endif


                <div>

                    <div class="small text-muted">
                      
                        @php
                            $phonesList = collect($setting->phones ?? [])
                                ->map(fn ($p) => trim(ltrim((string) $p, "•- \t\n\r\0\x0B")))
                                ->filter()
                                ->implode(' / ');
                        @endphp

                    <div>
                        <h4 class="fw-bold mb-1">{{ $setting->hotel_name }}</h4>
                        <div class="small text-muted">
                            {{ $setting->address ?? 'Abidjan, Côte d\'Ivoire' }}<br>
                            Tél : {{ $phonesList ?: ($setting->phone ?? 'N/A') }} | NCC : {{ $setting->ncc ?? 'N/A' }} | RCCM : {{ $setting->rccm ?? 'N/A' }}
                        </div>
                    </div>

                    </div>
                </div>
            </div>

            <div class="text-end">
                <span class="badge bg-primary text-uppercase px-3 py-2 mb-2">RELEVÉ MENSUEL ENTREPRISE (B2B)</span>
                <div class="fw-bold text-capitalize">Période : {{ $monthStart->translatedFormat('F Y') }}</div>
                <div class="small text-muted">Édité le {{ now()->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="p-3 rounded-3 border bg-light mb-4">
            <div class="small text-uppercase text-muted fw-bold">Client Entreprise :</div>
            <h5 class="fw-bold mb-1">{{ $company->name }}</h5>
            <div class="small">
                <strong>NCC DGI :</strong> {{ $company->tax_id ?? 'Non renseigné' }} &nbsp;|&nbsp;
                <strong>Remise accordée :</strong> {{ (float) $company->negotiated_discount }} % &nbsp;|&nbsp;
                <strong>Échéance :</strong> {{ $company->payment_terms_days }} jours
            </div>
        </div>

        <table class="table table-bordered align-middle small mb-4">
            <thead class="table-light text-uppercase">
                <tr>
                    <th>Date Arrivée</th>
                    <th>Collaborateur</th>
                    <th>Chambre</th>
                    <th class="text-center">Nuits</th>
                    <th class="text-end">Montant Séjour</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; $totalDue = 0; @endphp
                @foreach($stays as $s)
                    @php
                        $due = $s->corporate_settled_at ? 0 : max(0, (float)$s->total_amount - (float)$s->deposit_paid);
                        $grandTotal += (float) $s->total_amount;
                        $totalDue   += $due;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->check_in_date)->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $s->guest_name }}</td>
                        <td>Ch. {{ $s->room_number }} ({{ $s->room_type }})</td>
                        <td class="text-center">{{ $s->nights }}</td>
                        <td class="text-end fw-bold">{{ number_format($s->total_amount, 0, ',', ' ') }} F</td>
                        <td class="text-center">{{ $s->corporate_settled_at ? 'Réglé' : 'À payer' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end text-uppercase">Total Prestations du Mois :</th>
                    <th class="text-end fs-6">{{ number_format($grandTotal, 0, ',', ' ') }} F CFA</th>
                    <th></th>
                </tr>
                <tr class="table-warning">
                    <th colspan="4" class="text-end text-uppercase text-danger">Net Restant à Régler :</th>
                    <th class="text-end fs-5 text-danger">{{ number_format($totalDue, 0, ',', ' ') }} F CFA</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <div class="small text-muted mt-4 pt-3 border-top d-flex justify-content-between">
            <span>Arrêté le présent relevé à la somme nette due de <strong>{{ number_format($totalDue, 0, ',', ' ') }} F CFA</strong>.</span>
            <span>Cachet & Signature Direction</span>
        </div>
    </div>
</body>
</html>
