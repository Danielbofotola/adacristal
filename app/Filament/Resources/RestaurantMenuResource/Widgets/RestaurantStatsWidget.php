<?php

namespace App\Filament\Resources\RestaurantMenuResource\Widgets;

use App\Models\RestaurantMenu;
use App\Models\DemandeReservation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RestaurantStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalMenus = RestaurantMenu::count();
        
        $menusActifs = RestaurantMenu::where('disponibilite', true)->count();
        
        $commandesAujourdhui = DemandeReservation::where('type_service', 'restaurant')
            ->whereBetween('date_debut', [now()->startOfDay(), now()->endOfDay()])
            ->count();
        
        $commandesConfirmees = DemandeReservation::where('type_service', 'restaurant')
            ->where('statut', 'confirme')
            ->count();

        return [
            Stat::make('Total Menus', $totalMenus)
                ->description('Menus disponibles')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('info'),
            
            Stat::make('Actifs', $menusActifs)
                ->description('Menus disponibles')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Commandes Aujourd\'hui', $commandesAujourdhui)
                ->description('Réservations restaurant')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Commandes Confirmées', $commandesConfirmees)
                ->description('En total')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('danger'),
        ];
    }
}
