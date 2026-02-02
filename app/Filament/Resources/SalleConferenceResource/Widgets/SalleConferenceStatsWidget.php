<?php

namespace App\Filament\Resources\SalleConferenceResource\Widgets;

use App\Models\SalleConference;
use App\Models\DemandeReservation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalleConferenceStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalSalles = SalleConference::count();
        
        $occupees = DemandeReservation::where('salle_id', '!=', null)
            ->where('statut', 'confirme')
            ->whereBetween('date_debut', [now()->startOfDay(), now()->endOfDay()])
            ->count();
        
        $disponibles = $totalSalles - $occupees;
        
        $reservationsToday = DemandeReservation::where('salle_id', '!=', null)
            ->whereBetween('date_debut', [now()->startOfDay(), now()->endOfDay()])
            ->count();
        
        $tauxOccupation = $totalSalles > 0 ? round(($occupees / $totalSalles) * 100, 1) : 0;

        return [
            Stat::make('Total Salles', $totalSalles)
                ->description('Salles disponibles')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info'),
            
            Stat::make('Disponibles', $disponibles)
                ->description('Libres maintenant')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Occupées', $occupees)
                ->description('En utilisation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Taux d\'Occupation', $tauxOccupation . '%')
                ->description('Aujourd\'hui')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('danger'),
        ];
    }
}
