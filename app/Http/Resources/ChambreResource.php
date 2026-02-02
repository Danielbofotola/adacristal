<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChambreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'numero_chambre' => $this->numero_chambre,
            'type_chambre' => $this->type_chambre,
            'capacite' => $this->capacite,
            'prix_nuit' => $this->prix_nuit,
            'description' => $this->description,
            'disponibilite' => (bool) $this->disponibilite,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
