<?php

namespace App\Rules;

use App\Models\DemandeReservation;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ChambreDisponible implements ValidationRule
{
    protected $chambreId;
    protected $dateDebut;
    protected $heureDebut;
    protected $dateFin;
    protected $heureFin;
    protected $exceptId;

    public function __construct($chambreId, $dateDebut, $heureDebut, $dateFin, $heureFin, $exceptId = null)
    {
        $this->chambreId = $chambreId;
        $this->dateDebut = $dateDebut;
        $this->heureDebut = $heureDebut;
        $this->dateFin = $dateFin;
        $this->heureFin = $heureFin;
        $this->exceptId = $exceptId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $debutDatetime = $this->dateDebut . ' ' . $this->heureDebut;
        $finDatetime = $this->dateFin . ' ' . $this->heureFin;

        $conflict = DemandeReservation::where('chambre_id', $this->chambreId)
            ->whereIn('statut', ['confirme', 'en_attente'])
            ->where(function ($q) use ($debutDatetime, $finDatetime) {
                $q->whereBetween('date_debut', [$debutDatetime, $finDatetime])
                  ->orWhereBetween('date_fin', [$debutDatetime, $finDatetime])
                  ->orWhere(function ($subQ) use ($debutDatetime, $finDatetime) {
                      $subQ->where('date_debut', '<=', $debutDatetime)
                           ->where('date_fin', '>=', $finDatetime);
                  });
            });

        if ($this->exceptId) {
            $conflict->where('id', '!=', $this->exceptId);
        }

        if ($conflict->exists()) {
            $fail('Cette chambre est déjà occupée à cette date et heure.');
        }
    }
}
