<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChambreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_chambre' => 'required|string|unique:chambres,numero_chambre',
            'type_chambre' => 'required|string',
            'capacite' => 'required|integer|min:1',
            'prix_nuit' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'disponibilite' => 'sometimes|boolean',
        ];
    }
}
