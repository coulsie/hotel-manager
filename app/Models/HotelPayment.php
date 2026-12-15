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
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
