<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Factures';

    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Facture')
                    ->schema([
                        Forms\Components\BelongsToSelect::make('demande_reservation_id')
                            ->relationship('demandeReservation', 'nom_client')
                            ->label('Réservation Client')
                            ->required()
                            ->searchable()
                            ->live(onBlur: false)
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $reservation = \App\Models\DemandeReservation::find($state);
                                    if ($reservation && $reservation->chambre) {
                                        $nuits = $reservation->date_debut->diffInDays($reservation->date_fin);
                                        $montant = $nuits * $reservation->chambre->prix_nuit;
                                        $set('montant_total', $montant);
                                    }
                                }
                            })
                            ->afterStateHydrated(function ($state, $set, $get) {
                                if ($state && !$get('montant_total')) {
                                    $reservation = \App\Models\DemandeReservation::find($state);
                                    if ($reservation && $reservation->chambre) {
                                        $nuits = $reservation->date_debut->diffInDays($reservation->date_fin);
                                        $montant = $nuits * $reservation->chambre->prix_nuit;
                                        $set('montant_total', $montant);
                                    }
                                }
                            }),

                        Forms\Components\TextInput::make('numero_facture')
                            ->label('Numéro Facture')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\DatePicker::make('date_emission')
                            ->label('Date Émission')
                            ->required()
                            ->default(now()),

                        Forms\Components\DatePicker::make('date_echeance')
                            ->label('Date Échéance'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Montants')
                    ->schema([
                        Forms\Components\TextInput::make('montant_total')
                            ->label('Montant Total')
                            ->numeric()
                            ->required()
                            ->step(0.01)
                            ->readOnly()
                            ->prefix('€')
                            ->placeholder('Sélectionnez un client...')
                            ->hint(function ($get) {
                                $reservationId = $get('demande_reservation_id');
                                if ($reservationId) {
                                    $reservation = \App\Models\DemandeReservation::find($reservationId);
                                    if ($reservation && $reservation->chambre) {
                                        $nuits = $reservation->date_debut->diffInDays($reservation->date_fin);
                                        $prixNuit = $reservation->chambre->prix_nuit ?? 0;
                                        $montant = $nuits * $prixNuit;
                                        return "✓ {$nuits} nuit(s) × €{$prixNuit}/nuit = €" . number_format($montant, 2);
                                    }
                                }
                                return "Sélectionnez un client pour calculer";
                            }),

                        Forms\Components\TextInput::make('montant_paye')
                            ->label('Montant Payé')
                            ->numeric()
                            ->default(0)
                            ->step(0.01)
                            ->prefix('€'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Paiement')
                    ->schema([
                        Forms\Components\Select::make('statut')
                            ->label('Statut')
                            ->options([
                                'brouillon' => 'Brouillon',
                                'emise' => 'Émise',
                                'payee' => 'Payée',
                                'partiellement_payee' => 'Partiellement Payée',
                                'annulee' => 'Annulée',
                            ])
                            ->default('brouillon')
                            ->required(),

                        Forms\Components\DatePicker::make('date_paiement')
                            ->label('Date Paiement'),

                        Forms\Components\TextInput::make('methode_paiement')
                            ->label('Méthode Paiement')
                            ->placeholder('Ex: Carte bancaire, Chèque, Virement...'),
                    ])
                    ->columns(2),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(3),

                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_facture')
                    ->label('Facture')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('demandeReservation.nom_client')
                    ->label('Client')
                    ->searchable(),

                Tables\Columns\TextColumn::make('montant_total')
                    ->label('Montant Total')
                    ->money('eur')
                    ->sortable(),

                Tables\Columns\TextColumn::make('montant_paye')
                    ->label('Montant Payé')
                    ->money('eur'),

                Tables\Columns\BadgeColumn::make('statut')
                    ->label('Statut')
                    ->colors([
                        'secondary' => 'brouillon',
                        'info' => 'emise',
                        'success' => 'payee',
                        'warning' => 'partiellement_payee',
                        'danger' => 'annulee',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'brouillon' => 'Brouillon',
                        'emise' => 'Émise',
                        'payee' => 'Payée',
                        'partiellement_payee' => 'Partiellement Payée',
                        'annulee' => 'Annulée',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('date_emission')
                    ->label('Émise le')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_paiement')
                    ->label('Payée le')
                    ->date('d/m/Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'brouillon' => 'Brouillon',
                        'emise' => 'Émise',
                        'payee' => 'Payée',
                        'partiellement_payee' => 'Partiellement Payée',
                        'annulee' => 'Annulée',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('date_emission', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getWidgets(): array
    {
        return [
            \App\Filament\Resources\InvoiceResource\Widgets\InvoiceStatsWidget::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'view' => Pages\ViewInvoice::route('/{record}'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
