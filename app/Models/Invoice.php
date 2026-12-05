<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'reservation_id',
        'user_id',
        'cashier_name',
        'client_name',
        'client_ncc',
        'client_phone',
        'client_email',
        'invoice_type',
        'subtotal_ht',
        'tax_amount',
        'tourist_tax',
        'total_ttc',
        'payment_method',
        'fne_status',
        'fne_reference',
        'fne_token',
        'fne_qr_data',
        'fne_qr_image_path',
        'fne_point_of_sale',
        'fne_certified_at',
        'fne_raw_response',
        'fne_error_message',
        'parent_invoice_id',
        'is_credit_note',
    ];

    protected $casts = [
        'subtotal_ht'      => 'decimal:2',
        'tax_amount'       => 'decimal:2',
        'tourist_tax'      => 'decimal:2',
        'total_ttc'        => 'decimal:2',
        'fne_certified_at' => 'datetime',
        'fne_raw_response' => 'array',
        'is_credit_note'   => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function parentInvoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'parent_invoice_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isCertified(): bool
    {
        return $this->fne_status === 'certified' && !empty($this->fne_reference);
    }
}
