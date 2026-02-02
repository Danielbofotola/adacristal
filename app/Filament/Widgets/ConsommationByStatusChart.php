<?php

namespace App\Filament\Widgets;

use App\Models\DemandeReservation;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ConsommationByStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Consommation par Statut';

    protected static ?int $sort = 7;

    protected function getData(): array
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $data = DemandeReservation::selectRaw("DATE(date_debut) as date, statut, COUNT(*) as count")
            ->whereBetween('date_debut', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw("DATE(date_debut)"), 'statut')
            ->orderBy(DB::raw("DATE(date_debut)"))
            ->get()
            ->groupBy('date');

        $dates = [];
        $confirme = [];
        $en_attente = [];
        $rejetee = [];
        $completee = [];

        for ($i = $startOfMonth->copy(); $i <= $endOfMonth; $i->addDay()) {
            $dateStr = $i->format('Y-m-d');
            $dates[] = $i->format('d/m');

            $dayData = $data->get($dateStr, collect());
            $confirme[] = $dayData->where('statut', 'confirme')->sum('count');
            $en_attente[] = $dayData->where('statut', 'en_attente')->sum('count');
            $rejetee[] = $dayData->where('statut', 'rejetee')->sum('count');
            $completee[] = $dayData->where('statut', 'completee')->sum('count');
        }

        return [
            'labels' => $dates,
            'datasets' => [
                [
                    'label' => 'Confirmées',
                    'data' => $confirme,
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'En attente',
                    'data' => $en_attente,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Rejetées',
                    'data' => $rejetee,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Complétées',
                    'data' => $completee,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'tension' => 0.4,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
