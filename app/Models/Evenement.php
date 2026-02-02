<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    //
    protected $table = 'evenements';

    protected $fillable = [
        'nom_evenement',
        'description',
        'date_debut',
        'date_fin',
        'capacite_maximum',
        'prix_participation',
        'photo_evenement',
        'est_actif',
        'url_video',
        'background_image',
        'titre_video',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'prix_participation' => 'decimal:2',
        'est_actif' => 'boolean',
    ];
}
