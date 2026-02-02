<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Welcome extends Model
{
    protected $fillable = [
        'titre',
        'paragraphe1',
        'paragraphe2',
        'bouton_texte',
        'bouton_lien',
        'image1',
        'image2',
        'image3',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];
}
