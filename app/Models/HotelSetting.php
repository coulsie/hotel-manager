<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HotelSetting extends Model
{
    protected $fillable = [
        'hotel_name',
        'address',
        'phones',
        'email',
        'website',
        'logo',
        'ncc',
        'rccm',
        'vat_rate',
        'tourist_tax_per_night',
        'bank_accounts',
        'fne_enabled',
        'fne_mode',
        'fne_api_url',
        'fne_api_key',
        'fne_point_of_sale',
    ];

    protected $casts = [
        'phones'                => 'array',
        'bank_accounts'         => 'array',
        'fne_enabled'           => 'boolean',
        'fne_api_key'           => 'encrypted',
        'vat_rate'              => 'decimal:2',
        'tourist_tax_per_night' => 'decimal:2',
    ];

    protected $hidden = [
        'fne_api_key',
    ];

    /**
     * Récupère l'instance unique des paramètres de l'hôtel (mise en cache sur la requête en cours).
     */
    public static function current(): self
    {
        return once(function () {
            return self::firstOrCreate(['id' => 1], [
                'hotel_name'            => 'Hotel Manager Resort',
                'phones'                => ['', '', ''],
                'bank_accounts'         => [['bank' => '', 'iban' => '']],
                'vat_rate'              => 18.00,
                'tourist_tax_per_night' => 0,
                'fne_enabled'           => false,
                'fne_mode'              => 'mock',
                'fne_api_url'           => 'http://54.247.95.218',
                'fne_point_of_sale'     => 'CAISSE-01',
            ]);
        });
    }

    /**
     * URL publique du logo pour les vues et factures PDF.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }
}
