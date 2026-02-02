<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\ReservationHistorique;

class HistoriqueRecentsWidget extends Widget
{
        protected static ?int $sort = 8;
    protected static string $view = 'filament.widgets.historique-recents';
    
    protected int | string | array $columnSpan = 'full';

    public int $pollingInterval = 10000; // 10 secondes en millisecondes

    public $historiques = [];

    public function mount(): void
    {
        $this->loadHistoriques();
    }

    public function loadHistoriques(): void
    {
        $this->historiques = ReservationHistorique::with(['demande'])
            ->latest()
            ->take(10)
            ->get();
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
}
