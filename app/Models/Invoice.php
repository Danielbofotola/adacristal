<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'demande_reservation_id',
        'numero_facture',
        'montant_total',
        'montant_paye',
        'statut',
        'description',
        'date_emission',
        'date_echeance',
        'date_paiement',
        'methode_paiement',
        'notes',
    ];

    protected $casts = [
        'date_emission' => 'date',
        'date_echeance' => 'date',
        'date_paiement' => 'date',
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
    ];

    public function demandeReservation(): BelongsTo
    {
        return $this->belongsTo(DemandeReservation::class);
    }

    public function getMontantRestantAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }

    /**
     * Avant de sauvegarder, recalcule le montant total depuis la réservation
     */
    protected static function booted()
    {
        static::saving(function ($model) {
            if ($model->demande_reservation_id) {
                $reservation = DemandeReservation::find($model->demande_reservation_id);
                if ($reservation) {
                    $model->montant_total = $reservation->getMontantTotalAttribute();
                }
            }
        });
    }
}
