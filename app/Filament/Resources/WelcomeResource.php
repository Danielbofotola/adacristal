<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WelcomeResource\Pages;
use App\Filament\Resources\WelcomeResource\RelationManagers;
use App\Models\Welcome;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WelcomeResource extends Resource
{
    protected static ?string $model = Welcome::class;

    protected static ?string $navigationIcon = 'heroicon-o-hand-thumb-up';

    protected static ?string $navigationLabel = 'Bienvenue';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('titre')
                    ->label('Titre')
                    ->maxLength(255),
                Forms\Components\Textarea::make('paragraphe1')
                    ->label('Premier paragraphe')
                    ->rows(4),
                Forms\Components\Textarea::make('paragraphe2')
                    ->label('Deuxième paragraphe')
                    ->rows(4),
                Forms\Components\FileUpload::make('image1')
                    ->label('Image 1 (gauche - grande)')
                    ->image()
                    ->directory('welcome'),
                Forms\Components\FileUpload::make('image2')
                    ->label('Image 2 (droite - haut)')
                    ->image()
                    ->directory('welcome'),
                Forms\Components\FileUpload::make('image3')
                    ->label('Image 3 (droite - bas)')
                    ->image()
                    ->directory('welcome'),
                Forms\Components\TextInput::make('bouton_texte')
                    ->label('Texte du bouton')
                    ->default('Connaitre plus !')
                    ->maxLength(255),
                Forms\Components\TextInput::make('bouton_lien')
                    ->label('Lien du bouton')
                    ->url()
                    ->maxLength(255),
                Forms\Components\Toggle::make('actif')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\IconColumn::make('actif')
                    ->label('Actif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListWelcomes::route('/'),
            'create' => Pages\CreateWelcome::route('/create'),
            'edit' => Pages\EditWelcome::route('/{record}/edit'),
        ];
    }
}
