<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Customer extends Model
{

use \App\Traits\BelongsToHotel;
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'nationality',
        'id_type',
        'id_card_number', // Votre colonne existante conservée
        'address',
        'notes',         'id_front_path',
        'id_back_path',
        'loyalty_points',
        'loyalty_discount',        'id_front_path',
        'loyalty_points',
        'loyalty_discount',




    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
