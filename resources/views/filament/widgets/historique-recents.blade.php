<div>
    <div class="p-6 bg-white shadow rounded-lg">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-2">
                <h3 class="text-lg font-semibold">Derniers Changements</h3>
                <span class="text-xs text-gray-500 px-2 py-1 bg-blue-100 text-blue-800 rounded-full animate-pulse">
                    Auto-refresh 10s
                </span>
            </div>
            <div class="flex gap-2">
                <button wire:click="loadHistoriques" class="px-3 py-2 bg-gray-300 text-gray-700 rounded text-sm font-semibold hover:bg-gray-400">
                    🔄 Rafraîchir
                </button>
                <a href="/admin/historique-reservations" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">
                    Voir tout →
                </a>
            </div>
        </div>
        
        <div class="space-y-3">
            @forelse($historiques as $historique)
                <div class="flex items-start gap-4 p-3 border-l-4 rounded-r
                    @if($historique->action === 'created')
                        border-green-500 bg-green-50
                    @elseif($historique->action === 'updated')
                        border-blue-500 bg-blue-50
                    @elseif($historique->action === 'status_changed')
                        border-yellow-500 bg-yellow-50
                    @elseif($historique->action === 'deleted')
                        border-red-500 bg-red-50
                    @else
                        border-gray-500 bg-gray-50
                    @endif
                ">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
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
                            <span class="text-xs text-gray-500">
                                Réservation #{{ $historique->demande_reservation_id }}
                            </span>
                        </div>
                        
                        <p class="text-sm font-medium mt-1">
                            {{ $historique->demande->nom_client ?? 'Client supprimé' }}
                        </p>
                        
                        <p class="text-xs text-gray-600 mt-1">
                            {{ $historique->description }}
                        </p>
                        
                        <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                            <span>{{ $historique->created_at->diffForHumans() }}</span>
                            @if($historique->utilisateur)
                                <span>Par: {{ $historique->utilisateur }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-gray-500">
                    Aucun historique
                </div>
            @endforelse
        </div>
    </div>
</div>
