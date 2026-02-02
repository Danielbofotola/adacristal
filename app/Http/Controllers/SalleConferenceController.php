<?php

namespace App\Http\Controllers;

use App\Models\SalleConference;
use App\Models\DemandeReservation;
use Illuminate\Http\Request;

class SalleConferenceController extends Controller
{
    /**
     * Affiche la liste des salles de conférence
     */
    public function index()
    {
        $salles = SalleConference::where('disponibilite', true)->get();
        return view('salles.index', compact('salles'));
    }

    /**
     * Affiche les détails d'une salle
     */
    public function show($id)
    {
        $salle = SalleConference::findOrFail($id);
        $reservations = DemandeReservation::where('salle_id', $id)
            ->where('statut', 'confirme')
            ->orderBy('date_debut', 'asc')
            ->get();
        
        return view('salles.show', compact('salle', 'reservations'));
    }

    /**
     * Affiche les réservations d'une salle
     */
    public function reservations($id)
    {
        $salle = SalleConference::findOrFail($id);
        $reservations = DemandeReservation::where('salle_id', $id)
            ->orderBy('date_debut', 'desc')
            ->paginate(10);
        
        return view('salles.reservations', compact('salle', 'reservations'));
    }
}
