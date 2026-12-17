<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelPayment extends Model
{
   
    protected $fillable = [
        'hotel_id',
        'receipt_number',
        'months_count',
        'amount',
        'payment_method',
        'reference',
        'period_start',
        'period_end',
        'notes',
        'invoice_id',
        'fne_status',
        'fne_reference',
        'fne_qr_data',
        'currency_code',
        'exchange_rate',
        'foreign_amount',

        ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
        'exchange_rate' => 'decimal:10',
        'foreign_amount' => 'decimal:10',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
