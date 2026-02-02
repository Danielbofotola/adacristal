<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RestaurantTableResource\Pages;
use App\Models\RestaurantTable;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantTableResource extends Resource
{
    protected static ?string $model = RestaurantTable::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationLabel = 'Tables Restaurant';

    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('numero_table')
                    ->label('Numéro Table')
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('intitule')
                    ->label('Intitulé')
                    ->placeholder('Ex: Table VIP, Table terrasse...')
                    ->nullable(),

                Forms\Components\TextInput::make('capacite')
                    ->label('Capacité')
                    ->numeric()
                    ->required()
                    ->minValue(1),

                Forms\Components\Select::make('localisation')
                    ->label('Localisation')
                    ->options([
                        'interieur' => 'Intérieur',
                        'exterieur' => 'Extérieur',
                        'terrasse' => 'Terrasse',
                    ])
                    ->default('interieur')
                    ->required(),

                Forms\Components\Toggle::make('disponibilite')
                    ->label('Disponible')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_table')
                    ->label('Numéro')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('intitule')
                    ->label('Intitulé')
                    ->searchable(),

                Tables\Columns\TextColumn::make('capacite')
                    ->label('Capacité')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('localisation')
                    ->label('Localisation')
                    ->colors([
                        'info' => 'interieur',
                        'warning' => 'exterieur',
                        'success' => 'terrasse',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'interieur' => 'Intérieur',
                        'exterieur' => 'Extérieur',
                        'terrasse' => 'Terrasse',
                        default => $state,
                    }),

                Tables\Columns\IconColumn::make('disponibilite')
                    ->label('Disponible')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('localisation')
                    ->options([
                        'interieur' => 'Intérieur',
                        'exterieur' => 'Extérieur',
                        'terrasse' => 'Terrasse',
                    ]),

                Tables\Filters\TernaryFilter::make('disponibilite')
                    ->label('Disponibilité'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('numero_table', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRestaurantTables::route('/'),
            'create' => Pages\CreateRestaurantTable::route('/create'),
            'view' => Pages\ViewRestaurantTable::route('/{record}'),
            'edit' => Pages\EditRestaurantTable::route('/{record}/edit'),
        ];
    }
}
