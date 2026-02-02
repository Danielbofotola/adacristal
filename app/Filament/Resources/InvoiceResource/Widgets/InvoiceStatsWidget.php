<?php

namespace App\Filament\Resources\InvoiceResource\Widgets;

use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InvoiceStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalInvoices = Invoice::count();
        
        $montantTotal = Invoice::sum('montant_total') ?? 0;
        
        $montantPaye = Invoice::sum('montant_paye') ?? 0;
        
        $montantRestant = $montantTotal - $montantPaye;
        
        $tauxPaiement = $montantTotal > 0 ? round(($montantPaye / $montantTotal) * 100, 1) : 0;

        return [
            Stat::make('Total Factures', $totalInvoices)
                ->description('Factures émises')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
            
            Stat::make('Total Facturé', number_format($montantTotal, 2) . ' €')
                ->description('Montant total')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
            
            Stat::make('Total Payé', number_format($montantPaye, 2) . ' €')
                ->description('Montant reçu')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('En Attente', number_format($montantRestant, 2) . ' €')
                ->description('À recevoir')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Taux de Paiement', $tauxPaiement . '%')
                ->description('Paiements reçus')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('danger'),
        ];
    }
}
