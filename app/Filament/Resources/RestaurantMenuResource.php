<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RestaurantMenuResource\Pages;
use App\Models\RestaurantMenu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantMenuResource extends Resource
{
    protected static ?string $model = RestaurantMenu::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_article')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->rows(3),

                Forms\Components\TextInput::make('prix')
                    ->required()
                    ->numeric(),

                Forms\Components\Select::make('type')
                    ->options([
                        'entree' => 'Entrée',
                        'plat' => 'Plat',
                        'dessert' => 'Dessert',
                        'boisson' => 'Boisson',
                        'cocktail' => 'Cocktail',
                    ])
                    ->required(),

                Forms\Components\FileUpload::make('photo_article')
                    ->image()
                    ->directory('restaurant_menu')
                    ->nullable(),

                Forms\Components\Toggle::make('est_disponible')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_article')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->sortable(),
                Tables\Columns\TextColumn::make('prix')
                    ->money('eur'),
                Tables\Columns\ImageColumn::make('photo_article'),
                Tables\Columns\IconColumn::make('est_disponible')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\RestaurantMenuResource\RelationManagers\PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRestaurantMenus::route('/'),
            'create' => Pages\CreateRestaurantMenu::route('/create'),
            'edit' => Pages\EditRestaurantMenu::route('/{record}/edit'),
        ];
    }
}
