<div>
    <div class="p-4 bg-white shadow rounded-lg">
        <h3 class="text-lg font-semibold mb-4">Dernières Réservations</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-2 text-left">Client</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Type de Service</th>
                        <th class="px-4 py-2 text-left">Date Début</th>
                        <th class="px-4 py-2 text-left">Heure Début</th>
                        <th class="px-4 py-2 text-left">Date Fin</th>
                        <th class="px-4 py-2 text-left">Heure Fin</th>
                        <th class="px-4 py-2 text-left">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $reservation->nom_client }}</td>
                            <td class="px-4 py-2">{{ $reservation->email_client }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                    {{ $this->getTypeServiceLabel($reservation->type_service) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ $reservation->date_debut->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">
                                @if($reservation->heure_debut)
                                    {{ is_string($reservation->heure_debut) ? \Carbon\Carbon::createFromFormat('H:i:s', $reservation->heure_debut)->format('H:i') : $reservation->heure_debut->format('H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ $reservation->date_fin ? $reservation->date_fin->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-2">
                                @if($reservation->heure_fin)
                                    {{ is_string($reservation->heure_fin) ? \Carbon\Carbon::createFromFormat('H:i:s', $reservation->heure_fin)->format('H:i') : $reservation->heure_fin->format('H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs font-semibold 
                                    @if($reservation->statut === 'en_attente')
                                        bg-yellow-100 text-yellow-800
                                    @elseif($reservation->statut === 'confirme')
                                        bg-green-100 text-green-800
                                    @else
                                        bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ $this->getStatutLabel($reservation->statut) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                                Aucune réservation
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>



