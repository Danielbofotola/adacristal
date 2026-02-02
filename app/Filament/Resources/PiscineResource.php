<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PiscineResource\Pages;
use App\Filament\Resources\PiscineResource\RelationManagers\PhotosRelationManager;
use App\Models\Piscine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PiscineResource extends Resource
{
    protected static ?string $model = Piscine::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationLabel = 'Piscines';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Piscine')
                    ->schema([
                        Forms\Components\TextInput::make('nom_piscine')
                            ->label('Nom Piscine')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('type_piscine')
                            ->label('Type Piscine')
                            ->placeholder('Ex: Olympique, Relaxation, Enfants'),

                        Forms\Components\TextInput::make('capacite')
                            ->label('Capacité (personnes)')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('prix_heure')
                            ->label('Prix par Heure')
                            ->numeric()
                            ->step(0.01)
                            ->required()
                            ->prefix('€'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Détails')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(4),

                        Forms\Components\Select::make('disponibilite')
                            ->label('Disponibilité')
                            ->options([
                                'actif' => 'Actif',
                                'inactif' => 'Inactif',
                            ])
                            ->default('actif')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_piscine')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type_piscine')
                    ->label('Type')
                    ->searchable(),

                Tables\Columns\TextColumn::make('capacite')
                    ->label('Capacité')
                    ->sortable(),

                Tables\Columns\TextColumn::make('prix_heure')
                    ->label('Prix/h')
                    ->money('eur')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('disponibilite')
                    ->label('Statut')
                    ->colors([
                        'success' => 'actif',
                        'danger' => 'inactif',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('photos_count')
                    ->label('Photos')
                    ->counts('photos'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('disponibilite')
                    ->options([
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPiscines::route('/'),
            'create' => Pages\CreatePiscine::route('/create'),
            'view' => Pages\ViewPiscine::route('/{record}'),
            'edit' => Pages\EditPiscine::route('/{record}/edit'),
        ];
    }
}
