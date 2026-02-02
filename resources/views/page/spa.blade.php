<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Spa & Bien-être - Ada Cristal</title>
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

    .treatment-card {
      position: relative;
      overflow: hidden;
    }
    
    .treatment-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(102,126,234,0.9) 0%, rgba(118,75,162,0.9) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .treatment-card:hover::after {
      opacity: 1;
    }
    
    .treatment-card .content {
      position: relative;
      z-index: 10;
    }
  </style>
</head>
<body class="text-gray-800">
  <!-- Header -->
  <header class="fixed w-full z-50 transition-all duration-300 bg-white shadow-md" id="navbar">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <!-- Logo -->
        <a href="/" class="flex items-center space-x-3">
          <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
        </a>
        
        <!-- Desktop menu -->
        <div class="hidden lg:flex items-center space-x-8">
          <a href="{{ route('home') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Accueil</a>
          <a href="{{ route('about') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">À propos</a>
          <a href="{{ route('chambres') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Chambres</a>
          <a href="{{ route('galerie') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Galerie</a>
          <a href="{{ route('services') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Services</a>
          <a href="{{ route('contact') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Contact</a>
        </div>
        
        <!-- CTA & Mobile menu button -->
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
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1920');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
      </div>
      <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">
          Spa & <span class="gradient-text">Bien-être</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
          Un sanctuaire de détente et de régénération pour votre corps et votre esprit
        </p>
        <a href="#reservation" class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition duration-300">
          <i class="fas fa-calendar-check mr-2"></i>Réserver un soin
        </a>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Votre Havre de Paix</h2>
          <p class="text-xl text-gray-600 leading-relaxed mb-8">
            Notre spa de 1200m² vous invite à un voyage sensoriel unique. Dans un cadre élégant et apaisant, 
            nos thérapeutes experts vous proposent une gamme complète de soins signature combinant techniques 
            traditionnelles et innovations modernes pour une expérience de bien-être absolue.
          </p>
          <div class="grid md:grid-cols-4 gap-8 mt-12">
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-spa text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">10+ Soins</h3>
              <p class="text-gray-600">Massages & traitements</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-hands text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">6 Cabines</h3>
              <p class="text-gray-600">Dont 2 doubles</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-water text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Espace Aquatique</h3>
              <p class="text-gray-600">Hammam, sauna, jacuzzi</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-md text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">8 Thérapeutes</h3>
              <p class="text-gray-600">Experts certifiés</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Treatments Categories -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Nos Soins</h2>
          <p class="text-xl text-gray-600">Des expériences sur-mesure pour votre bien-être</p>
        </div>

        <!-- Massages -->
        <div class="mb-20">
          <h3 class="text-3xl font-serif font-bold mb-8 text-center">Massages</h3>
          <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1519824145371-296894a0daa9?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage Suédois</h4>
                <p class="text-gray-600 mb-4">Massage classique relaxant qui soulage les tensions musculaires et améliore la circulation.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">85€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage aux Pierres Chaudes</h4>
                <p class="text-gray-600 mb-4">Relaxation profonde grâce à la chaleur des pierres volcaniques.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">90 min</span>
                  <span class="text-2xl font-bold gradient-text">120€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1600334129128-685c5582fd35?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage Thaïlandais</h4>
                <p class="text-gray-600 mb-4">Technique traditionnelle combinant étirements et pressions pour libérer les énergies.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">90 min</span>
                  <span class="text-2xl font-bold gradient-text">110€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage Aromathérapie</h4>
                <p class="text-gray-600 mb-4">Massage aux huiles essentielles personnalisées selon vos besoins.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">75 min</span>
                  <span class="text-2xl font-bold gradient-text">95€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage Deep Tissue</h4>
                <p class="text-gray-600 mb-4">Massage en profondeur pour éliminer les tensions chroniques.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">100€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift treatment-card">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1591343395902-bfe0556e7d6e?w=800');"></div>
              <div class="p-8 content">
                <h4 class="text-2xl font-serif font-bold mb-3">Massage en Duo</h4>
                <p class="text-gray-600 mb-4">Partagez un moment de relaxation à deux dans notre cabine double.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">170€</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Soins du Visage -->
        <div class="mb-20">
          <h3 class="text-3xl font-serif font-bold mb-8 text-center">Soins du Visage</h3>
          <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Soin Éclat & Hydratation</h4>
                <p class="text-gray-600 mb-4">Soin revigorant pour une peau lumineuse et hydratée en profondeur.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">90€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Soin Anti-âge Premium</h4>
                <p class="text-gray-600 mb-4">Traitement avancé pour réduire les rides et raffermir la peau.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">75 min</span>
                  <span class="text-2xl font-bold gradient-text">130€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Soin Purifiant</h4>
                <p class="text-gray-600 mb-4">Nettoyage en profondeur pour les peaux mixtes à grasses.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">80€</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Soins du Corps -->
        <div>
          <h3 class="text-3xl font-serif font-bold mb-8 text-center">Soins du Corps</h3>
          <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1559599238-8f8795e92f08?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Gommage Corps</h4>
                <p class="text-gray-600 mb-4">Exfoliation douce pour une peau soyeuse et régénérée.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">45 min</span>
                  <span class="text-2xl font-bold gradient-text">70€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1610186594416-2c7c0131e35d?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Enveloppement</h4>
                <p class="text-gray-600 mb-4">Soin détoxifiant et nourrissant pour le corps entier.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">60 min</span>
                  <span class="text-2xl font-bold gradient-text">95€</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
              <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800');"></div>
              <div class="p-8">
                <h4 class="text-2xl font-serif font-bold mb-3">Rituel Complet</h4>
                <p class="text-gray-600 mb-4">Gommage + enveloppement + massage pour une expérience totale.</p>
                <div class="flex justify-between items-center">
                  <span class="text-gray-500">150 min</span>
                  <span class="text-2xl font-bold gradient-text">200€</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Spa Packages -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Forfaits Spa</h2>
          <p class="text-xl text-gray-600">Des packages conçus pour une expérience complète</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl shadow-xl p-8 hover-lift border-2 border-transparent hover:border-purple-400 transition">
            <div class="text-center mb-6">
              <i class="fas fa-gem text-5xl text-purple-600 mb-4"></i>
              <h3 class="text-3xl font-serif font-bold mb-2">Escapade Détente</h3>
              <p class="text-gray-600">Demi-journée</p>
            </div>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Accès espace aquatique (3h)</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Massage 60 min au choix</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Thé et collation santé</span>
              </li>
            </ul>
            <div class="text-center">
              <div class="text-4xl font-bold gradient-text mb-4">145€</div>
              <a href="#reservation" class="block gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Réserver
              </a>
            </div>
          </div>

          <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl shadow-xl p-8 hover-lift border-4 border-purple-600 transform scale-105">
            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
              <span class="bg-purple-600 text-white px-6 py-2 rounded-full font-bold text-sm">POPULAIRE</span>
            </div>
            <div class="text-center mb-6 mt-4">
              <i class="fas fa-crown text-5xl text-purple-600 mb-4"></i>
              <h3 class="text-3xl font-serif font-bold mb-2">Journée Royale</h3>
              <p class="text-gray-600">Journée complète</p>
            </div>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Accès illimité espace aquatique</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Soin du visage 60 min</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Massage 90 min au choix</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Déjeuner gastronomique</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Manucure ou pédicure</span>
              </li>
            </ul>
            <div class="text-center">
              <div class="text-4xl font-bold gradient-text mb-4">295€</div>
              <a href="#reservation" class="block gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Réserver
              </a>
            </div>
          </div>

          <div class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-2xl shadow-xl p-8 hover-lift border-2 border-transparent hover:border-purple-400 transition">
            <div class="text-center mb-6">
              <i class="fas fa-heart text-5xl text-purple-600 mb-4"></i>
              <h3 class="text-3xl font-serif font-bold mb-2">Romance à Deux</h3>
              <p class="text-gray-600">Pour 2 personnes</p>
            </div>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Accès privé espace aquatique (2h)</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Massage en duo 60 min</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Champagne et fruits frais</span>
              </li>
              <li class="flex items-start">
                <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                <span>Peignoirs et chaussons</span>
              </li>
            </ul>
            <div class="text-center">
              <div class="text-4xl font-bold gradient-text mb-4">340€</div>
              <a href="#reservation" class="block gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Réserver
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Facilities -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Nos Installations</h2>
          <p class="text-xl text-gray-600">Un espace aquatique complet pour votre bien-être</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-hot-tub text-3xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Jacuzzi</h3>
            <p class="text-gray-600">Bain bouillonnant à jets pour la relaxation musculaire</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-fire text-3xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Sauna</h3>
            <p class="text-gray-600">Chaleur sèche pour éliminer les toxines et purifier la peau</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-cloud text-3xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Hammam</h3>
            <p class="text-gray-600">Bain de vapeur pour une relaxation profonde</p>
          </div>

          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-snowflake text-3xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Douche Froide</h3>
            <p class="text-gray-600">Stimulation tonifiante après la chaleur</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Horaires & Infos -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
          <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-clock text-blue-600 mr-3"></i>
                Horaires d'Ouverture
              </h3>
              <div class="space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                  <span class="font-semibold">Lundi - Vendredi</span>
                  <span class="text-gray-600">9h00 - 21h00</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                  <span class="font-semibold">Samedi - Dimanche</span>
                  <span class="text-gray-600">9h00 - 22h00</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="font-semibold">Jours fériés</span>
                  <span class="text-gray-600">10h00 - 20h00</span>
                </div>
              </div>
              <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-900">
                  <i class="fas fa-info-circle mr-2"></i>
                  Réservation obligatoire pour tous les soins
                </p>
              </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                Recommandations
              </h3>
              <ul class="space-y-4">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Arriver 15 min avant votre rendez-vous</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Peignoirs et chaussons fournis</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Casiers sécurisés disponibles</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Produits de beauté disponibles</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Espace détente avec boissons</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Accès Wi-Fi gratuit</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Reservation Form -->
    <section id="reservation" class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold mb-4">Réserver un Soin</h2>
            <p class="text-xl text-gray-600">
              Offrez-vous un moment de détente absolue
            </p>
          </div>

          <form class="bg-white p-8 md:p-12 rounded-2xl shadow-2xl">
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Nom *</label>
                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Prénom *</label>
                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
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
              <label class="block text-gray-700 font-semibold mb-2">Type de soin *</label>
              <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Choisir un soin</option>
                <optgroup label="Massages">
                  <option value="massage-suedois">Massage Suédois - 85€</option>
                  <option value="massage-pierres">Massage Pierres Chaudes - 120€</option>
                  <option value="massage-thai">Massage Thaïlandais - 110€</option>
                  <option value="massage-aroma">Massage Aromathérapie - 95€</option>
                  <option value="massage-deep">Massage Deep Tissue - 100€</option>
                  <option value="massage-duo">Massage en Duo - 170€</option>
                </optgroup>
                <optgroup label="Soins du Visage">
                  <option value="soin-eclat">Soin Éclat & Hydratation - 90€</option>
                  <option value="soin-antiage">Soin Anti-âge Premium - 130€</option>
                  <option value="soin-purifiant">Soin Purifiant - 80€</option>
                </optgroup>
                <optgroup label="Soins du Corps">
                  <option value="gommage">Gommage Corps - 70€</option>
                  <option value="enveloppement">Enveloppement - 95€</option>
                  <option value="rituel">Rituel Complet - 200€</option>
                </optgroup>
                <optgroup label="Forfaits">
                  <option value="escapade">Escapade Détente - 145€</option>
                  <option value="journee">Journée Royale - 295€</option>
                  <option value="romance">Romance à Deux - 340€</option>
                </optgroup>
              </select>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Date souhaitée *</label>
                <input type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Heure souhaitée *</label>
                <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <option value="">Choisir</option>
                  <option value="09:00">09h00</option>
                  <option value="10:00">10h00</option>
                  <option value="11:00">11h00</option>
                  <option value="12:00">12h00</option>
                  <option value="13:00">13h00</option>
                  <option value="14:00">14h00</option>
                  <option value="15:00">15h00</option>
                  <option value="16:00">16h00</option>
                  <option value="17:00">17h00</option>
                  <option value="18:00">18h00</option>
                  <option value="19:00">19h00</option>
                  <option value="20:00">20h00</option>
                </select>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Informations complémentaires</label>
              <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Allergies, problèmes de santé, préférences particulières..."></textarea>
            </div>

            <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
              <i class="fas fa-calendar-check mr-2"></i>Confirmer la réservation
            </button>

            <p class="text-sm text-gray-500 text-center mt-4">
              Notre équipe vous contactera pour confirmer votre rendez-vous
            </p>
          </form>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Offrez un Moment de Bien-être</h2>
          <p class="text-xl opacity-90 mb-8">
            Nos cartes cadeaux sont le présent parfait pour vos proches
          </p>
          <a href="{{ route('contact') }}" class="inline-block bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition">
            <i class="fas fa-gift mr-2"></i>Acheter une carte cadeau
          </a>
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
            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Piscine</a></li>
            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Événements</a></li>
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
