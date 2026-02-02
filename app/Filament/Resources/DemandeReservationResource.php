<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DemandeReservationResource\Pages;
use App\Models\DemandeReservation;
use App\Rules\ChambreDisponible;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DemandeReservationResource extends Resource
{
    protected static ?string $model = DemandeReservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_client')->required(),
                Forms\Components\TextInput::make('email_client')->email()->required(),
                Forms\Components\TextInput::make('telephone_client')->required(),

                Forms\Components\Select::make('type_service')
                    ->options([
                        'hotel' => 'Hôtel',
                        'conference' => 'Salle de conférence',
                        'restaurant' => 'Restaurant',
                        'club' => 'Club',
                    ])
                    ->required(),

                Forms\Components\BelongsToSelect::make('chambre_id')
                    ->relationship('chambre', 'numero_chambre')
                    ->nullable()
                    ->reactive(),

                Forms\Components\BelongsToSelect::make('salle_id')
                    ->relationship('salle', 'nom_salle')
                    ->nullable(),

                Forms\Components\DatePicker::make('date_debut')
                    ->required()
                    ->reactive(),
                
                Forms\Components\DatePicker::make('date_fin')
                    ->nullable()
                    ->reactive(),
                
                Forms\Components\TimePicker::make('heure_debut')
                    ->nullable()
                    ->reactive(),
                
                Forms\Components\TimePicker::make('heure_fin')
                    ->nullable()
                    ->reactive(),

                Forms\Components\Textarea::make('message_client')->rows(3),

                Forms\Components\Select::make('statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'confirme' => 'Confirmé',
                        'annule' => 'Annulé',
                    ])
                    ->default('en_attente'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_client')->searchable(),
                Tables\Columns\TextColumn::make('type_service')->label('Service')->sortable(),
                Tables\Columns\TextColumn::make('date_debut')->date()->sortable(),
                Tables\Columns\TextColumn::make('heure_debut')->label('Heure Début')->sortable(),
                Tables\Columns\TextColumn::make('date_fin')->date()->sortable(),
                Tables\Columns\TextColumn::make('heure_fin')->label('Heure Fin')->sortable(),
                Tables\Columns\TextColumn::make('statut')->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDemandeReservations::route('/'),
            'create' => Pages\CreateDemandeReservation::route('/create'),
            'view' => Pages\ViewDemandeReservation::route('/{record}'),
            'edit' => Pages\EditDemandeReservation::route('/{record}/edit'),
        ];
    }
}
