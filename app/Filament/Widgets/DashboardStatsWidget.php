<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Chambre;
use App\Models\DemandeReservation;
use App\Models\Evenement;
use App\Models\RestaurantMenu;

/**
 * Dashboard Statistics Widget
 * 
 * Displays key statistics about:
 * - Available and unavailable rooms
 * - Pending and confirmed reservations
 * - Active events
 * - Restaurant menus
 */
class DashboardStatsWidget extends BaseWidget
{

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Chambres Statistics
        $chambresDisponibles = Chambre::where('disponibilite', true)->count();
        $chambresIndisponibles = Chambre::where('disponibilite', false)->count();
        
        // Demandes Réservations Statistics
        $demandesEnAttente = DemandeReservation::where('statut', 'en_attente')->count();
        $demandesConfirmees = DemandeReservation::where('statut', 'confirme')->count();
        
        // Événements Statistics
        $evenementsActifs = Evenement::where('est_actif', true)->count();
        
        // Restaurant Statistics
        $menuCount = RestaurantMenu::count();

        return [
            Stat::make('Chambres Disponibles', $chambresDisponibles)
                ->color('success'),
            
            Stat::make('Chambres Indisponibles', $chambresIndisponibles)
                ->color('danger'),
            
            Stat::make('Demandes En Attente', $demandesEnAttente)
                ->color('warning'),
            
            Stat::make('Demandes Confirmées', $demandesConfirmees)
                ->color('info'),
            
            Stat::make('Événements Actifs', $evenementsActifs)
                ->color('primary'),
            
            Stat::make('Menus Restaurant', $menuCount)
                ->color('secondary'),
            
            
        ];
    }
}
