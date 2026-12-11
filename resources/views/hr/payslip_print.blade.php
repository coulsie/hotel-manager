<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de Paie - {{ $payroll->full_name }} ({{ $payroll->period }})</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
            font-size: 13px;
            line-height: 1.45;
        }
        .no-print-bar {
            max-width: 800px;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 9px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            border: none;
        }
        .btn-back { background: #e2e8f0; color: #1e293b; }
        .btn-print { background: #0f172a; color: #ffffff; }
        .payslip-page {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 32px 36px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.07);
        }
        .header-grid {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .hotel-brand {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            max-width: 62%;
        }
        .hotel-logo {
            max-height: 64px;
            max-width: 110px;
            object-fit: contain;
            border-radius: 6px;
        }
        .hotel-name {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            color: #0f172a;
            margin: 0 0 4px 0;
        }
        .hotel-meta {
            font-size: 11.5px;
            color: #475569;
        }
        .doc-badge-box {
            text-align: right;
        }
        .doc-badge {
            display: inline-block;
            background: #0f172a;
            color: #f8fafc;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.6px;
            padding: 6px 14px;
            border-radius: 6px;
            margin-bottom: 6px;
        }
        .info-boxes {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
        }
        .info-card {
            flex: 1;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 15px;
        }
        .info-card-title {
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }
        .info-card div { margin-bottom: 3px; }
        table.payroll-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.payroll-table th {
            background: #0f172a;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.4px;
            padding: 9px 12px;
            border: 1px solid #0f172a;
        }
        table.payroll-table td {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
        }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-danger { color: #dc2626; }
        .text-primary { color: #1d4ed8; }
        .text-success { color: #047857; }
        .fw-bold { font-weight: 700; }
        .subtotal-row td {
            background: #f1f5f9;
            font-weight: 700;
        }
        .net-row td {
            background: #ecfdf5;
            border-top: 2px solid #059669;
            border-bottom: 2px solid #059669;
            color: #065f46;
            font-weight: 800;
            font-size: 15px;
            padding: 12px;
        }
        .employer-box {
            background: #f8fafc;
            border: 1px dashed #94a3b8;
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 11.5px;
            color: #334155;
            display: flex;
            justify-content: space-between;
            margin-bottom: 26px;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            margin-top: 24px;
            text-align: center;
        }
        .sig-col {
            flex: 1;
        }
        .sig-title {
            font-weight: 700;
            margin-bottom: 52px;
        }
        .sig-line {
            border-top: 1px solid #94a3b8;
            padding-top: 5px;
            font-size: 11px;
            color: #64748b;
        }
        .footer-note {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10.5px;
            color: #64748b;
        }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body { background: #ffffff; padding: 0; }
            .no-print-bar { display: none !important; }
            .payslip-page {
                box-shadow: none;
                border: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
   
    @php
        $hotelSetting = $setting ?? \App\Models\HotelSetting::current();
        $rawLogo = $hotelSetting?->logo ?? $hotelSetting?->logo_path ?? $hotelSetting?->hotel_logo ?? null;
        $logoUrl = null;
        if (!empty($rawLogo)) {
            $logoUrl = str_starts_with($rawLogo, 'http')
                ? $rawLogo
                : asset('storage/' . ltrim($rawLogo, '/'));
        }
        $totalBrut     = (float) $payroll->base_salary + (float) $payroll->bonuses;
        $calcFallback  = \App\Http\Controllers\PayrollController::calculateIvorianTaxes($totalBrut, (float)($payroll->fiscal_parts ?? 1.0));
        $cnpsSalDisp   = (float) $payroll->cnps_deduction > 0 ? (float) $payroll->cnps_deduction : $calcFallback['cnps_employee'];
        $itsSalDisp    = (float) ($payroll->its_deduction ?? 0) > 0 ? (float) $payroll->its_deduction : $calcFallback['its_net'];
        $fdfpEmpDisp   = (float) ($payroll->fdfp_employer ?? 0) > 0 ? (float) $payroll->fdfp_employer : $calcFallback['fdfp_employer'];
        $cnpsEmpDisp   = (float) ($payroll->cnps_employer ?? 0) > 0 ? (float) $payroll->cnps_employer : $calcFallback['cnps_employer'];
        $totalRetenues = $cnpsSalDisp + $itsSalDisp + (float) $payroll->other_deductions + (float) $payroll->advances_deducted;
    @endphp

    <div class="no-print-bar">
        <a href="{{ route('hr.payroll.index', ['month' => $payroll->period]) }}" class="btn btn-back">
            ← Retour à la Paie
        </a>
        <button onclick="window.print()" class="btn btn-print">
            🖨️ Imprimer / Enregistrer PDF
        </button>
    </div>

    <div class="payslip-page">
        <!-- En-tête Établissement & Période -->
        <div class="header-grid">
            <div class="hotel-brand">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" class="hotel-logo">
                @endif
                <div>
                    <h1 class="hotel-name">{{ $hotelSetting?->hotel_name ?? 'Grand Hôtel Lagune Abidjan' }}</h1>
                    <div class="hotel-meta">
                        @if(!empty($hotelSetting?->address))
                            <div>{{ $hotelSetting->address }}</div>
                        @endif
                        <div>
                            @if(!empty($hotelSetting?->phone)) Tél : <strong>{{ $hotelSetting->phone }}</strong> @endif
                            @if(!empty($hotelSetting?->email)) | Email : {{ $hotelSetting->email }} @endif
                        </div>
                        <div>
                            @if(!empty($hotelSetting?->ncc)) NCC : <strong>{{ $hotelSetting->ncc }}</strong> @endif
                            @if(!empty($hotelSetting?->rccm)) | RCCM : <strong>{{ $hotelSetting->rccm }}</strong> @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="doc-badge-box">
                <div class="doc-badge">BULLETIN DE PAIE</div>
                <div class="fw-bold" style="text-transform: capitalize;">
                    Période : {{ $periodStart->translatedFormat('F Y') }}
                </div>
                <div class="hotel-meta">
                    Réf. Caisse : <strong>{{ $payroll->expense_voucher ?? 'N/A' }}</strong><br>
                    Édité le : {{ \Carbon\Carbon::parse($payroll->paid_at)->format('d/m/Y') }}
                </div>
            </div>
        </div>

        <!-- Identification Salarié & Poste -->
        <div class="info-boxes">
            <div class="info-card">
                <div class="info-card-title">Identification du Salarié</div>
                <div class="fw-bold" style="font-size: 14.5px; color: #0f172a;">{{ $payroll->full_name }}</div>
                <div>Matricule : <strong>{{ $payroll->matricule }}</strong></div>
                <div>N° CNPS : <strong>{{ $payroll->cnps_number ?: 'Non renseigné' }}</strong></div>
                <div>Parts Fiscales (RICF) : <strong>{{ number_format((float)($payroll->fiscal_parts ?? 1), 1, ',', '') }} part(s)</strong></div>
            </div>
            <div class="info-card">
                <div class="info-card-title">Emploi & Règlement</div>
                <div>Fonction : <strong>{{ $payroll->position }}</strong></div>
                <div>Service : <strong>{{ $payroll->department }}</strong></div>
                @if(!empty($payroll->hire_date))
                    <div>Date d'embauche : <strong>{{ \Carbon\Carbon::parse($payroll->hire_date)->format('d/m/Y') }}</strong></div>
                @endif
                <div>Mode de règlement : <strong>{{ $payroll->payment_method }}</strong></div>
            </div>
        </div>

        <!-- Tableau des Rubriques de Paie -->
        <!-- Tableau Détaillé des Rubriques de Paie -->
               <!-- Tableau Détaillé des Rubriques de Paie -->
        <table class="payroll-table">
            <thead>
                <tr>
                    <th class="text-left" style="width: 44%;">Rubriques de Paie</th>
                    <th class="text-right" style="width: 16%;">Base</th>
                    <th class="text-right" style="width: 10%;">Taux</th>
                    <th class="text-right" style="width: 15%;">Gains (+)</th>
                    <th class="text-right" style="width: 15%;">Retenues (-)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $cnpsEmployeeRate = (float) ($hotelSetting?->cnps_employee_rate ?? 6.30);
                    $cnpsCeiling      = (float) ($hotelSetting?->cnps_ceiling ?? 3375000);
                    $cnpsBase         = min($totalBrut, $cnpsCeiling);
                    $fdfpRate         = (float) ($hotelSetting?->fdfp_rate ?? 1.20);
                @endphp

                <tr>
                    <td class="fw-bold">Salaire de Base Mensuel</td>
                    <td class="text-right">{{ number_format($payroll->base_salary, 0, ',', ' ') }} F</td>
                    <td class="text-right">—</td>
                    <td class="text-right fw-bold">{{ number_format($payroll->base_salary, 0, ',', ' ') }} F</td>
                    <td class="text-right">—</td>
                </tr>

                @if((float) $payroll->bonuses > 0)
                    <tr>
                        <td class="fw-bold">Primes, Indemnités & Transport</td>
                        <td class="text-right">{{ number_format($payroll->bonuses, 0, ',', ' ') }} F</td>
                        <td class="text-right">—</td>
                        <td class="text-right fw-bold text-primary">{{ number_format($payroll->bonuses, 0, ',', ' ') }} F</td>
                        <td class="text-right">—</td>
                    </tr>
                @endif

                <!-- Retenue CNPS Pension Salarié (toujours affichée pour clarté légale) -->
                <tr>
                    <td>Cotisation Sociale CNPS — Pension Retraite (Part Salariale)</td>
                    <td class="text-right">{{ number_format($cnpsBase, 0, ',', ' ') }} F</td>
                    <td class="text-right">{{ number_format($cnpsEmployeeRate, 2, ',', '') }}%</td>
                    <td class="text-right">—</td>
                    <td class="text-right text-danger">{{ number_format($payroll->cnps_deduction, 0, ',', ' ') }} F</td>
                </tr>

                <!-- Retenue ITS DGI (toujours affichée avec mention exonération si 0 F) -->
                <tr>
                    <td>
                        Impôt sur les Traitements et Salaires (ITS Net DGI — {{ number_format((float)($payroll->fiscal_parts ?? 1), 1, ',', '') }} part(s))
                        @if((float) ($payroll->its_deduction ?? 0) == 0)
                            <div style="font-size: 10.5px; color: #64748b;">Exonéré (Brut ≤ 75 000 F ou couvert par RICF)</div>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($totalBrut, 0, ',', ' ') }} F</td>
                    <td class="text-right">Barème</td>
                    <td class="text-right">—</td>
                    <td class="text-right text-danger">{{ number_format($payroll->its_deduction ?? 0, 0, ',', ' ') }} F</td>
                </tr>

                @if((float) $payroll->other_deductions > 0)
                    <tr>
                        <td>Autres Retenues / Absences</td>
                        <td class="text-right">—</td>
                        <td class="text-right">—</td>
                        <td class="text-right">—</td>
                        <td class="text-right text-danger">{{ number_format($payroll->other_deductions, 0, ',', ' ') }} F</td>
                    </tr>
                @endif

                @if((float) $payroll->advances_deducted > 0)
                    <tr>
                        <td class="fw-bold">Déduction Acomptes & Avances sur Salaire du Mois</td>
                        <td class="text-right">—</td>
                        <td class="text-right">—</td>
                        <td class="text-right">—</td>
                        <td class="text-right text-danger fw-bold">{{ number_format($payroll->advances_deducted, 0, ',', ' ') }} F</td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr class="subtotal-row">
                    <td colspan="3" class="text-right" style="text-transform: uppercase;">Totaux Salaire Brut & Retenues :</td>
                    <td class="text-right">{{ number_format($totalBrut, 0, ',', ' ') }} F</td>
                    <td class="text-right text-danger">{{ number_format($totalRetenues, 0, ',', ' ') }} F</td>
                </tr>
                <tr class="net-row">
                    <td colspan="3" style="text-transform: uppercase;">NET À PAYER VERSÉ AU SALARIÉ</td>
                    <td colspan="2" class="text-right">{{ number_format($payroll->net_salary, 0, ',', ' ') }} F CFA</td>
                </tr>
            </tfoot>
        </table>

        <!-- Détail des Charges Patronales (Employeur — Côte d'Ivoire) -->
        <div class="info-card" style="margin-bottom: 24px; background: #f8fafc;">
            <div class="info-card-title">Détail des Charges Sociales & Fiscales Patronales (À la charge de l'employeur)</div>
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 12px;">
                <div>
                    <strong>FDFP ({{ number_format($fdfpRate, 2, ',', '') }}%) :</strong>
                    {{ number_format($payroll->fdfp_employer ?? 0, 0, ',', ' ') }} F
                    <span style="color: #64748b;">(Taxe Apprentissage + FPC)</span>
                </div>
                <div>
                    <strong>CNPS Patronale :</strong>
                    {{ number_format($payroll->cnps_employer ?? 0, 0, ',', ' ') }} F
                    <span style="color: #64748b;">(Retraite + Prestations Familiales + AT)</span>
                </div>
                <div>
                    <strong>Coût Total Employeur :</strong>
                    <span class="fw-bold text-primary">{{ number_format($totalBrut + (float)($payroll->fdfp_employer ?? 0) + (float)($payroll->cnps_employer ?? 0), 0, ',', ' ') }} F CFA</span>
                </div>
            </div>
        </div>


        

        <!-- Signatures -->
        <div class="signatures">
            <div class="sig-col">
                <div class="sig-title">Signature du Salarié</div>
                <div class="sig-line">Précédée de la mention « Lu et approuvé, pour acquit »</div>
            </div>
            <div class="sig-col">
                <div class="sig-title">La Direction / Comptabilité</div>
                <div class="sig-line">Cachet & Signature — {{ $hotelSetting?->hotel_name ?? 'Direction' }}</div>
            </div>
        </div>

        <div class="footer-note">
            Bulletin de paie conforme aux dispositions du Code du Travail de Côte d'Ivoire — À conserver sans limitation de durée.
        </div>
    </div>
</body>
</html>
