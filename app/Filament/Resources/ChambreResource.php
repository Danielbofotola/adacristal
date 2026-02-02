<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChambreResource\Pages;
use App\Filament\Resources\ChambreResource\RelationManagers;
use App\Models\Chambre;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChambreResource extends Resource
{
    protected static ?string $model = Chambre::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de base')
                    ->schema([
                        Forms\Components\TextInput::make('numero_chambre')
                            ->label('Numéro de chambre')
                            ->required(),
                        Forms\Components\TextInput::make('type_chambre')
                            ->label('Type de chambre')
                            ->required(),
                        Forms\Components\TextInput::make('capacite')
                            ->label('Capacité')
                            ->required()
                            ->numeric(),
                        Forms\Components\TextInput::make('prix_nuit')
                            ->label('Prix par nuit (FCFA)')
                            ->required()
                            ->numeric(),
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('disponibilite')
                            ->label('Disponible')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Équipements & Services')
                    ->schema([
                        Forms\Components\Repeater::make('equipements')
                            ->label('Équipements')
                            ->schema([
                                Forms\Components\TextInput::make('titre')
                                    ->label('Titre')
                                    ->required()
                                    ->placeholder('Ex: Wi-Fi Gratuit'),
                                Forms\Components\TextInput::make('description')
                                    ->label('Description')
                                    ->placeholder('Ex: Internet haut débit'),
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icône FontAwesome')
                                    ->placeholder('Ex: fa-wifi')
                                    ->helperText('Voir https://fontawesome.com/icons'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['titre'] ?? null),
                    ]),

                Forms\Components\Section::make('Politiques & Informations')
                    ->schema([
                        Forms\Components\Repeater::make('politiques')
                            ->label('Bon à savoir')
                            ->schema([
                                Forms\Components\TextInput::make('titre')
                                    ->label('Titre')
                                    ->required()
                                    ->placeholder('Ex: Arrivée'),
                                Forms\Components\TextInput::make('description')
                                    ->label('Description')
                                    ->required()
                                    ->placeholder('Ex: à partir de 15h'),
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icône FontAwesome')
                                    ->placeholder('Ex: fa-clock')
                                    ->helperText('Voir https://fontawesome.com/icons'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['titre'] ?? null),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_chambre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type_chambre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('capacite')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prix_nuit')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('disponibilite')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            'index' => Pages\ListChambres::route('/'),
            'create' => Pages\CreateChambre::route('/create'),
            'edit' => Pages\EditChambre::route('/{record}/edit'),
        ];
    }
}
