<?php

namespace App\Mail;

use App\Models\Billing;
use App\Models\HotelSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventTicketsMail extends Mailable
{
    use Queueable, SerializesModels;

    public Billing $billing;
    public HotelSetting $setting;

    public function __construct(Billing $billing)
    {
        $this->billing = $billing;
        $this->setting = HotelSetting::current();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vos Billets de Spectacle (' . $this->billing->receipt_number . ') — ' . ($this->setting->hotel_name ?? 'Hotel Manager'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-tickets',
        );
    }
}
