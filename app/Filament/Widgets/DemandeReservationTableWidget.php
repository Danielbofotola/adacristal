<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\DemandeReservation;

class DemandeReservationTableWidget extends Widget
{
    protected static string $view = 'filament.widgets.demande-reservation-table';
    protected static ?int $sort = 10;
    public $demandes = [];

    public function mount(): void
    {
        $this->demandes = DemandeReservation::latest()->get();
    }

    public function getTypeServiceLabel($type): string
    {
        return match($type) {
            'hotel' => 'Hôtel',
            'conference' => 'Salle de Conférence',
            'restaurant' => 'Restaurant',
            'club' => 'Club',
            default => $type,
        };
    }

    public function getStatutLabel($statut): string
    {
        return match($statut) {
            'en_attente' => 'En attente',
            'confirme' => 'Confirmée',
            'annule' => 'Annulée',
            default => $statut,
        };
    }
}
