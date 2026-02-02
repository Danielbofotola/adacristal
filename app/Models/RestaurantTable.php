<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    protected $table = 'restaurant_tables';

    protected $fillable = [
        'numero_table',
        'intitule',
        'capacite',
        'localisation',
        'disponibilite',
    ];

    protected $casts = [
        'disponibilite' => 'boolean',
    ];
}
