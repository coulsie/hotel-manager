<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $invoice->fne_reference ?? $invoice->invoice_number }}</title>
    <style>
        @page { margin: 20px 25px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.4;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }

        /* En-tête */
        .header-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #1e3a8a; margin-bottom: 18px; }
        .header-table td { padding-bottom: 12px; }
        .hotel-name { font-size: 18px; font-weight: bold; color: #1e3a8a; margin: 0 0 4px 0; }
        .hotel-meta { font-size: 10px; color: #4b5563; margin: 1px 0; }

        /* Bloc Facture & Client */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .box {
            border: 1px solid #d1d5db;
            padding: 10px;
            background-color: #f9fafb;
            vertical-align: top;
        }
        .box-title {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        /* Tableau des prestations */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .items-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            padding: 7px 8px;
            text-align: left;
        }
        .items-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 7px 8px;
            font-size: 10.5px;
        }
        .items-table tr:nth-child(even) td { background-color: #f9fafb; }

        /* Totaux et Bloc FNE (sans tableau imbriqué) */
        .bottom-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .fne-box {
            border: 1.5px solid #047857;
            background-color: #ecfdf5;
            padding: 10px;
            width: 56%;
            vertical-align: top;
        }
        .fne-qr-float {
            float: left;
            width: 90px;
            margin-right: 10px;
        }
        .fne-badge {
            background-color: #047857;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            padding: 3px 6px;
            display: inline-block;
            margin-bottom: 5px;
        }
        .totals-box { width: 42%; vertical-align: top; padding-left: 15px; }
        .total-line {
            padding: 5px 6px;
            border-bottom: 1px solid #e5e7eb;
        }
        .total-ttc-line {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 12px;
            padding: 7px 8px;
            margin-top: 2px;
        }

        /* Pied de page RIB & Mentions */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #d1d5db;
            padding-top: 8px;
            font-size: 9px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\HotelSetting::current();
        $logoPath = $setting->logo ? storage_path('app/public/' . $setting->logo) : null;
    @endphp

    {{-- 1. EN-TÊTE ÉTABLISSEMENT --}}
    <table class="header-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                @if($logoPath && file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo" style="max-height: 55px; margin-bottom: 6px;">
                @endif
                <div class="hotel-name">{{ $setting->hotel_name }}</div>
                @if($setting->address)
                    <div class="hotel-meta">{{ $setting->address }}</div>
                @endif
                @if(!empty($setting->phones))
                    <div class="hotel-meta">Tél : {{ implode(' / ', $setting->phones) }}</div>
                @endif
                @if($setting->email || $setting->website)
                    <div class="hotel-meta">
                        {{ $setting->email }} {{ ($setting->email && $setting->website) ? '|' : '' }} {{ $setting->website }}
                    </div>
                @endif
            </td>
            <td style="width: 40%; vertical-align: top; text-align: right;">
                <div style="font-size: 16px; font-weight: bold; color: #111827;">
                    {{ $invoice->is_credit_note ? 'FACTURE D\'AVOIR' : 'FACTURE NORMALISÉE' }}
                </div>
                <div class="hotel-meta" style="margin-top: 4px;">
                    <strong>N° Interne :</strong> {{ $invoice->invoice_number }}
                </div>
                <div class="hotel-meta">
                    <strong>Date d'émission :</strong> {{ $invoice->created_at->format('d/m/Y à H:i') }}
                </div>
                <div class="hotel-meta" style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed #d1d5db;">
                    @if($setting->ncc)
                        <div><strong>NCC :</strong> {{ $setting->ncc }}</div>
                    @endif
                    @if($setting->rccm)
                        <div><strong>RCCM :</strong> {{ $setting->rccm }}</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    {{-- 2. INFORMATIONS CLIENT & PAIEMENT --}}
    <table class="info-table">
        <tr>
            <td class="box" style="width: 55%;">
                <div class="box-title">Facturé à ({{ $invoice->invoice_type }})</div>
                <div class="font-bold" style="font-size: 12px;">{{ $invoice->client_name }}</div>
                @if($invoice->client_ncc)
                    <div><strong>NCC Client :</strong> {{ $invoice->client_ncc }}</div>
                @endif
                @if($invoice->client_phone)
                    <div>Tél : {{ $invoice->client_phone }}</div>
                @endif
                @if($invoice->client_email)
                    <div>Email : {{ $invoice->client_email }}</div>
                @endif
            </td>
            <td style="width: 3%;"></td>
            <td class="box" style="width: 42%;">
                <div class="box-title">Détails de règlement</div>
                <div><strong>Mode de paiement :</strong> {{ strtoupper($invoice->payment_method) }}</div>
                <div><strong>Point de vente :</strong> {{ $invoice->fne_point_of_sale ?? $setting->fne_point_of_sale }}</div>
                @if($invoice->is_credit_note && $invoice->parentInvoice)
                    <div style="color: #b91c1c; margin-top: 4px;">
                        <strong>Annule la facture :</strong> {{ $invoice->parentInvoice->fne_reference ?? $invoice->parentInvoice->invoice_number }}
                    </div>
                @endif
            </td>
        </tr>
    </table>

    {{-- 3. LIGNES DE FACTURATION --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 42%;">Désignation</th>
                <th class="text-center" style="width: 10%;">Qté</th>
                <th class="text-right" style="width: 18%;">Prix Unitaire HT</th>
                <th class="text-center" style="width: 12%;">Taxe</th>
                <th class="text-right" style="width: 18%;">Total HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price_ht, 0, ',', ' ') }} FCFA</td>
                    <td class="text-center">{{ implode(', ', $item->tax_codes ?? ['TVA 18%']) }}</td>
                    <td class="text-right font-bold">
                        {{ number_format($item->quantity * $item->unit_price_ht - ($item->discount ?? 0), 0, ',', ' ') }} FCFA
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 4. BLOC CERTIFICATION FNE (DGI) & TOTAUX --}}
    <table class="bottom-table">
        <tr>
            {{-- Vignette FNE + QR Code --}}
            <td class="fne-box">
                @if($invoice->isCertified())
                    @php
                        $qrSvg = base64_encode(
                            \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                                ->size(85)
                                ->margin(0)
                                ->generate($invoice->fne_qr_data)
                        );
                    @endphp
                    <div class="fne-qr-float">
                        <img src="data:image/svg+xml;base64,{{ $qrSvg }}" alt="QR Code DGI" style="width: 85px; height: 85px;">
                    </div>
                    <div>
                        <span class="fne-badge">FACTURE NORMALISÉE ÉLECTRONIQUE (DGI)</span>
                        <div style="font-size: 10px; margin-bottom: 2px;">
                            <strong>Réf. FNE :</strong> <span style="color: #065f46; font-weight: bold;">{{ $invoice->fne_reference }}</span>
                        </div>
                        <div style="font-size: 9.5px; margin-bottom: 2px;">
                            <strong>Certifiée le :</strong> {{ $invoice->fne_certified_at?->format('d/m/Y H:i:s') }}
                        </div>
                        <div style="font-size: 8.5px; color: #374151; word-break: break-all;">
                            <strong>ID Sceau :</strong> {{ $invoice->fne_token }}
                        </div>
                    </div>
                    <div style="clear: both;"></div>
                @else
                    <div style="color: #991b1b; font-weight: bold; font-size: 10.5px; margin-bottom: 4px;">
                        DOCUMENT NON CERTIFIÉ FNE
                    </div>
                    <div style="font-size: 9.5px; color: #7f1d1d;">
                        Statut : {{ strtoupper($invoice->fne_status) }} — Facture proforma / interne sans valeur fiscale DGI.
                    </div>
                @endif
            </td>

            {{-- Récapitulatif des montants --}}
            <td class="totals-box">
                <div class="total-line">
                    <span>Total Hors Taxes (HT) :</span>
                    <span class="font-bold" style="float: right;">{{ number_format($invoice->subtotal_ht, 0, ',', ' ') }} FCFA</span>
                    <div style="clear: both;"></div>
                </div>
                <div class="total-line">
                    <span>TVA (18%) :</span>
                    <span style="float: right;">{{ number_format($invoice->tax_amount, 0, ',', ' ') }} FCFA</span>
                    <div style="clear: both;"></div>
                </div>
                @if($invoice->tourist_tax > 0)
                    <div class="total-line">
                        <span>Taxe de séjour / touristique :</span>
                        <span style="float: right;">{{ number_format($invoice->tourist_tax, 0, ',', ' ') }} FCFA</span>
                        <div style="clear: both;"></div>
                    </div>
                @endif
                <div class="total-ttc-line">
                    <span>NET À PAYER (TTC) :</span>
                    <span style="float: right;">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</span>
                    <div style="clear: both;"></div>
                </div>
            </td>
        </tr>
    </table>

    {{-- 5. PIED DE PAGE AVEC COORDONNÉES BANCAIRES (RIB) --}}
    <div class="footer">
        @if(!empty($setting->bank_accounts))
            <div style="margin-bottom: 4px; color: #374151;">
                <strong>Règlement par virement :</strong>
                @foreach($setting->bank_accounts as $account)
                    {{ $account['bank'] }} : {{ $account['iban'] }}{{ !$loop->last ? '  |  ' : '' }}
                @endforeach
            </div>
        @endif
        <div>
            {{ $setting->hotel_name }} — NCC : {{ $setting->ncc ?? 'N/A' }} — RCCM : {{ $setting->rccm ?? 'N/A' }}
        </div>
    </div>
</body>
</html>
