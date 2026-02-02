<?php

namespace App\Filament\Widgets;

use App\Models\DemandeReservation;
use Filament\Widgets\Widget;

class ConsommationDetailWidget extends Widget
{
    protected static string $view = 'filament.widgets.consommation-detail';

    protected static ?int $sort = 8;

    public function getStats(): array
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $total = DemandeReservation::whereBetween('date_debut', [$startOfMonth, $endOfMonth])->count();
        $confirme = DemandeReservation::whereBetween('date_debut', [$startOfMonth, $endOfMonth])
            ->where('statut', 'confirme')->count();
        $en_attente = DemandeReservation::whereBetween('date_debut', [$startOfMonth, $endOfMonth])
            ->where('statut', 'en_attente')->count();
        $rejetee = DemandeReservation::whereBetween('date_debut', [$startOfMonth, $endOfMonth])
            ->where('statut', 'rejetee')->count();
        $completee = DemandeReservation::whereBetween('date_debut', [$startOfMonth, $endOfMonth])
            ->where('statut', 'completee')->count();

        $tauxConfirmation = $total > 0 ? round(($confirme / $total) * 100, 2) : 0;
        $tauxCompletion = $total > 0 ? round(($completee / $total) * 100, 2) : 0;
        $tauxRejet = $total > 0 ? round(($rejetee / $total) * 100, 2) : 0;

        return [
            'total' => $total,
            'confirme' => $confirme,
            'en_attente' => $en_attente,
            'rejetee' => $rejetee,
            'completee' => $completee,
            'tauxConfirmation' => $tauxConfirmation,
            'tauxCompletion' => $tauxCompletion,
            'tauxRejet' => $tauxRejet,
        ];
    }
}
