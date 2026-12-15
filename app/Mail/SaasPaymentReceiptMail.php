<?php

namespace App\Mail;

use App\Models\HotelPayment;
use App\Models\HotelSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SaasPaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public HotelPayment $payment,
        public HotelSetting $editorSetting
    ) {}

    public function envelope(): Envelope
    {
        $subject = "Confirmation de règlement ({$this->payment->receipt_number}) — {$this->editorSetting->hotel_name}";
        if ($this->payment->fne_status === 'certified' && !empty($this->payment->fne_reference)) {
            $subject .= " | Facture FNE {$this->payment->fne_reference}";
        }

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.saas_payment_receipt');
    }
}