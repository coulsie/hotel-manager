<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de Règlement & Facture FNE</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Roboto, Arial, sans-serif; color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 15px;">
        <tr>
            <td align="center">
                <table width="620" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 8px 24px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding:28px 32px; color:#ffffff;">
                            <div style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#fde047; font-weight:bold;">
                                Confirmation d'Abonnement SaaS
                            </div>
                            <h2 style="margin:6px 0 0 0; font-size:22px;">{{ strtoupper($editorSetting->hotel_name ?? 'HOTEL MANAGER SAAS') }}</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin-top:0; font-size:15px;">Bonjour Direction <strong>{{ $payment->hotel?->name }}</strong>,</p>
                            <p style="font-size:14px; line-height:1.6; color:#475569;">
                                Nous vous confirmons la bonne réception de votre règlement d'abonnement ainsi que la prolongation de votre licence d'utilisation.
                            </p>
                            <table width="100%" cellpadding="10" cellspacing="0" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; margin:20px 0; font-size:14px;">
                                <tr>
                                    <td style="color:#64748b;">Reçu N° :</td>
                                    <td align="right" style="font-weight:bold; color:#1e3a8a;">{{ $payment->receipt_number }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Montant réglé :</td>
                                    <td align="right" style="font-weight:bold; color:#059669;">{{ number_format((float) $payment->amount, 0, ',', ' ') }} F CFA</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Mode de paiement :</td>
                                    <td align="right" style="font-weight:bold;">{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Période couverte :</td>
                                    <td align="right" style="font-weight:bold;">{{ $payment->months_count }} mois (jusqu'au {{ $payment->period_end?->format('d/m/Y') }})</td>
                                </tr>
                                @if($payment->fne_status === 'certified' && !empty($payment->fne_reference))
                                    <tr>
                                        <td style="color:#64748b;">Référence FNE (DGI) :</td>
                                        <td align="right" style="font-weight:bold; color:#059669;">{{ $payment->fne_reference }}</td>
                                    </tr>
                                @endif
                            </table>

                            @if($payment->fne_status === 'certified' && !empty($payment->fne_reference))
                                <table width="100%" cellpadding="14" cellspacing="0" style="background:#ecfdf5; border:1px solid #a7f3d0; border-left:4px solid #10b981; border-radius:8px; margin-bottom:20px;">
                                    <tr>
                                        <td valign="middle" style="font-size:13px; color:#065f46;">
                                            <strong style="font-size:14px;">Facture Normalisée Électronique (DGI-CI) certifiée</strong><br><br>
                                            Référence officielle : <code style="background:#ffffff; padding:2px 6px; border-radius:4px; font-weight:bold;">{{ $payment->fne_reference }}</code><br>
                                            <span style="font-size:12px; color:#047857;">Scannez le QR Code ci-contre pour vérifier l'authenticité auprès de la DGI.</span>
                                        </td>
                                        @if(!empty($payment->fne_qr_data) && isset($message))
                                            @php
                                                $qrPngData = null;
                                                if (function_exists('imagecreate') && class_exists(\BaconQrCode\Encoder\Encoder::class)) {
                                                    $qrCodeObj = \BaconQrCode\Encoder\Encoder::encode($payment->fne_qr_data, \BaconQrCode\Common\ErrorCorrectionLevel::M());
                                                    $matrix    = $qrCodeObj->getMatrix();
                                                    $size      = $matrix->getWidth();
                                                    $scale     = 4;
                                                    $margin    = 2;
                                                    $imgSize   = ($size + $margin * 2) * $scale;
                                                    $im        = imagecreate($imgSize, $imgSize);
                                                    $white     = imagecolorallocate($im, 255, 255, 255);
                                                    $black     = imagecolorallocate($im, 15, 23, 42);
                                                    for ($y = 0; $y < $size; $y++) {
                                                        for ($x = 0; $x < $size; $x++) {
                                                            if ($matrix->get($x, $y) === 1) {
                                                                imagefilledrectangle(
                                                                    $im,
                                                                    ($x + $margin) * $scale,
                                                                    ($y + $margin) * $scale,
                                                                    ($x + $margin + 1) * $scale - 1,
                                                                    ($y + $margin + 1) * $scale - 1,
                                                                    $black
                                                                );
                                                            }
                                                        }
                                                    }
                                                    ob_start();
                                                    imagepng($im);
                                                    $qrPngData = ob_get_clean();
                                                    imagedestroy($im);
                                                }
                                            @endphp
                                            @if(!empty($qrPngData))
                                                <td width="120" align="center" valign="middle" style="background:#ffffff; border-radius:8px; padding:8px; border:1px solid #d1fae5;">
                                                    <img src="{{ $message->embedData($qrPngData, 'qr-fne-' . $payment->receipt_number . '.png', 'image/png') }}" alt="QR Code FNE DGI" width="105" height="105" style="display:block;">
                                                </td>
                                            @endif
                                        @endif
                                    </tr>
                                </table>
                            @endif

                            <p style="font-size:13px; color:#64748b; margin-bottom:0;">
                                Merci pour votre confiance.<br>
                                <strong>L'équipe {{ $editorSetting->hotel_name ?? 'Hotel Manager' }}</strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc; padding:16px 32px; text-align:center; font-size:12px; color:#94a3b8; border-top:1px solid #e2e8f0;">
                            {{ $editorSetting->hotel_name }} • {{ $editorSetting->address ?: 'Abidjan, Côte d\'Ivoire' }}
                            @if(!empty($editorSetting->ncc)) • NCC : {{ $editorSetting->ncc }} @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>