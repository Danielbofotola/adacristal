<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Welcome;
use App\Models\Chambre;
use App\Models\Piscine;
use App\Models\Evenement;
use App\Models\RestaurantMenu;
use App\Models\SalleConference;
use App\Models\DemandeReservation;
use App\Models\SiteSetting;
use App\Models\MessageContact;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $banner = Banner::where('actif', true)->first();
        $welcome = Welcome::where('actif', true)->first();
        $chambres = Chambre::with('photos')->where('disponibilite', true)->limit(3)->get();
        $piscine = Piscine::with('photos')->where('disponibilite', 'actif')->first();
        $photos = $piscine ? $piscine->photos : collect();
        $evenements = Evenement::where('est_actif', true)->get();
        $menus = RestaurantMenu::where('est_disponible', true)->limit(3)->get();
        $salles = SalleConference::with('photos')->where('disponibilite', true)->get();
        
        return view('page.index', compact('banner', 'welcome', 'chambres', 'piscine', 'photos', 'evenements', 'menus', 'salles'));
    }

    public function about()
    {
        return view('page.about');
    }

    public function chambres()
    {
        $chambres = Chambre::with('photos')->where('disponibilite', true)->get();
        return view('page.chambres', compact('chambres'));
    }

    public function show($id)
    {
        $chambre = Chambre::with('photos')->findOrFail($id);
        $similarChambres = Chambre::with('photos')
            ->where('id', '!=', $id)
            ->where('type', $chambre->type)
            ->where('disponibilite', true)
            ->limit(3)
            ->get();
        
        return view('page.chambre-detail', compact('chambre', 'similarChambres'));
    }

    public function galerie()
    {
        $chambres = Chambre::with('photos')->where('disponibilite', true)->get();
        $piscine = Piscine::with('photos')->first();
        $menus = RestaurantMenu::with('photos')->get();
        $salles = SalleConference::with('photos')->get();
        
        return view('page.galerie', compact('chambres', 'piscine', 'menus', 'salles'));
    }

    public function services()
    {
        return view('page.services');
    }

    public function contact()
    {
        return view('page.contact');
    }

    public function restaurant()
    {
        $menus = RestaurantMenu::with('photos')->where('disponibilite', true)->get();
        return view('page.restaurant', compact('menus'));
    }

    public function spa()
    {
        return view('page.spa');
    }

    public function evenements()
    {
        $salles = SalleConference::with('photos')->where('disponibilite', true)->get();
        return view('page.evenements', compact('salles'));
    }

    public function piscine()
    {
        $piscine = Piscine::with('photos')->first();
        return view('page.piscine', compact('piscine'));
    }

    public function bar()
    {
        return view('page.bar');
    }

    public function boiteNuit()
    {
        return view('page.boite-nuit');
    }

    public function salleShow($id)
    {
        $salle = SalleConference::with('photos')->findOrFail($id);
        $similarSalles = SalleConference::with('photos')
            ->where('id', '!=', $id)
            ->where('disponibilite', true)
            ->limit(3)
            ->get();
        
        return view('page.salle-detail', compact('salle', 'similarSalles'));
    }

    public function reserverChambre(Request $request, $id)
    {
        // Validation des données
        $validated = $request->validate([
            'date_arrivee' => 'required|date|after_or_equal:today',
            'heure_arrivee' => 'required|date_format:H:i',
            'date_depart' => 'required|date|after:date_arrivee',
            'heure_depart' => 'required|date_format:H:i',
            'adultes' => 'required|integer|min:1',
            'enfants' => 'nullable|integer|min:0',
            'nom_client' => 'required|string|max:255',
            'telephone_client' => 'required|string|max:20',
            'email_client' => 'nullable|email|max:255',
        ]);

        // Récupérer la chambre
        $chambre = Chambre::with('photos')->findOrFail($id);

        // Vérifier si la chambre est déjà réservée pour cette période
        $conflits = DemandeReservation::where('chambre_id', $id)
            ->where('statut', '!=', 'annulee')
            ->where(function($query) use ($validated) {
                $query->whereBetween('date_debut', [$validated['date_arrivee'], $validated['date_depart']])
                      ->orWhereBetween('date_fin', [$validated['date_arrivee'], $validated['date_depart']])
                      ->orWhere(function($q) use ($validated) {
                          $q->where('date_debut', '<=', $validated['date_arrivee'])
                            ->where('date_fin', '>=', $validated['date_depart']);
                      });
            })
            ->exists();

        if ($conflits) {
            return back()->withErrors([
                'periode' => '❌ Désolé, cette chambre est déjà réservée pour la période du ' . 
                    Carbon::parse($validated['date_arrivee'])->format('d/m/Y') . ' au ' . 
                    Carbon::parse($validated['date_depart'])->format('d/m/Y') . 
                    '. Veuillez choisir d\'autres dates.'
            ])->withInput();
        }

        // Calculer le nombre de nuits et prix total
        $dateArrivee = Carbon::parse($validated['date_arrivee']);
        $dateDepart = Carbon::parse($validated['date_depart']);
        $nuits = $dateArrivee->diffInDays($dateDepart);
        $prixTotal = $nuits * $chambre->prix_nuit;

        // Créer un message détaillé pour la base de données
        $messageClient = "🏨 RÉSERVATION CHAMBRE HÔTEL\n\n";
        $messageClient .= "Type de chambre: {$chambre->type_chambre}\n";
        $messageClient .= "Numéro chambre: {$chambre->numero_chambre}\n";
        $messageClient .= "Date arrivée: " . $dateArrivee->format('d/m/Y') . "\n";
        $messageClient .= "Heure arrivée: {$validated['heure_arrivee']}\n";
        $messageClient .= "Date départ: " . $dateDepart->format('d/m/Y') . "\n";
        $messageClient .= "Heure départ: {$validated['heure_depart']}\n";
        $messageClient .= "Nombre de nuits: {$nuits}\n";
        $messageClient .= "Nombre d'adultes: {$validated['adultes']}\n";
        $messageClient .= "Nombre d'enfants: " . ($validated['enfants'] ?? 0) . "\n";
        $messageClient .= "Prix par nuit: " . number_format($chambre->prix_nuit, 0, ',', ' ') . " FCFA\n";
        $messageClient .= "Prix total: " . number_format($prixTotal, 0, ',', ' ') . " FCFA";

        // Créer la réservation dans la base de données
        $reservation = DemandeReservation::create([
            'chambre_id' => $chambre->id,
            'nom_client' => $validated['nom_client'],
            'telephone_client' => $validated['telephone_client'],
            'email_client' => $validated['email_client'] ?? 'non-fourni@adacristal.cd',
            'type_service' => 'hotel',
            'date_debut' => $validated['date_arrivee'],
            'date_fin' => $validated['date_depart'],
            'heure_debut' => $validated['date_arrivee'] . ' ' . $validated['heure_arrivee'],
            'heure_fin' => $validated['date_depart'] . ' ' . $validated['heure_depart'],
            'message_client' => $messageClient,
            'statut' => 'en_attente',
        ]);

        // Préparer le message WhatsApp
        $whatsappNumber = SiteSetting::get('telephone_1', '+243123456789');
        $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber); // Nettoyer le numéro

        $message = "🏨 *NOUVELLE RÉSERVATION - ADA CRISTAL*%0A%0A";
        $message .= "📋 *Détails de la réservation:*%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "🛏️ *Chambre:* {$chambre->type_chambre}%0A";
        $message .= "🔢 *Numéro:* {$chambre->numero_chambre}%0A";
        $message .= "📅 *Arrivée:* " . $dateArrivee->format('d/m/Y') . " à {$validated['heure_arrivee']}%0A";
        $message .= "📅 *Départ:* " . $dateDepart->format('d/m/Y') . " à {$validated['heure_depart']}%0A";
        $message .= "🌙 *Nombre de nuits:* {$nuits}%0A";
        $message .= "👥 *Adultes:* {$validated['adultes']}%0A";
        $message .= "👶 *Enfants:* " . ($validated['enfants'] ?? 0) . "%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "💵 *Prix par nuit:* " . number_format($chambre->prix_nuit, 0, ',', ' ') . " FCFA%0A";
        $message .= "💰 *Prix total:* " . number_format($prixTotal, 0, ',', ' ') . " FCFA%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "📝 *N° Réservation:* #{$reservation->id}%0A";
        $message .= "👤 *Nom:* {$validated['nom_client']}%0A";
        $message .= "📱 *Téléphone:* {$validated['telephone_client']}%0A";
        
        if ($validated['email_client']) {
            $message .= "📧 *Email:* {$validated['email_client']}%0A";
        }

        // URL de la photo de la chambre
        if ($chambre->photos && $chambre->photos->count() > 0) {
            $photoUrl = url('storage/' . $chambre->photos->first()->chemin_fichier);
            $message .= "%0A📸 *Photo:* {$photoUrl}";
        }

        $message .= "%0A%0A✅ *Cette réservation a été enregistrée dans le système*";

        // Rediriger vers WhatsApp
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";

        return redirect($whatsappUrl);
    }

    public function showEvenement($id)
    {
        $evenement = Evenement::findOrFail($id);
        $similarEvenements = Evenement::where('id', '!=', $id)
            ->where('est_actif', true)
            ->limit(3)
            ->get();
        
        return view('page.evenement-detail', compact('evenement', 'similarEvenements'));
    }

    public function participerEvenement(Request $request, $id)
    {
        // Validation des données
        $validated = $request->validate([
            'nom_participant' => 'required|string|max:255',
            'telephone_participant' => 'required|string|max:20',
            'email_participant' => 'nullable|email|max:255',
            'nombre_participants' => 'required|integer|min:1|max:50',
        ]);

        // Récupérer l'événement
        $evenement = Evenement::findOrFail($id);

        // Vérifier si l'événement est actif
        if (!$evenement->est_actif) {
            return back()->withErrors([
                'evenement' => '❌ Désolé, cet événement n\'est plus disponible.'
            ])->withInput();
        }

        // Vérifier si l'événement est passé
        if ($evenement->date_debut && Carbon::parse($evenement->date_debut)->isPast()) {
            return back()->withErrors([
                'evenement' => '❌ Désolé, cet événement est déjà passé.'
            ])->withInput();
        }

        // Vérifier la capacité disponible
        $participationsExistantes = DemandeReservation::where('evenement_id', $id)
            ->where('statut', '!=', 'annulee')
            ->sum('nombre_participants');

        $capaciteRestante = $evenement->capacite_maximum - $participationsExistantes;

        if ($validated['nombre_participants'] > $capaciteRestante) {
            return back()->withErrors([
                'evenement' => '❌ Désolé, il ne reste que ' . $capaciteRestante . ' place(s) disponible(s) pour cet événement.'
            ])->withInput();
        }

        // Calculer le prix total
        $prixTotal = $validated['nombre_participants'] * ($evenement->prix_participation ?? 0);

        // Créer un message détaillé pour la base de données
        $messageClient = "🎉 PARTICIPATION ÉVÉNEMENT\n\n";
        $messageClient .= "Événement: {$evenement->nom_evenement}\n";
        if ($evenement->date_debut) {
            $messageClient .= "Date: " . Carbon::parse($evenement->date_debut)->format('d/m/Y') . "\n";
        }
        $messageClient .= "Nombre de participants: {$validated['nombre_participants']}\n";
        if ($evenement->prix_participation) {
            $messageClient .= "Prix par personne: " . number_format($evenement->prix_participation, 0, ',', ' ') . " FCFA\n";
            $messageClient .= "Prix total: " . number_format($prixTotal, 0, ',', ' ') . " FCFA";
        }

        // Créer la participation dans la base de données
        $participation = DemandeReservation::create([
            'evenement_id' => $evenement->id,
            'nom_client' => $validated['nom_participant'],
            'telephone_client' => $validated['telephone_participant'],
            'email_client' => $validated['email_participant'] ?? 'non-fourni@adacristal.cd',
            'type_service' => 'evenement',
            'date_debut' => $evenement->date_debut,
            'date_fin' => $evenement->date_fin,
            'nombre_participants' => $validated['nombre_participants'],
            'message_client' => $messageClient,
            'statut' => 'en_attente',
        ]);

        // Préparer le message WhatsApp
        $whatsappNumber = SiteSetting::get('telephone_1', '+243123456789');
        $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);

        $message = "🎉 *NOUVELLE PARTICIPATION - ADA CRISTAL*%0A%0A";
        $message .= "📋 *Détails de la participation:*%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "🎊 *Événement:* {$evenement->nom_evenement}%0A";
        
        if ($evenement->date_debut) {
            $message .= "📅 *Date:* " . Carbon::parse($evenement->date_debut)->format('d/m/Y à H:i') . "%0A";
        }
        
        $message .= "👥 *Nombre de participants:* {$validated['nombre_participants']}%0A";
        
        if ($evenement->prix_participation) {
            $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
            $message .= "💵 *Prix par personne:* " . number_format($evenement->prix_participation, 0, ',', ' ') . " FCFA%0A";
            $message .= "💰 *Prix total:* " . number_format($prixTotal, 0, ',', ' ') . " FCFA%0A";
        }
        
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "📝 *N° Participation:* #{$participation->id}%0A";
        $message .= "👤 *Nom:* {$validated['nom_participant']}%0A";
        $message .= "📱 *Téléphone:* {$validated['telephone_participant']}%0A";
        
        if ($validated['email_participant']) {
            $message .= "📧 *Email:* {$validated['email_participant']}%0A";
        }

        $message .= "%0A✅ *Cette participation a été enregistrée dans le système*";

        // Rediriger vers WhatsApp
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";

        return redirect($whatsappUrl);
    }

    public function showPiscineDetails()
    {
        $piscine = Piscine::with('photos')->first();
        
        if (!$piscine) {
            return redirect()->route('home')->with('error', 'Aucune piscine disponible');
        }
        
        return view('page.piscine-detail', compact('piscine'));
    }

    public function reserverPiscine(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'date_reservation' => 'required|date|after_or_equal:today',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'nombre_personnes' => 'required|integer|min:1|max:50',
            'nom_client' => 'required|string|max:255',
            'telephone_client' => 'required|string|max:20',
            'email_client' => 'nullable|email|max:255',
        ]);

        // Récupérer la piscine
        $piscine = Piscine::first();
        
        if (!$piscine) {
            return back()->withErrors([
                'piscine' => '❌ Aucune piscine disponible.'
            ])->withInput();
        }

        // Vérifier la disponibilité
        if ($piscine->disponibilite !== 'actif') {
            return back()->withErrors([
                'piscine' => '❌ Désolé, la piscine n\'est pas disponible actuellement.'
            ])->withInput();
        }

        // Vérifier la capacité
        if ($validated['nombre_personnes'] > $piscine->capacite) {
            return back()->withErrors([
                'piscine' => '❌ Désolé, la capacité maximale de la piscine est de ' . $piscine->capacite . ' personnes.'
            ])->withInput();
        }

        // Vérifier les conflits de réservation
        $dateReservation = Carbon::parse($validated['date_reservation']);
        $heureDebut = $validated['heure_debut'];
        $heureFin = $validated['heure_fin'];
        
        $conflits = DemandeReservation::where('piscine_id', $piscine->id)
            ->where('statut', '!=', 'annulee')
            ->whereDate('date_debut', $dateReservation->format('Y-m-d'))
            ->where(function($query) use ($heureDebut, $heureFin) {
                $query->where(function($q) use ($heureDebut, $heureFin) {
                    $q->whereTime('heure_debut', '<', $heureFin)
                      ->whereTime('heure_fin', '>', $heureDebut);
                });
            })
            ->exists();

        if ($conflits) {
            return back()->withErrors([
                'piscine' => '❌ Désolé, la piscine est déjà réservée pour cette plage horaire le ' . 
                    $dateReservation->format('d/m/Y') . ' de ' . $heureDebut . ' à ' . $heureFin . 
                    '. Veuillez choisir une autre heure.'
            ])->withInput();
        }

        // Calculer le prix (basé sur le nombre d'heures)
        $debut = Carbon::createFromFormat('H:i', $heureDebut);
        $fin = Carbon::createFromFormat('H:i', $heureFin);
        $heures = $debut->diffInHours($fin, false);
        $prixTotal = $heures * ($piscine->prix_heure ?? 0);

        // Créer un message détaillé pour la base de données
        $messageClient = "🏊 RÉSERVATION PISCINE\n\n";
        $messageClient .= "Piscine: {$piscine->nom_piscine}\n";
        $messageClient .= "Type: {$piscine->type_piscine}\n";
        $messageClient .= "Date: " . $dateReservation->format('d/m/Y') . "\n";
        $messageClient .= "Heure début: {$heureDebut}\n";
        $messageClient .= "Heure fin: {$heureFin}\n";
        $messageClient .= "Durée: {$heures} heure(s)\n";
        $messageClient .= "Nombre de personnes: {$validated['nombre_personnes']}\n";
        if ($piscine->prix_heure) {
            $messageClient .= "Prix par heure: " . number_format($piscine->prix_heure, 0, ',', ' ') . " FCFA\n";
            $messageClient .= "Prix total: " . number_format($prixTotal, 0, ',', ' ') . " FCFA";
        }

        // Créer la réservation dans la base de données
        $reservation = DemandeReservation::create([
            'piscine_id' => $piscine->id,
            'nom_client' => $validated['nom_client'],
            'telephone_client' => $validated['telephone_client'],
            'email_client' => $validated['email_client'] ?? 'non-fourni@adacristal.cd',
            'type_service' => 'piscine',
            'date_debut' => $validated['date_reservation'],
            'date_fin' => $validated['date_reservation'],
            'heure_debut' => $validated['date_reservation'] . ' ' . $validated['heure_debut'],
            'heure_fin' => $validated['date_reservation'] . ' ' . $validated['heure_fin'],
            'nombre_participants' => $validated['nombre_personnes'],
            'message_client' => $messageClient,
            'statut' => 'en_attente',
        ]);

        // Préparer le message WhatsApp
        $whatsappNumber = SiteSetting::get('telephone_1', '+243123456789');
        $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);

        $message = "🏊 *NOUVELLE RÉSERVATION PISCINE - ADA CRISTAL*%0A%0A";
        $message .= "📋 *Détails de la réservation:*%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "🏊 *Piscine:* {$piscine->nom_piscine}%0A";
        $message .= "📅 *Date:* " . $dateReservation->format('d/m/Y') . "%0A";
        $message .= "🕐 *Horaire:* {$heureDebut} - {$heureFin}%0A";
        $message .= "⏱️ *Durée:* {$heures} heure(s)%0A";
        $message .= "👥 *Personnes:* {$validated['nombre_personnes']}%0A";
        
        if ($piscine->prix_heure) {
            $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
            $message .= "💵 *Prix par heure:* " . number_format($piscine->prix_heure, 0, ',', ' ') . " FCFA%0A";
            $message .= "💰 *Prix total:* " . number_format($prixTotal, 0, ',', ' ') . " FCFA%0A";
        }
        
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "📝 *N° Réservation:* #{$reservation->id}%0A";
        $message .= "👤 *Nom:* {$validated['nom_client']}%0A";
        $message .= "📱 *Téléphone:* {$validated['telephone_client']}%0A";
        
        if ($validated['email_client']) {
            $message .= "📧 *Email:* {$validated['email_client']}%0A";
        }

        $message .= "%0A✅ *Cette réservation a été enregistrée dans le système*";

        // Rediriger vers WhatsApp
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";

        return redirect($whatsappUrl);
    }

    public function envoyerMessage(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'sujet' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Créer le message dans la base de données
        $messageContact = MessageContact::create([
            'nom_complet' => $validated['nom_complet'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'sujet' => $validated['sujet'],
            'message' => $validated['message'],
            'statut' => 'nouveau',
        ]);

        // Préparer le message WhatsApp
        $whatsappNumber = SiteSetting::get('telephone_1', '+243123456789');
        $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);

        $message = "💬 *NOUVEAU MESSAGE CONTACT - ADA CRISTAL*%0A%0A";
        $message .= "📋 *Détails du message:*%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "👤 *Nom:* {$validated['nom_complet']}%0A";
        $message .= "📧 *Email:* {$validated['email']}%0A";
        
        if ($validated['telephone']) {
            $message .= "📱 *Téléphone:* {$validated['telephone']}%0A";
        }
        
        $message .= "📝 *Sujet:* {$validated['sujet']}%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "💬 *Message:*%0A{$validated['message']}%0A";
        $message .= "━━━━━━━━━━━━━━━━━━━━%0A";
        $message .= "🔢 *N° Message:* #{$messageContact->id}%0A";
        $message .= "📅 *Reçu le:* " . now()->format('d/m/Y à H:i') . "%0A";
        $message .= "%0A✅ *Ce message a été enregistré dans le système*";

        // Rediriger vers WhatsApp
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";

        return redirect($whatsappUrl);
    }
}
