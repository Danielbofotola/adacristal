<?php

namespace App\Http\Requests;

use App\Rules\ChambreDisponible;
use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $chambreId = $this->input('chambre_id');
        $dateDebut = $this->input('date_debut');
        $heureDebut = $this->input('heure_debut');
        $dateFin = $this->input('date_fin') ?? $dateDebut;
        $heureFin = $this->input('heure_fin') ?? $heureDebut;
        $reservationId = $this->route('record')?->id;

        return [
            'nom_client' => 'required|string',
            'email_client' => 'required|email',
            'telephone_client' => 'required|string',
            'type_service' => 'required|string',
            'chambre_id' => [
                'nullable',
                function ($attribute, $value, $fail) use ($chambreId, $dateDebut, $heureDebut, $dateFin, $heureFin, $reservationId) {
                    if ($chambreId && $dateDebut && $heureDebut) {
                        $rule = new ChambreDisponible($chambreId, $dateDebut, $heureDebut, $dateFin, $heureFin, $reservationId);
                        $rule->validate($attribute, $value, $fail);
                    }
                }
            ],
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'statut' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'chambre_id.*.in' => 'Cette chambre est occupée à cette date et heure.',
        ];
    }
}
