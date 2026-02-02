<?php

namespace App\Filament\Widgets;

use App\Models\DemandeReservation;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ReservationsByMonthChart extends ChartWidget
{
    protected static ?string $heading = 'Évolution des Réservations (Mois)';

    protected static ?int $sort = 5;

    protected function getData(): array
    {
        $data = DemandeReservation::selectRaw("strftime('%m', date_debut) as month, COUNT(*) as count")
            ->whereRaw("strftime('%Y', date_debut) = ?", [now()->year])
            ->groupBy(DB::raw("strftime('%m', date_debut)"))
            ->orderBy(DB::raw("strftime('%m', date_debut)"))
            ->pluck('count', 'month')
            ->toArray();

        $months = [];
        $values = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::createFromDate(now()->year, $i, 1)->format('M');
            $values[] = $data[$i] ?? 0;
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Réservations',
                    'data' => $values,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'tension' => 0.4,
                    'fill' => true,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
