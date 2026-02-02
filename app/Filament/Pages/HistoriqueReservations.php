<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\ReservationHistorique;

class HistoriqueReservations extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static string $view = 'filament.pages.historique-reservations';

    protected static ?string $navigationLabel = 'Historique';

    protected static ?string $title = 'Historique des Réservations';

    protected static ?int $navigationSort = 2;

    public function getAllHistoriques()
    {
        return ReservationHistorique::with('demande')->latest()->get();
    }

    public function getActionLabel($action): string
    {
        return match($action) {
            'created' => 'Création',
            'updated' => 'Modification',
            'status_changed' => 'Changement de statut',
            'deleted' => 'Suppression',
            default => $action,
        };
    }

    public function getActionColor($action): string
    {
        return match($action) {
            'created' => 'success',
            'updated' => 'info',
            'status_changed' => 'warning',
            'deleted' => 'danger',
            default => 'gray',
        };
    }
}
