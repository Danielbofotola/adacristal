<?php

namespace App\Filament\Resources\SalleConferenceResource\Pages;

use App\Filament\Resources\SalleConferenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSalleConference extends EditRecord
{
    protected static string $resource = SalleConferenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
