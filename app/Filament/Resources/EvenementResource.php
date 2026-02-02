<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EvenementResource\Pages;
use App\Models\Evenement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EvenementResource extends Resource
{
    protected static ?string $model = Evenement::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';

    protected static ?string $navigationLabel = 'Vidéos & Événements';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_evenement')->required(),
                Forms\Components\Textarea::make('description')->rows(3),
                Forms\Components\TextInput::make('titre_video')
                    ->label('Titre vidéo')
                    ->nullable(),
                Forms\Components\TextInput::make('url_video')
                    ->label('URL vidéo (YouTube)')
                    ->url()
                    ->nullable(),
                Forms\Components\FileUpload::make('background_image')
                    ->label('Image de fond')
                    ->image()
                    ->directory('video-backgrounds')
                    ->nullable(),
                Forms\Components\DateTimePicker::make('date_debut')->required(),
                Forms\Components\DateTimePicker::make('date_fin')->required(),
                Forms\Components\TextInput::make('capacite_maximum')->numeric()->required(),
                Forms\Components\TextInput::make('prix_participation')->numeric()->required(),
                Forms\Components\FileUpload::make('photo_evenement')
                    ->label('Photo événement')
                    ->image()->directory('evenements')->nullable(),
                Forms\Components\Toggle::make('est_actif')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_evenement')->searchable(),
                Tables\Columns\TextColumn::make('titre_video')->label('Titre vidéo')->searchable(),
                Tables\Columns\TextColumn::make('date_debut')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('date_fin')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('capacite_maximum')->numeric(),
                Tables\Columns\TextColumn::make('prix_participation')->money('eur'),
                Tables\Columns\ImageColumn::make('photo_evenement'),
                Tables\Columns\ImageColumn::make('background_image')->label('Fond vidéo'),
                Tables\Columns\IconColumn::make('est_actif')->boolean(),
            ])
            ->actions([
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
            'index' => Pages\ListEvenements::route('/'),
            'create' => Pages\CreateEvenement::route('/create'),
            'edit' => Pages\EditEvenement::route('/{record}/edit'),
        ];
    }
}
