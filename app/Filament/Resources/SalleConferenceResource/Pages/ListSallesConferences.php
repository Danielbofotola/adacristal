<?php

namespace App\Filament\Resources\SalleConferenceResource\Pages;

use App\Filament\Resources\SalleConferenceResource;
use App\Filament\Resources\SalleConferenceResource\Widgets\SalleConferenceStatsWidget;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSallesConferences extends ListRecords
{
    protected static string $resource = SalleConferenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            SalleConferenceStatsWidget::class,
        ];
    }
}
