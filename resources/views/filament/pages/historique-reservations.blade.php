<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Date/Heure</th>
                            <th class="px-4 py-3 text-left font-semibold">N° Réservation</th>
                            <th class="px-4 py-3 text-left font-semibold">Client</th>
                            <th class="px-4 py-3 text-left font-semibold">Action</th>
                            <th class="px-4 py-3 text-left font-semibold">Ancien Statut</th>
                            <th class="px-4 py-3 text-left font-semibold">Nouveau Statut</th>
                            <th class="px-4 py-3 text-left font-semibold">Utilisateur</th>
                            <th class="px-4 py-3 text-left font-semibold">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->getAllHistoriques() as $historique)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $historique->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <a href="/admin/demande-reservations/{{ $historique->demande_reservation_id }}" class="text-blue-600 hover:underline">
                                        #{{ $historique->demande_reservation_id }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">{{ $historique->demande->nom_client ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-semibold 
                                        @if($historique->action === 'created')
                                            bg-green-100 text-green-800
                                        @elseif($historique->action === 'updated')
                                            bg-blue-100 text-blue-800
                                        @elseif($historique->action === 'status_changed')
                                            bg-yellow-100 text-yellow-800
                                        @elseif($historique->action === 'deleted')
                                            bg-red-100 text-red-800
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif
                                    ">
                                        {{ $this->getActionLabel($historique->action) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($historique->ancien_statut)
                                        <span class="px-2 py-1 rounded text-xs font-semibold 
                                            @if($historique->ancien_statut === 'en_attente')
                                                bg-yellow-100 text-yellow-800
                                            @elseif($historique->ancien_statut === 'confirme')
                                                bg-green-100 text-green-800
                                            @else
                                                bg-red-100 text-red-800
                                            @endif
                                        ">
                                            {{ ucfirst($historique->ancien_statut) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($historique->nouveau_statut)
                                        <span class="px-2 py-1 rounded text-xs font-semibold 
                                            @if($historique->nouveau_statut === 'en_attente')
                                                bg-yellow-100 text-yellow-800
                                            @elseif($historique->nouveau_statut === 'confirme')
                                                bg-green-100 text-green-800
                                            @else
                                                bg-red-100 text-red-800
                                            @endif
                                        ">
                                            {{ ucfirst($historique->nouveau_statut) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $historique->utilisateur ?? 'Système' }}</td>
                                <td class="px-4 py-3 text-xs">{{ $historique->description ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                                    Aucun historique
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
