<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservationHistoriqueResource\Pages;
use App\Models\ReservationHistorique;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationHistoriqueResource extends Resource
{
    protected static ?string $model = ReservationHistorique::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Historique';

    protected static ?string $modelLabel = 'Historique';

    protected static ?string $pluralModelLabel = 'Historiques';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails')
                    ->schema([
                        Forms\Components\TextInput::make('demande_reservation_id')
                            ->label('ID Réservation')
                            ->disabled(),
                        Forms\Components\TextInput::make('action')
                            ->disabled(),
                        Forms\Components\TextInput::make('ancien_statut')
                            ->label('Ancien Statut')
                            ->disabled(),
                        Forms\Components\TextInput::make('nouveau_statut')
                            ->label('Nouveau Statut')
                            ->disabled(),
                        Forms\Components\Textarea::make('description')
                            ->disabled(),
                        Forms\Components\TextInput::make('utilisateur')
                            ->disabled(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date/Heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('demande_reservation_id')
                    ->label('Réservation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('demande.nom_client')
                    ->label('Client')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('action')
                    ->colors([
                        'success' => 'created',
                        'info' => 'updated',
                        'warning' => 'status_changed',
                        'danger' => 'deleted',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'created' => 'Création',
                        'updated' => 'Modification',
                        'status_changed' => 'Changement',
                        'deleted' => 'Suppression',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('ancien_statut')
                    ->label('Ancien Statut')
                    ->badge(),
                Tables\Columns\TextColumn::make('nouveau_statut')
                    ->label('Nouveau Statut')
                    ->badge(),
                Tables\Columns\TextColumn::make('utilisateur')
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('action')
                    ->options([
                        'created' => 'Création',
                        'updated' => 'Modification',
                        'status_changed' => 'Changement de statut',
                        'deleted' => 'Suppression',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservationHistoriques::route('/'),
            'view' => Pages\ViewReservationHistorique::route('/{record}'),
        ];
    }
}
