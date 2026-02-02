<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class DashboardReservations extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.dashboard-reservations';

    protected static ?string $navigationLabel = 'Réservations';

    protected static ?string $title = 'Tableau de bord - Réservations';

    protected static ?int $navigationSort = 1;
}
