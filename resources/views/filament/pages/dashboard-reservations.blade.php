<x-filament-panels::page>
    <div class="space-y-6">
       

        <!-- Tableau des Réservations -->
        <div class="mt-8">
            @livewire(\App\Filament\Widgets\DemandeReservationTableWidget::class)
        </div>

        <!-- Dernières Réservations -->
        <div class="mt-8">
            @livewire(\App\Filament\Widgets\ReservationsTableWidget::class)
        </div>
    </div>
</x-filament-panels::page>
