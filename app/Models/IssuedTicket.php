<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IssuedTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_id',
        'event_ticket_id',
        'ticket_code',
        'holder_name',
        'holder_phone',
        'holder_email',
        'scanned_at',
    ];

    /**
     * Convertir automatiquement scanned_at en instance Carbon (date/heure)
     * pour pouvoir utiliser $ticket->scanned_at->format('d/m/Y H:i') dans vos vues.
     */
    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    /**
     * La facture / le paiement associé à ce billet.
     */
    public function billing(): BelongsTo
    {
        return $this->belongsTo(Billing::class);
    }

    /**
     * Le type ou la catégorie du billet d'événement (VIP, Standard, etc.).
     */
       public function eventTicket(): BelongsTo
    {
        return $this->belongsTo(EventTicket::class);
    }

    /**
     * Helper pratique pour vérifier rapidement si le billet a déjà été scanné à l'entrée.
     */
    public function isScanned(): bool
    {
        return !is_null($this->scanned_at);
    }



}



