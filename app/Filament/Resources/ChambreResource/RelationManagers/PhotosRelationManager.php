<?php

namespace App\Filament\Resources\ChambreResource\RelationManagers;

use App\Filament\Resources\ChambreResource;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    protected static ?string $recordTitleAttribute = 'chemin_fichier';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('chemin_fichier')
                    ->image()
                    ->directory('chambre_photos')
                    ->required(),

                Forms\Components\Toggle::make('est_principale')
                    ->label('Principale')
                    ->default(false),

                Forms\Components\TextInput::make('ordre_affichage')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                ImageColumn::make('chemin_fichier')
                    ->label('Photo'),
                Tables\Columns\IconColumn::make('est_principale')
                    ->boolean()
                    ->label('Principale'),
                TextColumn::make('ordre_affichage')
                    ->numeric(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
