<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Aperçu du logo actuel -->
        @php
            $logo = \App\Models\SiteSetting::where('cle', 'logo')->first();
            $favicon = \App\Models\SiteSetting::where('cle', 'favicon')->first();
        @endphp

        @if($logo && $logo->logo_path)
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Logo actuel</h3>
                <img src="{{ url('storage/' . $logo->logo_path) }}" alt="Logo actuel" class="max-w-xs h-auto">
            </div>
        @endif

        @if($favicon && $favicon->favicon_path)
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Favicon actuel</h3>
                <img src="{{ url('storage/' . $favicon->favicon_path) }}" alt="Favicon actuel" class="w-12 h-12 border rounded">
            </div>
        @endif
    </div>

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end gap-2">
            <x-filament::button type="submit" size="lg">
                Enregistrer
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
