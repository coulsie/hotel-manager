<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\HotelSetting;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class DocumentShareController extends Controller
{
    /**
     * Envoyer une Facture FNE (PDF) ou un Reçu d'encaissement (PDF) par Email au client.
     */
    public function sendBillingEmail(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'recipient_email' => 'required|email|max:191',
            'recipient_name'  => 'nullable|string|max:191',
            'document_type'   => 'required|in:fne_invoice,receipt',
            'invoice_id'      => 'nullable|required_if:document_type,fne_invoice|exists:invoices,id',
            'billing_id'      => 'nullable|required_if:document_type,receipt|exists:billings,id',
            'custom_message'  => 'nullable|string|max:1000',
        ]);

        $setting       = HotelSetting::current();
        $hotelName     = $setting->hotel_name ?? 'Hotel Manager';
        $recipientMail = $validated['recipient_email'];
        $recipientName = $validated['recipient_name'] ?: 'Cher(e) Client(e)';

        try {
            if ($validated['document_type'] === 'fne_invoice') {
                $invoice = Invoice::with(['items', 'parentInvoice'])
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->findOrFail($validated['invoice_id']);

                $pdfView = view()->exists('invoices.pdf') ? 'invoices.pdf' : 'pdf.billing.fne_invoice';
                $pdf     = Pdf::loadView($pdfView, compact('invoice', 'setting'));

                $docNumber   = $invoice->fne_reference ?: $invoice->invoice_number;
                $fileName    = "Facture_FNE_{$docNumber}.pdf";
                $subject     = "Votre Facture Normalisée FNE n° {$docNumber} — {$hotelName}";
                $amountLabel = number_format((float) $invoice->total_ttc, 0, ',', ' ') . ' F CFA TTC';
            } else {
                $billing = Billing::with(['room', 'order.orderItems.menuItem', 'eventTicket.event'])
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->findOrFail($validated['billing_id']);

                $pdfView = view()->exists('billing.print') ? 'billing.print' : 'pdf.billing.print';
                $pdf     = Pdf::loadView($pdfView, compact('billing', 'setting'));

                $docNumber   = $billing->receipt_number;
                $fileName    = "Recu_{$docNumber}.pdf";
                $subject     = "Votre Reçu de Paiement n° {$docNumber} — {$hotelName}";
                $amountLabel = number_format((float) $billing->amount_paid, 0, ',', ' ') . ' F CFA';
            }

            $pdfBytes  = $pdf->output();
            $extraNote = !empty($validated['custom_message']) ? "\n\nNote : " . $validated['custom_message'] : '';

            $bodyText = "Bonjour {$recipientName},\n\n"
                . "Veuillez trouver ci-joint votre document officiel ({$docNumber}) d'un montant de {$amountLabel}, émis par {$hotelName}.\n"
                . "Nous vous remercions pour votre confiance et restons à votre entière disposition."
                . $extraNote
                . "\n\nCordialement,\n{$hotelName}"
                . (!empty($setting->phone) ? "\nTél : {$setting->phone}" : '');

            Mail::raw($bodyText, function ($message) use ($recipientMail, $recipientName, $subject, $pdfBytes, $fileName) {
                $message->to($recipientMail, $recipientName)
                    ->subject($subject)
                    ->attachData($pdfBytes, $fileName, ['mime' => 'application/pdf']);
            });

            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::record(
                    'ENVOI_EMAIL_DOCUMENT',
                    'Finance & FNE',
                    $docNumber,
                    "Envoi par email à {$recipientMail} ({$amountLabel})."
                );
            }

            return back()->with('success', "Document ({$docNumber}) envoyé par email avec son PDF à {$recipientMail} !");
        } catch (\Throwable $e) {
            return back()->with('error', "Échec de l'envoi d'email (vérifiez MAIL_* dans votre fichier .env) : " . $e->getMessage());
        }
    }
}
