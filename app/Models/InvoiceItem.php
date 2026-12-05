<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'code',
        'description',
        'quantity',
        'unit_price_ht',
        'discount',
        'tax_codes',
        'total_ht',
    ];

    protected $casts = [
        'quantity'      => 'decimal:2',
        'unit_price_ht' => 'decimal:2',
        'discount'      => 'decimal:2',
        'tax_codes'     => 'array',
        'total_ht'      => 'decimal:2',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
