<!DOCTYPE html>
<html lang="fr">
<head>
    @php
        $editor = $editorSetting ?? \App\Models\HotelSetting::saasEditor();
        $editorPhones = array_filter((array) ($editor->phones ?? []), fn ($p) => !blank($p));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Normalisée FNE {{ $payment->fne_reference }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', Roboto, Arial, sans-serif; color: #1e293b; }
        .fne-sheet { max-width: 800px; margin: 30px auto; background: #fff; border-radius: 16px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08); padding: 40px; border-top: 6px solid #059669; }
        @media print {
            body { background: #fff; }
            .fne-sheet { box-shadow: none; margin: 0; max-width: 100%; padding: 15px; border-top: none; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="container no-print text-center pt-4">
        <button onclick="window.print()" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Imprimer / Enregistrer Facture FNE en PDF
        </button>
        <a href="{{ route('superadmin.payments.receipt', $payment->id) }}" class="btn btn-outline-primary rounded-pill px-4 ms-2">
            <i class="bi bi-receipt me-1"></i> Reçu Ordinaire
        </a>
        <button onclick="window.close()" class="btn btn-outline-secondary rounded-pill px-4 ms-2">
            Fermer
        </button>
    </div>

    <div class="fne-sheet">
        <!-- En-tête Émetteur + Cachet DGI -->
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 gap-3">
            <div class="d-flex align-items-start gap-3">
                @if(!empty($editor->logo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($editor->logo) }}" alt="Logo"
                         style="width: 68px; height: 68px; object-fit: contain;" class="rounded-3 border p-1 bg-white flex-shrink-0">
                @endif
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ strtoupper($editor->hotel_name ?? 'HOTEL MANAGER SAAS') }}</h4>
                    <p class="small text-muted mb-0">{{ $editor->address ?: 'Abidjan, Côte d\'Ivoire' }}</p>
                    @if(count($editorPhones) > 0)
                        <p class="small text-muted mb-0">Tél : {{ implode(' / ', $editorPhones) }}</p>
                    @endif
                    <p class="small text-dark mb-0 mt-1">
                        <strong>NCC Émetteur :</strong> {{ $editor->ncc ?: 'Non renseigné' }}
                        @if(!empty($editor->rccm)) • <strong>RCCM :</strong> {{ $editor->rccm }} @endif
                    </p>
                </div>
            </div>

            <div class="text-end flex-shrink-0">
                <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-patch-check-fill me-1"></i> FACTURE NORMALISÉE FNE
                </span>
                <div class="fw-bold font-monospace text-primary">{{ $payment->fne_reference }}</div>
                <div class="small text-muted">Facture N° : {{ $invoice->invoice_number }}</div>
                <div class="small text-muted">Certifiée le {{ $invoice->fne_certified_at?->format('d/m/Y à H:i') }}</div>
            </div>
        </div>

        <!-- Client + QR Code DGI -->
        <div class="row g-3 mb-4 align-items-center">
            <div class="col-sm-8">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <div class="small text-uppercase fw-bold text-muted mb-1">
                        Client Facturé ({{ $invoice->invoice_type === 'B2B' ? 'Entreprise B2B' : 'Client B2C' }})
                    </div>
                    <div class="fw-bold fs-6">{{ $invoice->client_name }}</div>
                    <div class="small text-muted">{{ $clientSetting?->address ?: $payment->hotel?->city }}</div>
                    @if(!empty($invoice->client_ncc))
                        <div class="small text-dark mt-1"><strong>NCC Client :</strong> <code>{{ $invoice->client_ncc }}</code></div>
                    @endif
                    @if(!empty($clientSetting?->rccm))
                        <div class="small text-muted"><strong>RCCM Client :</strong> {{ $clientSetting->rccm }}</div>
                    @endif
                </div>
            </div>
            <div class="col-sm-4 text-center">
                @if(!empty($payment->fne_qr_data))
                    <div class="p-2 border border-success rounded-3 bg-white d-inline-block">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(105)->generate($payment->fne_qr_data) !!}
                        <div class="fw-bold text-success mt-1" style="font-size: 0.68rem;">VÉRIFICATION DGI-CI</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Détail Fiscal HT / TVA / TTC -->
        <table class="table table-bordered align-middle mb-4">
            <thead class="table-dark">
                <tr>
                    <th>Réf.</th>
                    <th>Désignation de la prestation</th>
                    <th class="text-center">Qté</th>
                    <th class="text-end">Montant HT</th>
                    <th class="text-center">Taxe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td class="font-monospace small">{{ $item->code }}</td>
                        <td class="fw-semibold">{{ $item->description }}</td>
                        <td class="text-center">{{ (int) $item->quantity }}</td>
                        <td class="text-end">{{ number_format((float) $item->total_ht, 0, ',', ' ') }} F</td>
                        <td class="text-center"><span class="badge bg-light text-dark border">{{ implode(', ', (array) $item->tax_codes) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

              <div class="row justify-content-end mb-4">
                    <div class="col-sm-6">
                        @php
                            $effectiveVatRate = (float) ($editor->vat_rate ?? 0);
                            if ($effectiveVatRate <= 0 && (float) $invoice->subtotal_ht > 0 && (float) $invoice->tax_amount > 0) {
                                $effectiveVatRate = round(((float) $invoice->tax_amount / (float) $invoice->subtotal_ht) * 100, 2);
                            }
                        @endphp
                        <table class="table table-sm table-bordered mb-0">
                            <tr>
                                <td class="bg-light fw-semibold">Total Hors Taxes (HT)</td>
                                <td class="text-end fw-bold">{{ number_format((float) $invoice->subtotal_ht, 0, ',', ' ') }} F CFA</td>
                            </tr>
                            <tr>
                                <td class="bg-light fw-semibold">TVA ({{ rtrim(rtrim(number_format($effectiveVatRate, 2, ',', ' '), '0'), ',') ?: '0' }} %)</td>
                                <td class="text-end fw-bold">{{ number_format((float) $invoice->tax_amount, 0, ',', ' ') }} F CFA</td>
                            </tr>
                            <tr class="table-success">
                                <td class="fw-bold text-uppercase">Total Net à Payer (TTC)</td>
                                <td class="text-end fw-bold fs-5 text-success">{{ number_format((float) $invoice->total_ttc, 0, ',', ' ') }} F CFA</td>
                            </tr>
                        </table>
                    </div>
                </div>

        <div class="d-flex justify-content-between align-items-center small text-muted border-top pt-3">
            <div>Mode de règlement : <strong>{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</strong> (Reçu {{ $payment->receipt_number }})</div>
            <div>Point de vente DGI : <strong>{{ $invoice->fne_point_of_sale }}</strong></div>
        </div>
    </div>
</body>
</html>
