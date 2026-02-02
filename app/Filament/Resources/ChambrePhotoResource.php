<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChambrePhotoResource\Pages;
use App\Filament\Resources\ChambrePhotoResource\RelationManagers;
use App\Models\ChambrePhoto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChambrePhotoResource extends Resource
{
    protected static ?string $model = ChambrePhoto::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Photos Chambres';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('chambre_id')
                    ->relationship('chambre', 'type_chambre')
                    ->required()
                    ->label('Chambre'),
                Forms\Components\FileUpload::make('chemin_fichier')
                    ->label('Photo')
                    ->image()
                    ->required()
                    ->directory('chambre-photos'),
                Forms\Components\Toggle::make('est_principale')
                    ->label('Photo principale')
                    ->default(false),
                Forms\Components\TextInput::make('ordre_affichage')
                    ->label('Ordre d\'affichage')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('chambre.type_chambre')
                    ->label('Chambre')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('chemin_fichier')
                    ->label('Photo'),
                Tables\Columns\IconColumn::make('est_principale')
                    ->label('Principale')
                    ->boolean(),
                Tables\Columns\TextColumn::make('ordre_affichage')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChambrePhotos::route('/'),
            'create' => Pages\CreateChambrePhoto::route('/create'),
            'edit' => Pages\EditChambrePhoto::route('/{record}/edit'),
        ];
    }
}
