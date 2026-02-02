<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ConsommationReservations extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';

    protected static ?string $navigationLabel = 'Consommation';

    protected static string $view = 'filament.pages.consommation-reservations';

    protected static ?int $navigationSort = 12;
}
