<?php

namespace App\Filament\Resources\EvenementResource\Widgets;

use App\Models\Evenement;
use App\Models\DemandeReservation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EvenementStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalEvenements = Evenement::count();
        
        $aVenir = Evenement::where('date_evenement', '>=', now())->count();
        
        $passes = Evenement::where('date_evenement', '<', now())->count();
        
        $reservationsEvenements = DemandeReservation::where('type_service', 'evenement')
            ->where('statut', 'confirme')
            ->count();

        return [
            Stat::make('Total Événements', $totalEvenements)
                ->description('Tous les événements')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('À venir', $aVenir)
                ->description('Événements futurs')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success'),
            
            Stat::make('Passés', $passes)
                ->description('Événements terminés')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('gray'),
            
            Stat::make('Réservations', $reservationsEvenements)
                ->description('Confirmées')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('warning'),
        ];
    }
}
