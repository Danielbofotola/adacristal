<?php

namespace App\Filament\Resources\SalleConferenceResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationsRelationManager extends RelationManager
{
    protected static string $relationship = 'reservations';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_client')
                    ->label('Nom Client')
                    ->required(),

                Forms\Components\TextInput::make('email_client')
                    ->label('Email')
                    ->email(),

                Forms\Components\TextInput::make('telephone_client')
                    ->label('Téléphone'),

                Forms\Components\DatePicker::make('date_debut')
                    ->label('Date Début')
                    ->required(),

                Forms\Components\DatePicker::make('date_fin')
                    ->label('Date Fin')
                    ->required(),

                Forms\Components\TimePicker::make('heure_debut')
                    ->label('Heure Début'),

                Forms\Components\TimePicker::make('heure_fin')
                    ->label('Heure Fin'),

                Forms\Components\Select::make('statut')
                    ->label('Statut')
                    ->options([
                        'en attente' => 'En Attente',
                        'confirme' => 'Confirmé',
                        'annule' => 'Annulé',
                        'termine' => 'Terminé',
                    ]),

                Forms\Components\Textarea::make('message_client')
                    ->label('Message'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nom_client')
            ->columns([
                Tables\Columns\TextColumn::make('nom_client')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email_client')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('telephone_client')
                    ->label('Téléphone'),

                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('statut')
                    ->label('Statut')
                    ->colors([
                        'warning' => 'en attente',
                        'success' => 'confirme',
                        'danger' => 'annule',
                        'info' => 'termine',
                    ])
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en attente' => 'En Attente',
                        'confirme' => 'Confirmé',
                        'annule' => 'Annulé',
                        'termine' => 'Terminé',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
            ->defaultSort('date_debut', 'desc');
    }
}
