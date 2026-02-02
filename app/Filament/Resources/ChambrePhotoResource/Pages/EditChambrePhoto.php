<?php

namespace App\Filament\Resources\ChambrePhotoResource\Pages;

use App\Filament\Resources\ChambrePhotoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChambrePhoto extends EditRecord
{
    protected static string $resource = ChambrePhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
