<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeReservation extends Model
{
    protected $table = 'demandes_reservations';

    protected $fillable = [
        'nom_client',
        'email_client',
        'telephone_client',
        'type_service',
        'chambre_id',
        'salle_id',
        'piscine_id',
        'date_debut',
        'date_fin',
        'heure_debut',
        'heure_fin',
        'message_client',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    public function salle()
    {
        return $this->belongsTo(SalleConference::class, 'salle_id');
    }

    public function piscine()
    {
        return $this->belongsTo(Piscine::class, 'piscine_id');
    }

    public function historique()
    {
        return $this->hasMany(ReservationHistorique::class, 'demande_reservation_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'demande_reservation_id');
    }

    /**
     * Calcule le montant total basé sur le prix de la chambre et la durée
     */
    public function getMontantTotalAttribute()
    {
        if (!$this->chambre || !$this->prix_nuit) {
            return 0;
        }

        $nombreNuits = $this->date_debut->diffInDays($this->date_fin);
        
        return $nombreNuits * $this->chambre->prix_nuit;
    }

    /**
     * Alias pour la méthode getMontantTotalAttribute
     */
    public function calculerMontant()
    {
        return $this->getMontantTotalAttribute();
    }
}

