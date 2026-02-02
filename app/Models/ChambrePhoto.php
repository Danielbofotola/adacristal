<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Chambre;

class ChambrePhoto extends Model
{
    protected $fillable = [
        'chambre_id',
        'chemin_fichier',
        'est_principale',
        'ordre_affichage',
    ];

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }
}
