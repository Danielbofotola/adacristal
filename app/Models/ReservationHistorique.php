<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationHistorique extends Model
{
    protected $table = 'reservation_historiques';

    protected $fillable = [
        'demande_reservation_id',
        'action',
        'ancien_statut',
        'nouveau_statut',
        'description',
        'utilisateur',
        'ancien_donnees',
        'nouveau_donnees',
    ];

    protected $casts = [
        'ancien_donnees' => 'array',
        'nouveau_donnees' => 'array',
    ];

    public function demande()
    {
        return $this->belongsTo(DemandeReservation::class, 'demande_reservation_id');
    }
}
