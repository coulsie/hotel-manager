<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'city',
        'phone',
        'email',
        'deployment_mode',
        'plan_type',
        'monthly_fee',
        'max_rooms',
        'status',
        'expires_at',
        'machine_fingerprint',
        'license_key',
    ];

    protected $casts = [
        'expires_at' => 'date',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Empreinte matérielle unique du serveur local (carte mère / nom machine).
     */
    public static function currentMachineFingerprint(): string
    {
        $host = php_uname('n') . '|' . php_uname('m') . '|' . base_path();
        return strtoupper(substr(hash('sha256', $host), 0, 16));
    }

    /**
     * Génère une clé de licence chiffrée infalsifiable (pour Cloud ou Serveur Local Wi-Fi).
     */
    public function generateLicenseKey(): string
    {
        $payload = [
            'hotel_id'    => $this->id,
            'hotel_name'  => $this->name,
            'mode'        => $this->deployment_mode,
            'plan'        => $this->plan_type,
            'max_rooms'   => $this->max_rooms,
            'expires_at'  => $this->expires_at?->format('Y-m-d'),
            'fingerprint' => $this->machine_fingerprint,
            'issued_at'   => now()->toDateString(),
        ];

        $key = Crypt::encryptString(json_encode($payload));
        $this->update(['license_key' => $key]);

        return $key;
    }

    /**
     * Vérifie si la licence de l'hôtel est valide aujourd'hui.
     */
    public function isLicenseValid(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

       
        if ($this->plan_type !== 'lifetime' && $this->expires_at && $this->expires_at->copy()->endOfDay()->isPast()) {
            return false;
        }



        if ($this->deployment_mode === 'local' && !empty($this->machine_fingerprint)) {
            if ($this->machine_fingerprint !== self::currentMachineFingerprint()) {
                return false;
            }
        }

        return true;
    }

        public function payments()
    {
        return $this->hasMany(\App\Models\HotelPayment::class)->orderByDesc('created_at');
    }

}
