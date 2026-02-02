<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\DemandeReservation;

class ReservationsTableWidget extends Widget
{
    protected static string $view = 'filament.widgets.reservations-table';
    protected static ?int $sort = 9;
    protected static bool $isDiscoverable = false;

    public $reservations = [];

    public function mount(): void
    {
        $this->reservations = DemandeReservation::latest()->take(10)->get();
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
