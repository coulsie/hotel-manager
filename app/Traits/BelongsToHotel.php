<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToHotel
{
    public static function bootBelongsToHotel(): void
    {
        // Remplissage automatique à la création
        static::creating(function ($model) {
            if (empty($model->hotel_id) && Auth::check() && !is_null(Auth::user()->hotel_id)) {
                $model->hotel_id = Auth::user()->hotel_id;
            }
        });

        // Filtrage automatique sur toutes les requêtes Eloquent
        static::addGlobalScope('hotel', function (Builder $builder) {
            if (Auth::check() && !is_null(Auth::user()->hotel_id)) {
                $builder->where($builder->getModel()->getTable() . '.hotel_id', Auth::user()->hotel_id);
            }
        });
    }
}
