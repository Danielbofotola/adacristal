<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Piscine & Fitness - Ada Cristal</title>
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
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?w=1920');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
      </div>
      <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">
          Piscine & <span class="gradient-text">Fitness</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
          Détente aquatique et entraînement dans des installations premium
        </p>
        <a href="#acces" class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition duration-300">
          <i class="fas fa-swimming-pool mr-2"></i>Découvrir nos installations
        </a>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Bien-être Aquatique & Sportif</h2>
          <p class="text-xl text-gray-600 leading-relaxed mb-8">
            Profitez de nos installations aquatiques et sportives de qualité supérieure. Notre piscine intérieure chauffée 
            et notre salle de fitness ultramoderne sont accessibles 24h/24 pour nos résidents, offrant un espace de détente 
            et d'entraînement dans un cadre privilégié.
          </p>
          <div class="grid md:grid-cols-4 gap-8 mt-12">
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-swimming-pool text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Piscine 25m</h3>
              <p class="text-gray-600">Chauffée à 28°C</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-dumbbell text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Fitness 200m²</h3>
              <p class="text-gray-600">Équipé dernière génération</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-clock text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">24h/24</h3>
              <p class="text-gray-600">Accès illimité résidents</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-graduate text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Coachs Pro</h3>
              <p class="text-gray-600">Disponibles sur RDV</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Piscine Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-serif font-bold mb-4">Piscine Intérieure</h2>
            <p class="text-xl text-gray-600">Un havre de paix aquatique</p>
          </div>

          <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
            <div>
              @if($piscine && $piscine->photos && $piscine->photos->count() > 0)
                <img src="{{ url('storage/' . $piscine->photos->first()->url) }}" alt="Piscine" class="rounded-2xl shadow-2xl">
              @else
                <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?w=1200" alt="Piscine" class="rounded-2xl shadow-2xl">
              @endif
            </div>
            <div>
              <h3 class="text-3xl font-serif font-bold mb-6">Caractéristiques</h3>
              <div class="space-y-4">
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Dimensions:</strong> 25m x 12m
                  </div>
                </div>
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Température:</strong> Eau chauffée à 28°C toute l'année
                  </div>
                </div>
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Profondeur:</strong> 1,20m à 2,50m (couloir de nage)
                  </div>
                </div>
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Traitement:</strong> Ozone & UV pour eau cristalline
                  </div>
                </div>
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Lumière:</strong> Baies vitrées avec vue panoramique
                  </div>
                </div>
                <div class="flex items-start">
                  <i class="fas fa-check-circle text-green-600 text-xl mr-4 mt-1"></i>
                  <div>
                    <strong>Équipements:</strong> Transats, serviettes fournies
                  </div>
                </div>
              </div>

              <div class="mt-8 p-6 bg-blue-50 rounded-xl">
                <h4 class="font-bold text-lg mb-3">Cours de natation disponibles</h4>
                <p class="text-gray-600">
                  Notre maître-nageur propose des cours particuliers et collectifs pour tous niveaux. 
                  Idéal pour perfectionner votre technique ou apprendre à nager.
                </p>
                <a href="{{ route('contact') }}" class="inline-block mt-4 text-blue-600 font-semibold hover:text-blue-700 transition">
                  Réserver un cours <i class="fas fa-arrow-right ml-2"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Activités Aquatiques -->
          <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg hover-lift text-center">
              <i class="fas fa-swimmer text-5xl text-blue-600 mb-4"></i>
              <h3 class="text-2xl font-bold mb-3">Nage Libre</h3>
              <p class="text-gray-600">
                Nagez à votre rythme dans notre bassin olympique avec couloirs dédiés
              </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg hover-lift text-center">
              <i class="fas fa-water text-5xl text-blue-600 mb-4"></i>
              <h3 class="text-2xl font-bold mb-3">Aquagym</h3>
              <p class="text-gray-600">
                Sessions d'aquagym collectives tous les matins pour un réveil tonique
              </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg hover-lift text-center">
              <i class="fas fa-child text-5xl text-blue-600 mb-4"></i>
              <h3 class="text-2xl font-bold mb-3">Espace Enfants</h3>
              <p class="text-gray-600">
                Pataugeoire sécurisée avec jeux aquatiques pour les plus jeunes
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Fitness Center -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-serif font-bold mb-4">Salle de Fitness</h2>
            <p class="text-xl text-gray-600">Équipements de dernière génération</p>
          </div>

          <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
            <div class="order-2 lg:order-1">
              <h3 class="text-3xl font-serif font-bold mb-6">Espace Cardio</h3>
              <p class="text-gray-600 mb-6 leading-relaxed">
                Notre salle de fitness de 200m² est équipée des dernières machines Technogym. 
                Entraînez-vous avec vue sur la ville dans un environnement climatisé et motivant.
              </p>
              
              <div class="space-y-4 mb-8">
                <div class="flex items-center">
                  <i class="fas fa-running text-purple-600 text-xl mr-4"></i>
                  <span>10 tapis de course dernière génération</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-bicycle text-purple-600 text-xl mr-4"></i>
                  <span>8 vélos spinning & elliptiques</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-stairs text-purple-600 text-xl mr-4"></i>
                  <span>4 rameurs & steppers</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-tv text-purple-600 text-xl mr-4"></i>
                  <span>Écrans individuels avec programmes variés</span>
                </div>
              </div>

              <h3 class="text-3xl font-serif font-bold mb-6 mt-12">Espace Musculation</h3>
              <div class="space-y-4">
                <div class="flex items-center">
                  <i class="fas fa-dumbbell text-purple-600 text-xl mr-4"></i>
                  <span>Poids libres complets (1kg à 50kg)</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-weight text-purple-600 text-xl mr-4"></i>
                  <span>Machines guidées tous groupes musculaires</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-grip-lines text-purple-600 text-xl mr-4"></i>
                  <span>Bancs de musculation réglables</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-tools text-purple-600 text-xl mr-4"></i>
                  <span>Accessoires: Kettlebells, TRX, élastiques</span>
                </div>
              </div>
            </div>
            <div class="order-1 lg:order-2">
              <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1200" alt="Fitness" class="rounded-2xl shadow-2xl mb-6">
              <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1200" alt="Fitness" class="rounded-2xl shadow-2xl">
            </div>
          </div>

          <!-- Cours Collectifs -->
          <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-12 mb-12">
            <h3 class="text-3xl font-serif font-bold mb-8 text-center">Cours Collectifs</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
              <div class="bg-white p-6 rounded-xl text-center">
                <i class="fas fa-heart-pulse text-3xl text-red-600 mb-3"></i>
                <h4 class="font-bold mb-2">Yoga</h4>
                <p class="text-sm text-gray-600">Lun & Jeu - 7h</p>
              </div>
              <div class="bg-white p-6 rounded-xl text-center">
                <i class="fas fa-fire text-3xl text-orange-600 mb-3"></i>
                <h4 class="font-bold mb-2">HIIT</h4>
                <p class="text-sm text-gray-600">Mar & Ven - 18h</p>
              </div>
              <div class="bg-white p-6 rounded-xl text-center">
                <i class="fas fa-person-walking text-3xl text-green-600 mb-3"></i>
                <h4 class="font-bold mb-2">Pilates</h4>
                <p class="text-sm text-gray-600">Mer & Sam - 10h</p>
              </div>
              <div class="bg-white p-6 rounded-xl text-center">
                <i class="fas fa-music text-3xl text-purple-600 mb-3"></i>
                <h4 class="font-bold mb-2">Zumba</h4>
                <p class="text-sm text-gray-600">Ven - 19h</p>
              </div>
            </div>
            <p class="text-center mt-6 text-gray-600">
              Tous nos cours collectifs sont inclus pour les résidents
            </p>
          </div>

          <!-- Coaching Personnel -->
          <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <i class="fas fa-user-tie text-5xl text-purple-600 mb-6"></i>
              <h3 class="text-2xl font-serif font-bold mb-4">Coach Personnel</h3>
              <p class="text-gray-600 mb-6">
                Bénéficiez d'un accompagnement sur-mesure avec nos coachs sportifs certifiés. 
                Programme personnalisé adapté à vos objectifs et votre niveau.
              </p>
              <ul class="space-y-3 mb-6">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Bilan forme et objectifs</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Programme d'entraînement personnalisé</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Conseils nutritionnels</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Suivi régulier des progrès</span>
                </li>
              </ul>
              <div class="text-center pt-6 border-t">
                <div class="text-3xl font-bold gradient-text mb-3">80€/séance</div>
                <p class="text-sm text-gray-600">Forfait 10 séances : 700€</p>
              </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <i class="fas fa-apple-alt text-5xl text-purple-600 mb-6"></i>
              <h3 class="text-2xl font-serif font-bold mb-4">Nutrition & Bien-être</h3>
              <p class="text-gray-600 mb-6">
                Consultez notre nutritionniste diplômée pour un programme alimentaire adapté 
                à votre mode de vie et vos objectifs sportifs.
              </p>
              <ul class="space-y-3 mb-6">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Bilan nutritionnel complet</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Plan alimentaire personnalisé</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Recettes et menus adaptés</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Suivi mensuel</span>
                </li>
              </ul>
              <div class="text-center pt-6 border-t">
                <div class="text-3xl font-bold gradient-text mb-3">120€/consultation</div>
                <p class="text-sm text-gray-600">Forfait 3 mois : 300€</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Horaires & Accès -->
    <section id="acces" class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-serif font-bold mb-4">Horaires & Tarifs</h2>
            <p class="text-xl text-gray-600">Accès à nos installations</p>
          </div>

          <div class="grid md:grid-cols-2 gap-12 mb-12">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-clock text-blue-600 mr-3"></i>
                Horaires d'Ouverture
              </h3>
              <div class="space-y-4">
                <div>
                  <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                    <span class="font-semibold">Résidents</span>
                    <span class="text-gray-600">24h/24, 7j/7</span>
                  </div>
                  <p class="text-sm text-gray-500 mt-2">Accès par badge électronique</p>
                </div>
                
                <div class="pt-4">
                  <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                    <span class="font-semibold">Visiteurs Externes</span>
                    <span class="text-gray-600">6h - 22h</span>
                  </div>
                </div>
                
                <div class="pt-4">
                  <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                    <span class="font-semibold">Cours Collectifs</span>
                    <span class="text-gray-600">Voir planning</span>
                  </div>
                </div>
                
                <div class="pt-4">
                  <div class="flex justify-between items-center">
                    <span class="font-semibold">Coaching Personnel</span>
                    <span class="text-gray-600">Sur RDV</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-ticket-alt text-blue-600 mr-3"></i>
                Tarifs Non-Résidents
              </h3>
              <div class="space-y-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                  <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold">Pass Journée</span>
                    <span class="text-2xl font-bold gradient-text">45€</span>
                  </div>
                  <p class="text-sm text-gray-600">Accès piscine + fitness</p>
                </div>

                <div class="p-4 bg-gray-50 rounded-lg">
                  <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold">Abonnement Mensuel</span>
                    <span class="text-2xl font-bold gradient-text">120€</span>
                  </div>
                  <p class="text-sm text-gray-600">Accès illimité + 2 cours/mois</p>
                </div>

                <div class="p-4 bg-purple-50 rounded-lg border-2 border-purple-400">
                  <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold">Abonnement Annuel</span>
                    <span class="text-2xl font-bold gradient-text">990€</span>
                  </div>
                  <p class="text-sm text-gray-600">Accès illimité + cours collectifs inclus</p>
                  <span class="inline-block mt-2 bg-purple-600 text-white px-3 py-1 rounded-full text-xs font-bold">
                    3 mois offerts
                  </span>
                </div>
              </div>

              <p class="text-sm text-gray-500 mt-6 p-4 bg-blue-50 rounded-lg">
                <i class="fas fa-info-circle mr-2"></i>
                Résidents : accès gratuit et illimité inclus dans votre séjour
              </p>
            </div>
          </div>

          <!-- Règlement -->
          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <h3 class="text-2xl font-serif font-bold mb-6">Règlement Intérieur</h3>
            <div class="grid md:grid-cols-2 gap-6">
              <ul class="space-y-3">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Tenue de sport obligatoire en salle</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Maillot de bain obligatoire à la piscine</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Douche obligatoire avant la baignade</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Serviettes fournies</span>
                </li>
              </ul>
              <ul class="space-y-3">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Casiers sécurisés disponibles</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Vestiaires avec douches</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Bouteilles d'eau fournies</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Enfants -16 ans accompagnés</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Prêt à Vous Entraîner ?</h2>
          <p class="text-xl opacity-90 mb-8">
            Rejoignez-nous et profitez de nos installations exceptionnelles
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('chambres') }}" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-bed mr-2"></i>Réserver une chambre
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-ticket-alt mr-2"></i>Demander un pass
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
  </script>
</body>
</html>
