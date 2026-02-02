<?php

namespace App\Filament\Widgets;

use App\Models\Chambre;
use App\Models\DemandeReservation;
use Filament\Widgets\ChartWidget;

class ChambreOccupancyChart extends ChartWidget
{
    protected static ?string $heading = 'Taux d\'Occupation par Chambre';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $chambres = Chambre::all();
        
        $labels = [];
        $data = [];
        $colors = ['#ef4444', '#f97316', '#eab308', '#84cc16', '#22c55e'];

        foreach ($chambres as $index => $chambre) {
            $reservations = DemandeReservation::where('chambre_id', $chambre->id)
                ->where('statut', 'confirme')
                ->count();
            
            $labels[] = 'Chambre ' . $chambre->numero_chambre;
            $data[] = $reservations;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Réservations',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($labels)),
                    'borderRadius' => 5,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
