<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'titre',
        'sous_titre',
        'bouton_texte',
        'bouton_lien',
        'image',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];
}
