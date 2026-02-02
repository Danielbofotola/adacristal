<?php

namespace App\Filament\Resources\PiscineResource\Pages;

use App\Filament\Resources\PiscineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPiscines extends ListRecords
{
    protected static string $resource = PiscineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
