<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SallePhotoResource\Pages;
use App\Models\SallePhoto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SallePhotoResource extends Resource
{
    protected static ?string $model = SallePhoto::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Photos Salles';

    protected static ?int $navigationSort = 8;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\BelongsToSelect::make('salle_id')
                    ->relationship('salle', 'nom_salle')
                    ->required(),
                
                Forms\Components\FileUpload::make('photo_path')
                    ->label('Photo')
                    ->image()
                    ->directory('salles_photos')
                    ->required(),
                
                Forms\Components\TextInput::make('description')
                    ->label('Description')
                    ->placeholder('Ex: Vue avant, Vue arrière, Équipements...'),
                
                Forms\Components\TextInput::make('order')
                    ->label('Ordre')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('salle.nom_salle')
                    ->label('Salle')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\ImageColumn::make('photo_path')
                    ->label('Photo')
                    ->size(100),
                
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50),
                
                Tables\Columns\TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSallePhotos::route('/'),
            'create' => Pages\CreateSallePhoto::route('/create'),
            'view' => Pages\ViewSallePhoto::route('/{record}'),
            'edit' => Pages\EditSallePhoto::route('/{record}/edit'),
        ];
    }
}
