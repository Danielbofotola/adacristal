<div>
    <div class="p-6 bg-white shadow rounded-lg">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold">Toutes les Réservations</h3>
            <a href="/admin/demande-reservations" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">
                Voir la gestion complète →
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Client</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Téléphone</th>
                        <th class="px-4 py-3 text-left font-semibold">Type Service</th>
                        <th class="px-4 py-3 text-left font-semibold">Date Début</th>
                        <th class="px-4 py-3 text-left font-semibold">Heure Début</th>
                        <th class="px-4 py-3 text-left font-semibold">Date Fin</th>
                        <th class="px-4 py-3 text-left font-semibold">Heure Fin</th>
                        <th class="px-4 py-3 text-left font-semibold">Statut</th>
                        <th class="px-4 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $demande)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $demande->nom_client }}</td>
                            <td class="px-4 py-3">{{ $demande->email_client }}</td>
                            <td class="px-4 py-3">{{ $demande->telephone_client }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                    {{ $this->getTypeServiceLabel($demande->type_service) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $demande->date_debut->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @if($demande->heure_debut)
                                    {{ is_string($demande->heure_debut) ? \Carbon\Carbon::createFromFormat('H:i:s', $demande->heure_debut)->format('H:i') : $demande->heure_debut->format('H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $demande->date_fin ? $demande->date_fin->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-3">
                                @if($demande->heure_fin)
                                    {{ is_string($demande->heure_fin) ? \Carbon\Carbon::createFromFormat('H:i:s', $demande->heure_fin)->format('H:i') : $demande->heure_fin->format('H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold 
                                    @if($demande->statut === 'en_attente')
                                        bg-yellow-100 text-yellow-800
                                    @elseif($demande->statut === 'confirme')
                                        bg-green-100 text-green-800
                                    @else
                                        bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ $this->getStatutLabel($demande->statut) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="/admin/demande-reservations/{{ $demande->id }}" class="text-blue-600 hover:text-blue-800 font-semibold text-xs">
                                    Voir détails
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-4 text-center text-gray-500">
                                Aucune réservation
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
