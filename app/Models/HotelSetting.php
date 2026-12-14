<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use \App\Traits\BelongsToHotel;
class HotelSetting extends Model
{
       protected $fillable = [
        'hotel_id',
        'hotel_name',
        'address',
        'city',
        'phone',
        'phones',
        'email',
        'website',
        'logo',
        'ncc',
        'rccm',
        'vat_rate',
        'tourist_tax_per_night',
        'ticket_retention_days',
        'bank_accounts',
        'fne_enabled',
        'fne_mode',
        'fne_api_url',
        'fne_api_key',
        'fne_point_of_sale',
        'payment_gateway_enabled',
        'payment_gateway_provider',
        'payment_gateway_mode',
        'payment_site_id',
        'payment_api_key',
        'payment_secret_key',
        'cnps_employee_rate',
        'cnps_ceiling',
        'cnps_employer_retirement_rate',
        'cnps_employer_pf_at_rate',
        'cnps_pf_at_ceiling',
        'fdfp_rate',
        'its_ricf_per_part',
        'its_brackets',
    ];


    protected $casts = [
        'phones'                  => 'array',
        'bank_accounts'           => 'array',
        'fne_enabled'             => 'boolean',
        'fne_api_key'             => 'encrypted',
        'vat_rate'                => 'decimal:2',
        'tourist_tax_per_night'   => 'decimal:2',
        'ticket_retention_days'   => 'integer',
        'payment_gateway_enabled' => 'boolean',
        'payment_api_key'         => 'encrypted',
        'payment_secret_key'      => 'encrypted',
    ];

    protected $hidden = [
        'fne_api_key',
        'payment_api_key',
        'payment_secret_key',
    ];

    /**
     * Récupère l'instance unique des paramètres de l'hôtel (mise en cache sur la requête en cours).
     */

        public static function current(): self
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        if ($hotelId) {
            $hotel = \App\Models\Hotel::find($hotelId);

            return self::withoutGlobalScope('hotel')->firstOrCreate(
                ['hotel_id' => $hotelId],
                [
                    'hotel_name'               => $hotel?->name ?? 'Hotel Manager Resort',
                    'address'                  => $hotel?->city ?? 'Abidjan, Côte d\'Ivoire',
                    'email'                    => $hotel?->email,
                    'phones'                   => !empty($hotel?->phone) ? [$hotel->phone, '', ''] : ['', '', ''],
                    'bank_accounts'            => [['bank' => '', 'iban' => '']],
                    'vat_rate'                 => 18.00,
                    'tourist_tax_per_night'    => 0,
                    'ticket_retention_days'    => 2,
                    'fne_enabled'              => false,
                    'fne_mode'                 => 'mock',
                    'fne_api_url'              => 'http://54.247.95.218',
                    'fne_point_of_sale'        => 'CAISSE-01',
                    'payment_gateway_enabled'  => false,
                    'payment_gateway_provider' => 'cinetpay',
                    'payment_gateway_mode'     => 'sandbox',
                ]
            );
        }

        return self::withoutGlobalScope('hotel')->firstOrCreate(
            ['id' => 1],
            [
                'hotel_id'                 => 1,
                'hotel_name'               => 'Hotel Manager Resort',
                'phones'                   => ['', '', ''],
                'bank_accounts'            => [['bank' => '', 'iban' => '']],
                'vat_rate'                 => 18.00,
                'tourist_tax_per_night'    => 0,
                'ticket_retention_days'    => 2,
                'fne_enabled'              => false,
                'fne_mode'                 => 'mock',
                'fne_api_url'              => 'http://54.247.95.218',
                'fne_point_of_sale'        => 'CAISSE-01',
                'payment_gateway_enabled'  => false,
                'payment_gateway_provider' => 'cinetpay',
                'payment_gateway_mode'     => 'sandbox',
            ]
        );
    }


    /**
     * URL publique du logo pour les vues et factures PDF.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }
}
