<?php

namespace App\Filament\Widgets;

use App\Models\DemandeReservation;
use Filament\Widgets\ChartWidget;

class ReservationStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Distribution des Statuts';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = DemandeReservation::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->pluck('count', 'statut')
            ->toArray();

        $labels = [];
        $values = [];
        $colors = [];
        $statusColors = [
            'en_attente' => '#fbbf24',
            'confirme' => '#34d399',
            'rejetee' => '#f87171',
            'completee' => '#60a5fa',
        ];

        foreach ($data as $status => $count) {
            $labels[] = ucfirst(str_replace('_', ' ', $status));
            $values[] = $count;
            $colors[] = $statusColors[$status] ?? '#9ca3af';
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $values,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
