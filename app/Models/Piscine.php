<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piscine extends Model
{
    protected $table = 'piscines';

    protected $fillable = [
        'nom_piscine',
        'type_piscine',
        'capacite',
        'prix_heure',
        'description',
        'disponibilite',
    ];

    public function photos()
    {
        return $this->hasMany(PiscinePhoto::class);
    }

    public function reservations()
    {
        return $this->hasMany(DemandeReservation::class, 'piscine_id');
    }
}
