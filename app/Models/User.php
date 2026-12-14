<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    // HasRoles permet de gérer vos droits / habilitations d'accès à l'hôtel
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */


    protected $fillable = [
        'matricule',
        'name',
        'email',
        'password',
        'must_change_password',
        'password_reset_requested',
        'hotel_id',

    ];


    /**
     * Les attributs qui doivent être masqués pour les tableaux ou exports JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Obtenir les attributs à transtyper (Casting).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Gère automatiquement le hachage du mot de passe
        ];
    }
}
