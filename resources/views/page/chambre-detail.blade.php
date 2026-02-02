<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{ $chambre->nom }} - Ada Cristal</title>
  <link rel="icon" href="{{url('storage/' . \App\Models\SiteSetting::getFavicon())}}" type="image/png">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <style>
    * {
      font-family: 'Inter', sans-serif;
    }
    
    h1, h2, h3, h4, .font-serif {
      font-family: 'Playfair Display', serif;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .gradient-text {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .hover-lift {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    /* Lightbox */
    .lightbox {
      display: none;
      position: fixed;
      z-index: 999;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.95);
    }
    
    .lightbox.active {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .lightbox img {
      max-width: 90%;
      max-height: 90%;
      object-fit: contain;
    }
    
    .gallery-thumb {
      cursor: pointer;
      transition: transform 0.3s ease, opacity 0.3s ease;
    }
    
    .gallery-thumb:hover {
      transform: scale(1.05);
      opacity: 0.8;
    }
  </style>
</head>
<body class="text-gray-800">
  <!-- Header -->
  <header class="fixed w-full z-50 transition-all duration-300 bg-white shadow-md" id="navbar">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <a href="/" class="flex items-center space-x-3">
          <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
        </a>
        
        <div class="hidden lg:flex items-center space-x-8">
          <a href="{{ route('home') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Accueil</a>
          <a href="{{ route('about') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">À propos</a>
          <a href="{{ route('chambres') }}" class="font-medium text-blue-900">Chambres</a>
          <a href="{{ route('galerie') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Galerie</a>
          <a href="{{ route('services') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Services</a>
          <a href="{{ route('contact') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Contact</a>
        </div>
        
        <div class="flex items-center space-x-4">
          <a href="#reservation" class="hidden md:inline-block gradient-bg text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition duration-300">
            Réserver
          </a>
          <button class="lg:hidden text-gray-700" id="mobile-menu-button">
            <i class="fas fa-bars text-2xl"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile menu -->
  <div class="fixed inset-0 bg-white z-50 hidden flex-col p-6" id="mobile-menu">
    <div class="flex justify-between items-center mb-8">
      <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
      <button id="close-mobile-menu" class="text-gray-700">
        <i class="fas fa-times text-2xl"></i>
      </button>
    </div>
    <div class="flex flex-col space-y-6">
      <a href="{{ route('home') }}" class="text-xl font-medium text-gray-700">Accueil</a>
      <a href="{{ route('about') }}" class="text-xl font-medium text-gray-700">À propos</a>
      <a href="{{ route('chambres') }}" class="text-xl font-medium text-blue-900">Chambres</a>
      <a href="{{ route('galerie') }}" class="text-xl font-medium text-gray-700">Galerie</a>
      <a href="{{ route('services') }}" class="text-xl font-medium text-gray-700">Services</a>
      <a href="{{ route('contact') }}" class="text-xl font-medium text-gray-700">Contact</a>
    </div>
    <div class="mt-auto pt-8 border-t">
      <a href="#reservation" class="block w-full gradient-bg text-white py-3 rounded-lg font-semibold text-center">
        Réserver maintenant
      </a>
    </div>
  </div>

  <main class="pt-20">
    <!-- Breadcrumb -->
    <section class="py-6 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="flex items-center text-sm">
          <a href="{{ route('home') }}" class="text-gray-600 hover:text-purple-600 transition">Accueil</a>
          <i class="fas fa-chevron-right text-gray-400 mx-3"></i>
          <a href="{{ route('chambres') }}" class="text-gray-600 hover:text-purple-600 transition">Chambres</a>
          <i class="fas fa-chevron-right text-gray-400 mx-3"></i>
          <span class="text-gray-900 font-semibold">{{ $chambre->nom }}</span>
        </div>
      </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        @if($chambre->photos && $chambre->photos->count() > 0)
          @if($chambre->photos->count() == 1)
            <!-- Une seule photo -->
            <div class="max-w-5xl mx-auto">
              <div class="h-[600px] bg-cover bg-center rounded-2xl shadow-xl cursor-pointer gallery-thumb" 
                   style="background-image: url('{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}');"
                   data-src="{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}">
              </div>
            </div>
          @elseif($chambre->photos->count() == 2)
            <!-- Deux photos -->
            <div class="grid md:grid-cols-2 gap-4">
              @foreach($chambre->photos as $photo)
                <div class="h-[600px] bg-cover bg-center rounded-2xl shadow-xl cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $photo->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $photo->chemin_fichier) }}">
                </div>
              @endforeach
            </div>
          @elseif($chambre->photos->count() == 3)
            <!-- Trois photos -->
            <div class="grid md:grid-cols-2 gap-4">
              <div class="md:row-span-2">
                <div class="h-full min-h-[600px] bg-cover bg-center rounded-2xl shadow-xl cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $chambre->photos[0]->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $chambre->photos[0]->chemin_fichier) }}">
                </div>
              </div>
              @foreach($chambre->photos->skip(1) as $photo)
                <div class="h-72 bg-cover bg-center rounded-xl shadow-lg cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $photo->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $photo->chemin_fichier) }}">
                </div>
              @endforeach
            </div>
          @elseif($chambre->photos->count() == 4)
            <!-- Quatre photos -->
            <div class="grid md:grid-cols-3 gap-4">
              <div class="md:col-span-2 md:row-span-2">
                <div class="h-full min-h-[600px] bg-cover bg-center rounded-2xl shadow-xl cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}">
                </div>
              </div>
              @foreach($chambre->photos->skip(1) as $photo)
                <div class="h-72 bg-cover bg-center rounded-xl shadow-lg cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $photo->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $photo->chemin_fichier) }}">
                </div>
              @endforeach
            </div>
          @else
            <!-- Cinq photos ou plus -->
            <div class="grid md:grid-cols-4 gap-4">
              <!-- Image principale -->
              <div class="md:col-span-3 md:row-span-2">
                <div class="h-[600px] bg-cover bg-center rounded-2xl shadow-xl cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $chambre->photos->first()->chemin_fichier) }}">
                </div>
              </div>
              
              <!-- Toutes les autres images -->
              @foreach($chambre->photos->skip(1) as $photo)
                <div class="h-72 bg-cover bg-center rounded-xl shadow-lg cursor-pointer gallery-thumb" 
                     style="background-image: url('{{ url('storage/' . $photo->chemin_fichier) }}');"
                     data-src="{{ url('storage/' . $photo->chemin_fichier) }}">
                </div>
              @endforeach
            </div>
          @endif
        @else
          <div class="h-[600px] bg-gradient-to-br from-blue-400 to-purple-500 rounded-2xl shadow-xl"></div>
        @endif
      </div>
    </section>

    <!-- Details Section -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-12 max-w-7xl mx-auto">
          <!-- Left Column: Details -->
          <div class="lg:col-span-2">
            <div class="mb-8">
              <div class="flex items-center gap-3 mb-4">
                <h1 class="text-4xl md:text-5xl font-serif font-bold">{{ $chambre->nom }}</h1>
                @if($chambre->disponibilite)
                  <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-check-circle mr-1"></i>Disponible
                  </span>
                @else
                  <span class="bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-times-circle mr-1"></i>Réservée
                  </span>
                @endif
              </div>
              
              <div class="flex items-center gap-6 text-gray-600 mb-6">
                <div class="flex items-center">
                  <i class="fas fa-users text-blue-600 mr-2"></i>
                  <span>{{ $chambre->capacite }} personnes</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-ruler-combined text-blue-600 mr-2"></i>
                  <span>{{ $chambre->taille }}m²</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-bed text-blue-600 mr-2"></i>
                  <span>{{ $chambre->type }}</span>
                </div>
              </div>

              <div class="text-3xl font-bold gradient-text mb-6">
                {{ number_format($chambre->prix, 0, ',', ' ') }} FCFA
                <span class="text-base text-gray-600 font-normal">/ nuit</span>
              </div>
            </div>

            <!-- Description -->
            <div class="mb-12">
              <h2 class="text-3xl font-serif font-bold mb-6">Description</h2>
              <p class="text-gray-600 text-lg leading-relaxed">
                {{ $chambre->description }}
              </p>
            </div>

            <!-- Équipements -->
            <div class="mb-12">
              <h2 class="text-3xl font-serif font-bold mb-6">Équipements & Services</h2>
              <div class="grid md:grid-cols-2 gap-4">
                @if($chambre->equipements && count($chambre->equipements) > 0)
                  @foreach($chambre->equipements as $equipement)
                    <div class="flex items-start">
                      <i class="fas {{ $equipement['icon'] ?? 'fa-check' }} text-purple-600 text-xl mr-3 mt-1"></i>
                      <div>
                        <strong>{{ $equipement['titre'] }}</strong>
                        @if(!empty($equipement['description']))
                          <p class="text-sm text-gray-600">{{ $equipement['description'] }}</p>
                        @endif
                      </div>
                    </div>
                  @endforeach
                @else
                  <!-- Équipements par défaut -->
                  <div class="flex items-start">
                    <i class="fas fa-wifi text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>Wi-Fi Gratuit</strong>
                      <p class="text-sm text-gray-600">Internet haut débit</p>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <i class="fas fa-tv text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>TV écran plat</strong>
                      <p class="text-sm text-gray-600">Chaînes internationales</p>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <i class="fas fa-wind text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>Climatisation</strong>
                      <p class="text-sm text-gray-600">Contrôle individuel</p>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <i class="fas fa-shower text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>Salle de bain privée</strong>
                      <p class="text-sm text-gray-600">Douche & baignoire</p>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <i class="fas fa-concierge-bell text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>Service en chambre</strong>
                      <p class="text-sm text-gray-600">24h/24, 7j/7</p>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <i class="fas fa-utensils text-purple-600 text-xl mr-3 mt-1"></i>
                    <div>
                      <strong>Minibar</strong>
                      <p class="text-sm text-gray-600">Boissons & snacks</p>
                    </div>
                  </div>
                @endif
              </div>
            </div>

            <!-- Bon à savoir -->
            <div class="mb-12">
              <div class="bg-gray-50 p-6 rounded-xl">
                <h3 class="text-2xl font-serif font-bold mb-4 flex items-center">
                  <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                  Bon à savoir
                </h3>
                <ul class="space-y-2 text-gray-600">
                  @if($chambre->politiques && count($chambre->politiques) > 0)
                    @foreach($chambre->politiques as $politique)
                      <li>
                        <i class="fas {{ $politique['icon'] ?? 'fa-check' }} text-blue-600 mr-2"></i>
                        <strong>{{ $politique['titre'] }}:</strong> {{ $politique['description'] }}
                      </li>
                    @endforeach
                  @else
                    <li><i class="fas fa-clock text-blue-600 mr-2"></i><strong>Arrivée:</strong> à partir de 14h00</li>
                    <li><i class="fas fa-clock text-blue-600 mr-2"></i><strong>Départ:</strong> avant 11h00</li>
                    <li><i class="fas fa-ban-smoking text-blue-600 mr-2"></i><strong>Chambre non-fumeur</strong></li>
                    <li><i class="fas fa-times text-blue-600 mr-2"></i><strong>Annulation:</strong> gratuite jusqu'à 48h avant</li>
                  @endif
                </ul>
              </div>
            </div>
          </div>

          <!-- Right Column: Reservation Card -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-2xl p-8 sticky top-24" id="reservation">
              <div class="text-center mb-6 pb-6 border-b">
                <div class="text-4xl font-bold gradient-text mb-2">
                  {{ number_format($chambre->prix, 0, ',', ' ') }} FCFA
                </div>
                <p class="text-gray-600">par nuit</p>
              </div>

              <form action="{{ route('chambres.reserver', $chambre->id) }}" method="POST">
                @csrf
                
                @if($errors->any())
                  <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                    <div class="flex items-start">
                      <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3 mt-1"></i>
                      <div>
                        <h3 class="text-red-800 font-semibold mb-2">Erreur de réservation</h3>
                        @foreach($errors->all() as $error)
                          <p class="text-red-700">{{ $error }}</p>
                        @endforeach
                      </div>
                    </div>
                  </div>
                @endif

                <div class="space-y-4 mb-6">
                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Votre nom *</label>
                    <input type="text" name="nom_client" value="{{ old('nom_client') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Votre nom complet">
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Téléphone *</label>
                    <input type="tel" name="telephone_client" value="{{ old('telephone_client') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="+243 XXX XXX XXX">
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email (optionnel)</label>
                    <input type="email" name="email_client" value="{{ old('email_client') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="votre@email.com">
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Date d'arrivée *</label>
                    <input type="date" name="date_arrivee" value="{{ old('date_arrivee') }}" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Heure d'arrivée prévue *</label>
                    <select name="heure_arrivee" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      <option value="">Sélectionnez une heure</option>
                      <option value="06:00">06:00 - Matin</option>
                      <option value="07:00">07:00 - Matin</option>
                      <option value="08:00">08:00 - Matin</option>
                      <option value="09:00">09:00 - Matin</option>
                      <option value="10:00">10:00 - Matin</option>
                      <option value="11:00">11:00 - Matin</option>
                      <option value="12:00">12:00 - Midi</option>
                      <option value="13:00">13:00 - Après-midi</option>
                      <option value="14:00" selected>14:00 - Après-midi (Check-in standard)</option>
                      <option value="15:00">15:00 - Après-midi</option>
                      <option value="16:00">16:00 - Après-midi</option>
                      <option value="17:00">17:00 - Après-midi</option>
                      <option value="18:00">18:00 - Soir</option>
                      <option value="19:00">19:00 - Soir</option>
                      <option value="20:00">20:00 - Soir</option>
                      <option value="21:00">21:00 - Soir</option>
                      <option value="22:00">22:00 - Soir</option>
                      <option value="23:00">23:00 - Soir</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                      <i class="fas fa-info-circle mr-1"></i>
                      Check-in standard: 14h00 | Check-out: 11h00
                    </p>
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Date de départ *</label>
                    <input type="date" name="date_depart" value="{{ old('date_depart') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Heure de départ prévue *</label>
                    <select name="heure_depart" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      <option value="">Sélectionnez une heure</option>
                      <option value="06:00">06:00 - Matin</option>
                      <option value="07:00">07:00 - Matin</option>
                      <option value="08:00">08:00 - Matin</option>
                      <option value="09:00">09:00 - Matin</option>
                      <option value="10:00">10:00 - Matin</option>
                      <option value="11:00" selected>11:00 - Matin (Check-out standard)</option>
                      <option value="12:00">12:00 - Midi</option>
                      <option value="13:00">13:00 - Après-midi</option>
                      <option value="14:00">14:00 - Après-midi</option>
                      <option value="15:00">15:00 - Après-midi</option>
                      <option value="16:00">16:00 - Après-midi</option>
                      <option value="17:00">17:00 - Après-midi</option>
                      <option value="18:00">18:00 - Soir</option>
                      <option value="19:00">19:00 - Soir</option>
                      <option value="20:00">20:00 - Soir</option>
                      <option value="21:00">21:00 - Soir</option>
                      <option value="22:00">22:00 - Soir</option>
                      <option value="23:00">23:00 - Soir</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                      <i class="fas fa-info-circle mr-1"></i>
                      Check-out tardif possible avec supplément
                    </p>
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nombre d'adultes *</label>
                    <select name="adultes" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      @for($i = 1; $i <= ($chambre->capacite ?? 4); $i++)
                        <option value="{{ $i }}">{{ $i }} adulte{{ $i > 1 ? 's' : '' }}</option>
                      @endfor
                    </select>
                  </div>

                  <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nombre d'enfants</label>
                    <select name="enfants" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      <option value="0">0 enfant</option>
                      <option value="1">1 enfant</option>
                      <option value="2">2 enfants</option>
                      <option value="3">3 enfants</option>
                    </select>
                  </div>
                </div>

                <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300 mb-4">
                  <i class="fab fa-whatsapp mr-2 text-xl"></i>Réserver via WhatsApp
                </button>

                <p class="text-center text-sm text-gray-500">
                  <i class="fas fa-shield-alt mr-1"></i>
                  Vos informations seront enregistrées et envoyées à l'admin via WhatsApp
                </p>
              </form>

              <div class="mt-6 pt-6 border-t">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-gray-600">Prix par nuit</span>
                  <span class="font-semibold">{{ number_format($chambre->prix, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex items-center justify-between mb-3">
                  <span class="text-gray-600">Taxes & frais</span>
                  <span class="font-semibold">Inclus</span>
                </div>
              </div>

              <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-900 text-center">
                  <i class="fas fa-shield-alt mr-2"></i>
                  Annulation gratuite jusqu'à 48h avant l'arrivée
                </p>
              </div>
            </div>

            <!-- Contact -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-6 mt-6">
              <h3 class="text-xl font-bold mb-4 text-center">Besoin d'aide ?</h3>
              <div class="space-y-3">
                <a href="tel:{{\App\Models\SiteSetting::get('telephone_1')}}" class="flex items-center justify-center bg-white px-4 py-3 rounded-lg hover:shadow-md transition">
                  <i class="fas fa-phone text-blue-600 mr-3"></i>
                  <span class="font-semibold">{{\App\Models\SiteSetting::get('telephone_1') ?? '+12 365 5233'}}</span>
                </a>
                <a href="{{ route('contact') }}" class="flex items-center justify-center bg-white px-4 py-3 rounded-lg hover:shadow-md transition">
                  <i class="fas fa-envelope text-blue-600 mr-3"></i>
                  <span class="font-semibold">Nous contacter</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Similar Rooms -->
    @if($similarChambres && $similarChambres->count() > 0)
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-serif font-bold mb-4">Chambres Similaires</h2>
          <p class="text-xl text-gray-600">Découvrez nos autres chambres</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          @foreach($similarChambres as $similar)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              @if($similar->photos && $similar->photos->count() > 0)
                <div class="h-64 bg-cover bg-center" style="background-image: url('{{ url('storage/' . $similar->photos->first()->chemin_fichier) }}');"></div>
              @else
                <div class="h-64 bg-gradient-to-br from-blue-400 to-purple-500"></div>
              @endif
              <div class="p-6">
                <h3 class="text-2xl font-serif font-bold mb-3">{{ $similar->nom }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($similar->description, 100) }}</p>
                
                <div class="flex items-center gap-4 text-sm text-gray-600 mb-4">
                  <span><i class="fas fa-users text-blue-600 mr-1"></i> {{ $similar->capacite }} pers.</span>
                  <span><i class="fas fa-ruler-combined text-blue-600 mr-1"></i> {{ $similar->taille }}m²</span>
                </div>

                <div class="flex justify-between items-center">
                  <div>
                    <span class="text-2xl font-bold gradient-text">{{ number_format($similar->prix, 0, ',', ' ') }} FCFA</span>
                    <span class="text-sm text-gray-600">/nuit</span>
                  </div>
                  <a href="{{ route('chambres.show', $similar->id) }}" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                    Voir détails
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Prêt à Réserver ?</h2>
          <p class="text-xl opacity-90 mb-8">
            Profitez de nos meilleures offres et vivez une expérience inoubliable
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#reservation" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-phone mr-2"></i>Contacter pour cette chambre
            </a>
            <a href="{{ route('chambres') }}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-bed mr-2"></i>Voir toutes les chambres
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox">
    <button class="absolute top-4 right-4 text-white text-4xl z-50 hover:text-gray-300 transition" id="close-lightbox">
      <i class="fas fa-times"></i>
    </button>
    <button class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white text-4xl z-50 hover:text-gray-300 transition" id="prev-image">
      <i class="fas fa-chevron-left"></i>
    </button>
    <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-4xl z-50 hover:text-gray-300 transition" id="next-image">
      <i class="fas fa-chevron-right"></i>
    </button>
    <img src="" alt="Lightbox" id="lightbox-img">
  </div>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
        <div>
          <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-12 mb-6">
          <p class="text-gray-400 mb-6">
            Un havre de paix où luxe, confort et excellence se rencontrent.
          </p>
          <div class="flex space-x-4">
            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-pink-600 transition">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-400 transition">
              <i class="fab fa-twitter"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Liens rapides</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Accueil</a></li>
            <li><a href="{{ route('chambres') }}" class="text-gray-400 hover:text-white transition">Chambres</a></li>
            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Services</a></li>
            <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Services</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('restaurant') }}" class="text-gray-400 hover:text-white transition">Restaurant</a></li>
            <li><a href="{{ route('spa') }}" class="text-gray-400 hover:text-white transition">Spa & Bien-être</a></li>
            <li><a href="{{ route('piscine') }}" class="text-gray-400 hover:text-white transition">Piscine & Fitness</a></li>
            <li><a href="{{ route('evenements') }}" class="text-gray-400 hover:text-white transition">Événements</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Contact</h4>
          <div class="space-y-4">
            <div class="flex items-start">
              <i class="fas fa-map-marker-alt text-blue-400 mt-1 mr-3"></i>
              <span class="text-gray-400">{{\App\Models\SiteSetting::get('adresse') ?? '123 Avenue du Luxe'}}</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-phone text-blue-400 mr-3"></i>
              <a href="tel:{{\App\Models\SiteSetting::get('telephone_1')}}" class="text-gray-400 hover:text-white transition">{{\App\Models\SiteSetting::get('telephone_1') ?? '+12 365 5233'}}</a>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope text-blue-400 mr-3"></i>
              <a href="mailto:{{\App\Models\SiteSetting::get('email_1')}}" class="text-gray-400 hover:text-white transition">{{\App\Models\SiteSetting::get('email_1') ?? 'contact@adacristal.com'}}</a>
            </div>
          </div>
        </div>
      </div>
      
      <div class="border-t border-gray-800 pt-8 text-center">
        <p class="text-gray-400 text-sm">
          © 2024 Ada Cristal. Tous droits réservés.
        </p>
      </div>
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
      document.getElementById('mobile-menu').classList.remove('hidden');
      document.getElementById('mobile-menu').classList.add('flex');
    });
    
    document.getElementById('close-mobile-menu').addEventListener('click', function() {
      document.getElementById('mobile-menu').classList.add('hidden');
      document.getElementById('mobile-menu').classList.remove('flex');
    });

    // Lightbox functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const closeLightbox = document.getElementById('close-lightbox');
    const galleryThumbs = document.querySelectorAll('.gallery-thumb');
    let currentImageIndex = 0;
    const images = Array.from(galleryThumbs).map(thumb => thumb.dataset.src);

    galleryThumbs.forEach((thumb, index) => {
      thumb.addEventListener('click', function() {
        currentImageIndex = index;
        lightboxImg.src = images[currentImageIndex];
        lightbox.classList.add('active');
      });
    });

    closeLightbox.addEventListener('click', function() {
      lightbox.classList.remove('active');
    });

    lightbox.addEventListener('click', function(e) {
      if (e.target === lightbox) {
        lightbox.classList.remove('active');
      }
    });

    // Navigation images
    document.getElementById('prev-image').addEventListener('click', function() {
      currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
      lightboxImg.src = images[currentImageIndex];
    });

    document.getElementById('next-image').addEventListener('click', function() {
      currentImageIndex = (currentImageIndex + 1) % images.length;
      lightboxImg.src = images[currentImageIndex];
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
      if (lightbox.classList.contains('active')) {
        if (e.key === 'Escape') {
          lightbox.classList.remove('active');
        } else if (e.key === 'ArrowLeft') {
          currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
          lightboxImg.src = images[currentImageIndex];
        } else if (e.key === 'ArrowRight') {
          currentImageIndex = (currentImageIndex + 1) % images.length;
          lightboxImg.src = images[currentImageIndex];
        }
      }
    });
  </script>
</body>
</html>
