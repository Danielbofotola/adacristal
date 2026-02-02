<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalleConference extends Model
{
    protected $table = 'salles_conference';

    protected $fillable = [
        'nom_salle',
        'capacite',
        'equipements',
        'prix_location',
        'disponibilite',
        'photo_salle',
        'description',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(SallePhoto::class, 'salle_id')->orderBy('order');
    }

    public function reservations()
    {
        return $this->hasMany(DemandeReservation::class, 'salle_id');
    }
}
