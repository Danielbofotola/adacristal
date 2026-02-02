<?php

namespace App\Observers;

use App\Models\DemandeReservation;
use App\Models\ReservationHistorique;

class DemandeReservationObserver
{
    /**
     * Handle the DemandeReservation "created" event.
     */
    public function created(DemandeReservation $demandeReservation): void
    {
        ReservationHistorique::create([
            'demande_reservation_id' => $demandeReservation->id,
            'action' => 'created',
            'nouveau_statut' => $demandeReservation->statut,
            'description' => 'Réservation créée',
            'utilisateur' => auth()->user()?->name ?? 'Système',
            'nouveau_donnees' => $demandeReservation->toArray(),
        ]);
    }

    /**
     * Handle the DemandeReservation "updated" event.
     */
    public function updated(DemandeReservation $demandeReservation): void
    {
        $ancien_statut = $demandeReservation->getOriginal('statut');
        $nouveau_statut = $demandeReservation->statut;

        if ($ancien_statut !== $nouveau_statut) {
            ReservationHistorique::create([
                'demande_reservation_id' => $demandeReservation->id,
                'action' => 'status_changed',
                'ancien_statut' => $ancien_statut,
                'nouveau_statut' => $nouveau_statut,
                'description' => "Statut changé de {$ancien_statut} à {$nouveau_statut}",
                'utilisateur' => auth()->user()?->name ?? 'Système',
                'ancien_donnees' => $demandeReservation->getOriginal(),
                'nouveau_donnees' => $demandeReservation->toArray(),
            ]);
        } else {
            ReservationHistorique::create([
                'demande_reservation_id' => $demandeReservation->id,
                'action' => 'updated',
                'description' => 'Réservation modifiée',
                'utilisateur' => auth()->user()?->name ?? 'Système',
                'ancien_donnees' => $demandeReservation->getOriginal(),
                'nouveau_donnees' => $demandeReservation->toArray(),
            ]);
        }
    }

    /**
     * Handle the DemandeReservation "deleted" event.
     */
    public function deleting(DemandeReservation $demandeReservation): void
    {
        ReservationHistorique::create([
            'demande_reservation_id' => $demandeReservation->id,
            'action' => 'deleted',
            'ancien_statut' => $demandeReservation->statut,
            'description' => 'Réservation supprimée',
            'utilisateur' => auth()->user()?->name ?? 'Système',
            'ancien_donnees' => $demandeReservation->toArray(),
        ]);
    }

    /**
     * Handle the DemandeReservation "restored" event.
     */
    public function restored(DemandeReservation $demandeReservation): void
    {
        //
    }

    /**
     * Handle the DemandeReservation "force deleted" event.
     */
    public function forceDeleted(DemandeReservation $demandeReservation): void
    {
        //
    }
}
