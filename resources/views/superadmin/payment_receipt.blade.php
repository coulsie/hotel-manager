<!DOCTYPE html>
<html lang="fr">
<head>
    @php
        $editor = $editorSetting ?? \App\Models\HotelSetting::saasEditor();
        $editorPhones = array_filter((array) ($editor->phones ?? []), fn ($p) => !blank($p));
        $editorBanks  = array_filter((array) ($editor->bank_accounts ?? []), fn ($b) => !blank($b['bank'] ?? null) || !blank($b['iban'] ?? null));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu Abonnement {{ $payment->receipt_number }} — {{ $editor->hotel_name }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            color: #1e293b;
        }
        .receipt-sheet {
            max-width: 760px;
            margin: 30px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            padding: 40px;
        }
        @media print {
            body {
                background: #fff;
            }
            .receipt-sheet {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
                padding: 15px;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container no-print text-center pt-4">
        <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Imprimer / PDF Reçu Ordinaire
        </button>
        @if($payment->fne_status === 'certified' && !empty($payment->invoice_id))
            <a href="{{ route('superadmin.payments.fne_invoice', $payment->id) }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm ms-2">
                <i class="bi bi-patch-check-fill me-1"></i> Ouvrir la Facture FNE (DGI)
            </a>
        @endif
        <button onclick="window.close()" class="btn btn-outline-secondary rounded-pill px-4 ms-2">
            Fermer
        </button>
    </div>

    <div class="receipt-sheet">
        <!-- En-tête dynamique de votre Société Éditrice SaaS -->
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 gap-3">
            <div class="d-flex align-items-start gap-3">
                @if(!empty($editor->logo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($editor->logo) }}" alt="Logo"
                         style="width: 68px; height: 68px; object-fit: contain;" class="rounded-3 border p-1 bg-white flex-shrink-0">
                @endif
                <div>
                    <h3 class="fw-bold text-primary mb-1">{{ strtoupper($editor->hotel_name ?? 'HOTEL MANAGER SAAS') }}</h3>
                    <p class="small text-muted mb-0">{{ $editor->address ?: 'Abidjan, Côte d\'Ivoire' }}</p>
                    @if(count($editorPhones) > 0)
                        <p class="small text-muted mb-0">Tél : {{ implode(' / ', $editorPhones) }}</p>
                    @endif
                    @if(!empty($editor->email) || !empty($editor->website))
                        <p class="small text-muted mb-0">
                            {{ $editor->email }}
                            @if(!empty($editor->email) && !empty($editor->website)) • @endif
                            {{ $editor->website }}
                        </p>
                    @endif
                    @if(!empty($editor->ncc) || !empty($editor->rccm))
                        <p class="small text-muted mb-0 mt-1">
                            @if(!empty($editor->ncc)) <strong>NCC :</strong> {{ $editor->ncc }} @endif
                            @if(!empty($editor->ncc) && !empty($editor->rccm)) • @endif
                            @if(!empty($editor->rccm)) <strong>RCCM :</strong> {{ $editor->rccm }} @endif
                        </p>
                    @endif
                </div>
            </div>
            <div class="text-end flex-shrink-0">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-3 py-2 rounded-pill fw-bold mb-2">
                    REÇU DE RÈGLEMENT
                </span>
                <div class="fw-bold fs-5">{{ $payment->receipt_number }}</div>
                <div class="small text-muted">Émis le {{ $payment->created_at?->format('d/m/Y à H:i') }}</div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-uppercase fw-bold text-muted mb-1">Établissement Client</div>
                    <div class="fw-bold fs-6">{{ $payment->hotel?->name ?? 'Établissement' }}</div>
                    <div class="small text-muted">{{ $payment->hotel?->city }}</div>
                    @if(!empty($payment->hotel?->email))
                        <div class="small text-muted">{{ $payment->hotel->email }}</div>
                    @endif
                    @if(!empty($payment->hotel?->phone))
                        <div class="small text-muted">{{ $payment->hotel->phone }}</div>
                    @endif
                </div>
            </div>
            <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-uppercase fw-bold text-muted mb-1">Détails du Règlement</div>
                    <div class="small">Mode : <strong>{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</strong></div>
                    <div class="small">Référence : <strong>{{ $payment->reference ?: 'N/A' }}</strong></div>
                    <div class="small">Formule : <strong class="text-uppercase">{{ $payment->hotel?->plan_type ?? 'Mensuel' }}</strong></div>
                    <div class="small">Montant : <strong>{{ number_format((float) $payment->amount, 0, ',', ' ') }} F CFA</strong></div>
                    <div class="small">Période : <strong>{{ $payment->period_start?->format('d/m/Y') }} au {{ $payment->period_end?->format('d/m/Y') }}</strong></div>
                    @if(!empty($payment->currency_code) && $payment->currency_code !== 'XOF')
                        <div class="small text-primary fw-bold mt-1">
                            Règlement devise : {{ number_format((float) $payment->foreign_amount, 2, ',', ' ') }} {{ $payment->currency_code }}
                            (1 {{ $payment->currency_code }} = {{ rtrim(rtrim(number_format((float) $payment->exchange_rate, 3, ',', ' '), '0'), ',') }} F)
                        </div>
                    @endif


                </div>
            </div>
        </div>

        <table class="table table-bordered align-middle mb-4">
            <thead class="table-light">
                <tr>
                    <th>Désignation</th>
                    <th class="text-center">Durée</th>
                    <th>Période Couverte</th>
                    <th class="text-end">Montant Réglé</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Licence & Accès Plateforme {{ $editor->hotel_name ?? 'Hotel Manager' }}</td>
                    <td class="text-center">{{ $payment->months_count }} mois</td>
                    <td>
                        Du <strong>{{ $payment->period_start?->format('d/m/Y') }}</strong>
                        au <strong>{{ $payment->period_end?->format('d/m/Y') }}</strong>
                    </td>
                    <td class="text-end fw-bold text-success">{{ number_format((float) $payment->amount, 0, ',', ' ') }} F CFA</td>
                </tr>
            </tbody>
                        @php
                $vatRate    = (float) ($editor->vat_rate ?? 0);
                $totalTtc   = (float) $payment->amount;
                $subtotalHt = $vatRate > 0 ? round($totalTtc / (1 + ($vatRate / 100)), 0) : $totalTtc;
                $taxAmount  = $totalTtc - $subtotalHt;
            @endphp
            <tfoot>
                @if($vatRate > 0)
                    <tr>
                        <th colspan="3" class="text-end text-muted fw-semibold">Total Hors Taxes (HT)</th>
                        <th class="text-end fw-semibold">{{ number_format($subtotalHt, 0, ',', ' ') }} F CFA</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end text-muted fw-semibold">TVA ({{ rtrim(rtrim(number_format($vatRate, 2, ',', ' '), '0'), ',') }} %)</th>
                        <th class="text-end fw-semibold">{{ number_format($taxAmount, 0, ',', ' ') }} F CFA</th>
                    </tr>
                @endif
                <tr class="table-light">
                    <th colspan="3" class="text-end text-uppercase">Total Net Encaissé (TTC)</th>
                    <th class="text-end fs-5 text-primary">{{ number_format($totalTtc, 0, ',', ' ') }} F CFA</th>
                </tr>
            </tfoot>

        </table>

        @if(!empty($payment->notes))
            <div class="small text-muted mb-4"><strong>Observation :</strong> {{ $payment->notes }}</div>
        @endif

        @if(count($editorBanks) > 0)
            <div class="small text-muted bg-light rounded-3 p-2 px-3 mb-3">
                <strong>Coordonnées Bancaires (RIB) :</strong>
                @foreach($editorBanks as $b)
                    <span class="ms-2">{{ $b['bank'] ?? '' }} : <code>{{ $b['iban'] ?? '' }}</code></span>
                @endforeach
            </div>
        @endif

        <div class="text-center small text-muted border-top pt-3">
            Merci pour votre confiance. Ce reçu atteste du règlement et de la prolongation de votre licence d'utilisation.
        </div>
    </div>
</body>
</html>
