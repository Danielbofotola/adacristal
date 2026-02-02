<x-filament-panels::page>
    <div class="space-y-6">
        @livewire(\App\Filament\Widgets\ConsommationDetailWidget::class)
        
        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            @livewire(\App\Filament\Widgets\ConsommationByStatusChart::class)
        </div>
    </div>
</x-filament-panels::page>
