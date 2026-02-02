<?php

namespace App\Filament\Resources\ChambreResource\Widgets;

use App\Models\Chambre;
use App\Models\DemandeReservation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ChambreStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalChambres = Chambre::count();
        
        $disponibles = Chambre::where('disponibilite', true)->count();
        
        $occupees = DemandeReservation::where('chambre_id', '!=', null)
            ->where('statut', 'confirme')
            ->whereBetween('date_debut', [now()->startOfDay(), now()->endOfDay()])
            ->count();
        
        $tauxOccupation = $totalChambres > 0 ? round(($occupees / $totalChambres) * 100, 1) : 0;

        return [
            Stat::make('Total Chambres', $totalChambres)
                ->description('Chambres disponibles')
                ->descriptionIcon('heroicon-m-home')
                ->color('info'),
            
            Stat::make('Disponibles', $disponibles)
                ->description('Libres à la réservation')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Occupées', $occupees)
                ->description('En utilisation aujourd\'hui')
                ->descriptionIcon('heroicon-m-lock-closed')
                ->color('warning'),
            
            Stat::make('Taux d\'Occupation', $tauxOccupation . '%')
                ->description('Aujourd\'hui')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('danger'),
        ];
    }
}
