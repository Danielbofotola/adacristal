<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalleConferenceResource\Pages;
use App\Models\SalleConference;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalleConferenceResource extends Resource
{
    protected static ?string $model = SalleConference::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_salle')->required(),
                Forms\Components\TextInput::make('capacite')->numeric()->required(),
                Forms\Components\Textarea::make('equipements')->rows(3),
                Forms\Components\TextInput::make('prix_location')->numeric()->required(),
                Forms\Components\Toggle::make('disponibilite')->default(true),
                Forms\Components\FileUpload::make('photo_salle')->image()->directory('salles_conference')->nullable(),
                Forms\Components\Textarea::make('description')->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_salle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('capacite')
                    ->label('Capacité')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prix_location')
                    ->label('Prix Location')
                    ->money('eur')
                    ->sortable(),
                Tables\Columns\IconColumn::make('disponibilite')
                    ->label('Disponible')
                    ->boolean(),
                Tables\Columns\ImageColumn::make('photo_salle')
                    ->label('Photo')
                    ->size(100)
                    ->visibility('private'),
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
        return [
            \App\Filament\Resources\SalleConferenceResource\RelationManagers\PhotosRelationManager::class,
            \App\Filament\Resources\SalleConferenceResource\RelationManagers\ReservationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSallesConferences::route('/'),
            'create' => Pages\CreateSalleConference::route('/create'),
            'edit' => Pages\EditSalleConference::route('/{record}/edit'),
        ];
    }
}
