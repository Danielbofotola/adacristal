<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Statistiques extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Statistiques';

    protected static string $view = 'filament.pages.statistiques';

    protected static ?int $navigationSort = 11;
}
