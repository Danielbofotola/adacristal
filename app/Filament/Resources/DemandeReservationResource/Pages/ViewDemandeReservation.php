<?php

namespace App\Filament\Resources\DemandeReservationResource\Pages;

use App\Filament\Resources\DemandeReservationResource;
use Filament\Resources\Pages\ViewRecord;

class ViewDemandeReservation extends ViewRecord
{
    protected static string $resource = DemandeReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make(),
        ];
    }
}
