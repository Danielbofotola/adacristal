<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Événements & Salles de Conférence - Ada Cristal</title>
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
          <a href="{{ route('chambres') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Chambres</a>
          <a href="{{ route('galerie') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Galerie</a>
          <a href="{{ route('services') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Services</a>
          <a href="{{ route('contact') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Contact</a>
        </div>
        
        <div class="flex items-center space-x-4">
          <a href="{{ route('chambres') }}" class="hidden md:inline-block gradient-bg text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition duration-300">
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
      <a href="{{ route('chambres') }}" class="text-xl font-medium text-gray-700">Chambres</a>
      <a href="{{ route('galerie') }}" class="text-xl font-medium text-gray-700">Galerie</a>
      <a href="{{ route('services') }}" class="text-xl font-medium text-gray-700">Services</a>
      <a href="{{ route('contact') }}" class="text-xl font-medium text-gray-700">Contact</a>
    </div>
    <div class="mt-auto pt-8 border-t">
      <a href="{{ route('chambres') }}" class="block w-full gradient-bg text-white py-3 rounded-lg font-semibold text-center">
        Réserver maintenant
      </a>
    </div>
  </div>

  <main class="pt-20">
    <!-- Hero Section -->
    <section class="relative h-[70vh] flex items-center justify-center">
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1920');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
      </div>
      <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">
          Événements & <span class="gradient-text">Conférences</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
          Des espaces prestigieux pour vos événements professionnels et privés
        </p>
        <a href="#contact" class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition duration-300">
          <i class="fas fa-envelope mr-2"></i>Demander un devis
        </a>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Votre Partenaire Événementiel</h2>
          <p class="text-xl text-gray-600 leading-relaxed mb-8">
            L'hôtel Ada Cristal met à votre disposition des espaces modulables et équipés de technologies de pointe 
            pour accueillir tous vos événements professionnels : séminaires, conférences, réunions d'affaires, 
            lancements de produits, ainsi que vos événements privés : mariages, anniversaires, galas.
          </p>
          <div class="grid md:grid-cols-4 gap-8 mt-12">
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">10-500</h3>
              <p class="text-gray-600">Personnes</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-door-open text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">5 Salles</h3>
              <p class="text-gray-600">Modulables</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-wifi text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Équipement</h3>
              <p class="text-gray-600">High-tech</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-utensils text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Restauration</h3>
              <p class="text-gray-600">Sur mesure</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Salles de Conférence -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Nos Salles</h2>
          <p class="text-xl text-gray-600">Des espaces adaptés à tous vos besoins</p>
        </div>

        @if($salles && $salles->count() > 0)
          <div class="grid lg:grid-cols-2 gap-12 max-w-7xl mx-auto">
            @foreach($salles as $salle)
              <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
                @if($salle->photos && $salle->photos->count() > 0)
                  <div class="h-80 bg-cover bg-center" style="background-image: url('{{ url('storage/' . $salle->photos->first()->url) }}');"></div>
                @else
                  <div class="h-80 bg-gradient-to-br from-blue-400 to-purple-500"></div>
                @endif
                <div class="p-8">
                  <h3 class="text-3xl font-serif font-bold mb-4">{{ $salle->nom }}</h3>
                  <p class="text-gray-600 mb-6">{{ $salle->description }}</p>
                  
                  <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center">
                      <i class="fas fa-users text-blue-600 mr-3"></i>
                      <span><strong>Capacité:</strong> {{ $salle->capacite }} pers.</span>
                    </div>
                    <div class="flex items-center">
                      <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                      <span><strong>Surface:</strong> {{ $salle->taille }}m²</span>
                    </div>
                  </div>

                  @if($salle->disponibilite)
                    <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                      <i class="fas fa-check-circle mr-2"></i>Disponible
                    </span>
                  @else
                    <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-semibold">
                      <i class="fas fa-times-circle mr-2"></i>Réservée
                    </span>
                  @endif

                  @if($salle->prix)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                      <div class="flex justify-between items-center">
                        <span class="text-gray-600">À partir de</span>
                        <span class="text-3xl font-bold gradient-text">{{ number_format($salle->prix, 0, ',', ' ') }} FCFA/jour</span>
                      </div>
                    </div>
                  @endif

                  <div class="flex gap-3 mt-6">
                    <a href="{{ route('evenements.salle.show', $salle->id) }}" class="flex-1 text-center border-2 border-purple-600 text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-purple-50 transition duration-300">
                      Voir détails
                    </a>
                    <a href="{{ route('evenements.salle.show', $salle->id) }}" class="flex-1 text-center gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition duration-300">
                      Demander un devis
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <!-- Salles statiques -->
          <div class="grid lg:grid-cols-2 gap-12 max-w-7xl mx-auto">
            <!-- Grande Salle de Bal -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1519167758481-83f29da8c2d6?w=1200');"></div>
              <div class="p-8">
                <h3 class="text-3xl font-serif font-bold mb-4">Grande Salle de Bal</h3>
                <p class="text-gray-600 mb-6">
                  Notre espace le plus prestigieux, parfait pour les grands événements, galas, mariages et conférences plénières.
                </p>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div class="flex items-center">
                    <i class="fas fa-users text-blue-600 mr-3"></i>
                    <span><strong>Capacité:</strong> 500 pers.</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                    <span><strong>Surface:</strong> 600m²</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-arrows-alt-h text-blue-600 mr-3"></i>
                    <span><strong>Hauteur:</strong> 5m</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-lightbulb text-blue-600 mr-3"></i>
                    <span><strong>Lumière:</strong> Naturelle</span>
                  </div>
                </div>

                <div class="space-y-2 mb-6">
                  <h4 class="font-bold">Équipements inclus:</h4>
                  <ul class="text-gray-600 space-y-1">
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Système audio professionnel</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Vidéoprojecteur 4K</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Écran LED géant</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Éclairage scénique modulable</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Wi-Fi haut débit</li>
                  </ul>
                </div>

                <div class="pt-6 border-t border-gray-200">
                  <div class="flex justify-between items-center">
                    <span class="text-gray-600">À partir de</span>
                    <span class="text-3xl font-bold gradient-text">2 500€/jour</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Salle de Conférence Executive -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1517502884422-41eaead166d4?w=1200');"></div>
              <div class="p-8">
                <h3 class="text-3xl font-serif font-bold mb-4">Salle Executive</h3>
                <p class="text-gray-600 mb-6">
                  Espace moderne et équipé pour vos séminaires, conférences et réunions stratégiques.
                </p>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div class="flex items-center">
                    <i class="fas fa-users text-blue-600 mr-3"></i>
                    <span><strong>Capacité:</strong> 200 pers.</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                    <span><strong>Surface:</strong> 250m²</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-arrows-alt-h text-blue-600 mr-3"></i>
                    <span><strong>Hauteur:</strong> 3.5m</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-lightbulb text-blue-600 mr-3"></i>
                    <span><strong>Lumière:</strong> Naturelle</span>
                  </div>
                </div>

                <div class="space-y-2 mb-6">
                  <h4 class="font-bold">Équipements inclus:</h4>
                  <ul class="text-gray-600 space-y-1">
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Système de visioconférence HD</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Double écran LED</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Table de conférence modulable</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Sonorisation complète</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Wi-Fi dédié</li>
                  </ul>
                </div>

                <div class="pt-6 border-t border-gray-200">
                  <div class="flex justify-between items-center">
                    <span class="text-gray-600">À partir de</span>
                    <span class="text-3xl font-bold gradient-text">1 200€/jour</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Salons Privés -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200');"></div>
              <div class="p-8">
                <h3 class="text-3xl font-serif font-bold mb-4">Salons Privés</h3>
                <p class="text-gray-600 mb-6">
                  Espaces intimistes pour réunions de direction, entretiens clients ou ateliers en petit comité.
                </p>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div class="flex items-center">
                    <i class="fas fa-users text-blue-600 mr-3"></i>
                    <span><strong>Capacité:</strong> 10-30 pers.</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                    <span><strong>Surface:</strong> 40-80m²</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-door-open text-blue-600 mr-3"></i>
                    <span><strong>Salles:</strong> 3 disponibles</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-layer-group text-blue-600 mr-3"></i>
                    <span><strong>Modulable:</strong> Oui</span>
                  </div>
                </div>

                <div class="space-y-2 mb-6">
                  <h4 class="font-bold">Équipements inclus:</h4>
                  <ul class="text-gray-600 space-y-1">
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Écran TV 75"</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Système de vidéoconférence</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Paperboard et fournitures</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Machine à café</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Wi-Fi sécurisé</li>
                  </ul>
                </div>

                <div class="pt-6 border-t border-gray-200">
                  <div class="flex justify-between items-center">
                    <span class="text-gray-600">À partir de</span>
                    <span class="text-3xl font-bold gradient-text">400€/jour</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Terrasse Panoramique -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1540553016722-983e48a2cd10?w=1200');"></div>
              <div class="p-8">
                <h3 class="text-3xl font-serif font-bold mb-4">Terrasse Panoramique</h3>
                <p class="text-gray-600 mb-6">
                  Espace extérieur exceptionnel avec vue imprenable, idéal pour cocktails et événements en plein air.
                </p>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div class="flex items-center">
                    <i class="fas fa-users text-blue-600 mr-3"></i>
                    <span><strong>Capacité:</strong> 150 pers.</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                    <span><strong>Surface:</strong> 200m²</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-sun text-blue-600 mr-3"></i>
                    <span><strong>Type:</strong> Extérieur</span>
                  </div>
                  <div class="flex items-center">
                    <i class="fas fa-umbrella-beach text-blue-600 mr-3"></i>
                    <span><strong>Couverture:</strong> Modulable</span>
                  </div>
                </div>

                <div class="space-y-2 mb-6">
                  <h4 class="font-bold">Équipements inclus:</h4>
                  <ul class="text-gray-600 space-y-1">
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Système audio extérieur</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Éclairage ambiance</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Mobilier lounge</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Chauffages d'appoint</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i>Tente de réception en option</li>
                  </ul>
                </div>

                <div class="pt-6 border-t border-gray-200">
                  <div class="flex justify-between items-center">
                    <span class="text-gray-600">À partir de</span>
                    <span class="text-3xl font-bold gradient-text">900€/jour</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- Configurations -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Configurations Possibles</h2>
          <p class="text-xl text-gray-600">Nos salles s'adaptent à votre événement</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-theater-masks text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Théâtre</h3>
            <p class="text-gray-600">Rangées de sièges face à la scène pour présentations et conférences</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-chalkboard-teacher text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Classe</h3>
            <p class="text-gray-600">Tables et chaises en rangées pour formations et ateliers</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-th text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">En U</h3>
            <p class="text-gray-600">Disposition favorisant les échanges et la collaboration</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-circle text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Cabaret</h3>
            <p class="text-gray-600">Tables rondes pour événements conviviaux et networking</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-square text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Carré</h3>
            <p class="text-gray-600">Table unique pour réunions de direction et comités restreints</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-wine-glass-alt text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Cocktail</h3>
            <p class="text-gray-600">Disposition libre avec tables hautes pour événements networking</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-utensils text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Banquet</h3>
            <p class="text-gray-600">Tables rondes avec service à table pour galas et mariages</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <i class="fas fa-users text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-bold mb-3">Groupes</h3>
            <p class="text-gray-600">Îlots de travail pour ateliers collaboratifs</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services & Options -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Services Inclus</h2>
          <p class="text-xl text-gray-600">Tout pour la réussite de votre événement</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-16">
          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <i class="fas fa-concierge-bell text-4xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-4">Service Dédié</h3>
            <ul class="space-y-3 text-gray-600">
              <li><i class="fas fa-check text-green-600 mr-2"></i>Event manager attitré</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Équipe technique sur place</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Assistance avant/pendant/après</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Coordination fournisseurs</li>
            </ul>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <i class="fas fa-laptop text-4xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-4">Technologie</h3>
            <ul class="space-y-3 text-gray-600">
              <li><i class="fas fa-check text-green-600 mr-2"></i>Wi-Fi haut débit dédié</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Équipement audiovisuel</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Visioconférence HD</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Support technique</li>
            </ul>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <i class="fas fa-coffee text-4xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-4">Restauration</h3>
            <ul class="space-y-3 text-gray-600">
              <li><i class="fas fa-check text-green-600 mr-2"></i>Pauses café personnalisées</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Déjeuners et dîners sur mesure</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Cocktails et buffets</li>
              <li><i class="fas fa-check text-green-600 mr-2"></i>Service traiteur premium</li>
            </ul>
          </div>
        </div>

        <!-- Options supplémentaires -->
        <div class="max-w-4xl mx-auto">
          <h3 class="text-3xl font-serif font-bold mb-8 text-center">Options Supplémentaires</h3>
          <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-camera text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Photographie & Vidéo</h4>
                <p class="text-gray-600">Captation professionnelle de votre événement</p>
              </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-flower text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Décoration Florale</h4>
                <p class="text-gray-600">Arrangements personnalisés par notre fleuriste</p>
              </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-music text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Animation Musicale</h4>
                <p class="text-gray-600">DJ, orchestre ou musiciens selon vos souhaits</p>
              </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-car text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Service Navette</h4>
                <p class="text-gray-600">Transport pour vos invités depuis l'aéroport</p>
              </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-bed text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Hébergement Groupe</h4>
                <p class="text-gray-600">Tarifs préférentiels pour vos participants</p>
              </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
              <i class="fas fa-gift text-purple-600 text-2xl mr-4 mt-1"></i>
              <div>
                <h4 class="font-bold mb-2">Welcome Pack</h4>
                <p class="text-gray-600">Cadeaux personnalisés pour vos invités</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Types d'Événements -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Types d'Événements</h2>
          <p class="text-xl text-gray-600">Nous organisons tous vos événements</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-briefcase text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Séminaires</h3>
            <p class="text-gray-600">Journées d'étude et formations professionnelles dans un cadre propice à la concentration</p>
          </div>

          <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-users-cog text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Conférences</h3>
            <p class="text-gray-600">Événements corporate pour présenter vos innovations et stratégies</p>
          </div>

          <div class="bg-gradient-to-br from-pink-50 to-blue-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-handshake text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Réunions d'Affaires</h3>
            <p class="text-gray-600">Espaces confidentiels pour vos négociations et comités stratégiques</p>
          </div>

          <div class="bg-gradient-to-br from-blue-50 to-pink-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-rocket text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Lancements Produits</h3>
            <p class="text-gray-600">Événements spectaculaires pour marquer les esprits</p>
          </div>

          <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-heart text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Mariages</h3>
            <p class="text-gray-600">Célébrez le plus beau jour de votre vie dans un cadre exceptionnel</p>
          </div>

          <div class="bg-gradient-to-br from-pink-50 to-purple-50 p-8 rounded-2xl shadow-lg hover-lift">
            <i class="fas fa-birthday-cake text-5xl text-purple-600 mb-4"></i>
            <h3 class="text-2xl font-bold mb-3">Événements Privés</h3>
            <p class="text-gray-600">Anniversaires, galas et célébrations sur mesure</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Form -->
    <section id="contact" class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold mb-4">Demander un Devis</h2>
            <p class="text-xl text-gray-600">
              Partagez-nous votre projet et nous vous proposerons une solution sur mesure
            </p>
          </div>

          <form class="bg-white p-8 md:p-12 rounded-2xl shadow-2xl">
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Nom de l'entreprise *</label>
                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Secteur d'activité</label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Contact (Nom & Prénom) *</label>
                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Fonction</label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Téléphone *</label>
                <input type="tel" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Type d'événement *</label>
              <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Sélectionnez</option>
                <option value="seminaire">Séminaire</option>
                <option value="conference">Conférence</option>
                <option value="reunion">Réunion d'affaires</option>
                <option value="lancement">Lancement produit</option>
                <option value="mariage">Mariage</option>
                <option value="anniversaire">Anniversaire</option>
                <option value="gala">Gala / Soirée</option>
                <option value="autre">Autre</option>
              </select>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Date souhaitée *</label>
                <input type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Durée</label>
                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <option value="">Sélectionnez</option>
                  <option value="demi-journee">Demi-journée</option>
                  <option value="journee">Journée complète</option>
                  <option value="2-jours">2 jours</option>
                  <option value="3-jours">3+ jours</option>
                </select>
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Nombre de participants *</label>
                <input type="number" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Services souhaités</label>
              <div class="grid md:grid-cols-2 gap-4">
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Restauration</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Hébergement</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Équipement audiovisuel</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Décoration</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Animation</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox" class="mr-3 w-5 h-5 text-blue-600">
                  <span>Transport</span>
                </label>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Description de votre projet *</label>
              <textarea rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Décrivez-nous votre événement, vos attentes et besoins spécifiques..."></textarea>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Budget estimatif</label>
              <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Sélectionnez</option>
                <option value="<5000">Moins de 5 000€</option>
                <option value="5000-10000">5 000€ - 10 000€</option>
                <option value="10000-20000">10 000€ - 20 000€</option>
                <option value="20000-50000">20 000€ - 50 000€</option>
                <option value=">50000">Plus de 50 000€</option>
              </select>
            </div>

            <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
              <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
            </button>

            <p class="text-sm text-gray-500 text-center mt-4">
              Notre équipe vous répondra sous 24h avec une proposition détaillée
            </p>
          </form>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Besoin d'Aide pour Organiser ?</h2>
          <p class="text-xl opacity-90 mb-8">
            Nos experts événementiels sont à votre disposition
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:{{\App\Models\SiteSetting::get('telephone_1')}}" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-phone mr-2"></i>{{ \App\Models\SiteSetting::get('telephone_1') ?? '+12 365 5233' }}
            </a>
            <a href="mailto:{{\App\Models\SiteSetting::get('email_1')}}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-envelope mr-2"></i>Email
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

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
            <li><a href="{{ route('evenements') }}" class="text-gray-400 hover:text-white transition">Événements</a></li>
            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Piscine</a></li>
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
  </script>
</body>
</html>
