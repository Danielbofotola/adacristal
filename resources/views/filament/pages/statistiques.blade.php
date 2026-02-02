<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            @livewire(\App\Filament\Widgets\ReservationsByMonthChart::class)
        </div>
        
        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            @livewire(\App\Filament\Widgets\ReservationStatusChart::class)
        </div>
        
        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 md:col-span-2 lg:col-span-1">
            @livewire(\App\Filament\Widgets\ChambreOccupancyChart::class)
        </div>
    </div>
</x-filament-panels::page>
