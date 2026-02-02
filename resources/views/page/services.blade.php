<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Services - Ada Cristal</title>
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
    
    .service-card {
      position: relative;
      overflow: hidden;
    }
    
    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s ease;
    }
    
    .service-card:hover::before {
      left: 100%;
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
          <a href="{{ route('services') }}" class="font-medium text-blue-900">Services</a>
          <a href="contact.html" class="font-medium text-gray-700 hover:text-purple-600 transition">Contact</a>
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
      <a href="{{ route('services') }}" class="text-xl font-medium text-blue-900">Services</a>
      <a href="contact.html" class="text-xl font-medium text-gray-700">Contact</a>
    </div>
    <div class="mt-auto pt-8 border-t">
      <a href="{{ route('chambres') }}" class="block w-full gradient-bg text-white py-3 rounded-lg font-semibold text-center">
        Réserver maintenant
      </a>
    </div>
  </div>

  <main class="pt-20">
    <!-- Hero Section -->
    <section class="relative py-20 md:py-32 bg-gradient-to-r from-blue-50 to-purple-50">
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-200 rounded-full opacity-20"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-200 rounded-full opacity-20"></div>
      </div>
      <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
          <h1 class="text-4xl md:text-6xl font-serif font-bold mb-6">
            Nos <span class="gradient-text">Services</span>
          </h1>
          <p class="text-xl text-gray-600 mb-8">
            Découvrez une gamme complète de services conçus pour rendre votre séjour inoubliable
          </p>
        </div>
      </div>
    </section>

    <!-- Services Overview -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Restaurant -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Restaurant" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-utensils text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Restaurant Gastronomique</h3>
              <p class="text-gray-600 mb-6">
                Savourez une cuisine raffinée préparée par notre chef étoilé. Une expérience culinaire exceptionnelle vous attend.
              </p>
              <a href="#restaurant" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Spa -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Spa" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-spa text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Spa & Bien-être</h3>
              <p class="text-gray-600 mb-6">
                Détendez-vous dans notre spa luxueux avec massages, soins du visage et traitements exclusifs.
              </p>
              <a href="#spa" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Piscine -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Piscine" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-swimming-pool text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Piscine & Fitness</h3>
              <p class="text-gray-600 mb-6">
                Profitez de notre piscine chauffée et de notre salle de fitness équipée avec du matériel haut de gamme.
              </p>
              <a href="#piscine" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Événements -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1519167758481-83f29da8c6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Événements" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-calendar-alt text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Salles d'Événements</h3>
              <p class="text-gray-600 mb-6">
                Organisez vos événements professionnels ou privés dans nos salles modernes et élégantes.
              </p>
              <a href="#evenements" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Conciergerie -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1563911302283-d2bc129e7570?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Conciergerie" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-concierge-bell text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Conciergerie 24/7</h3>
              <p class="text-gray-600 mb-6">
                Notre équipe de conciergerie est à votre disposition jour et nuit pour répondre à tous vos besoins.
              </p>
              <a href="#conciergerie" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Transport -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Transport" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-car text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Service de Transport</h3>
              <p class="text-gray-600 mb-6">
                Navette aéroport, location de voitures de luxe et chauffeur privé pour vos déplacements.
              </p>
              <a href="#transport" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Bar -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Bar" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-cocktail text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Bar & Lounge</h3>
              <p class="text-gray-600 mb-6">
                Détendez-vous dans notre bar élégant avec une sélection de cocktails signature et spiritueux premium.
              </p>
              <a href="{{ route('bar') }}" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Boîte de Nuit -->
          <div class="service-card bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1566737236500-c8ac43014a67?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                   alt="Boîte de Nuit" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-8">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-music text-2xl text-white"></i>
              </div>
              <h3 class="text-2xl font-serif font-bold mb-4">Boîte de Nuit</h3>
              <p class="text-gray-600 mb-6">
                Dansez toute la nuit dans notre nightclub moderne avec DJ internationaux et système son de pointe.
              </p>
              <a href="{{ route('boite-nuit') }}" class="text-blue-600 font-semibold hover:text-blue-700 transition">
                En savoir plus <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Restaurant Details -->
    <section class="py-20 bg-gray-50" id="restaurant">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full mb-6">
              <i class="fas fa-utensils mr-2"></i>Restaurant
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Restaurant Gastronomique</h2>
            <p class="text-lg text-gray-600 mb-6">
              Notre restaurant gastronomique vous propose une cuisine raffinée qui marie tradition et innovation. Notre chef étoilé Michelin crée des plats exceptionnels en utilisant uniquement des ingrédients frais et locaux de la plus haute qualité.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Cuisine raffinée</h4>
                  <p class="text-gray-600">Plats créatifs préparés par un chef étoilé Michelin</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Carte des vins exceptionnelle</h4>
                  <p class="text-gray-600">Plus de 300 références soigneusement sélectionnées</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Ambiance élégante</h4>
                  <p class="text-gray-600">Cadre raffiné et service impeccable</p>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <a href="{{ route('chambres') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Réserver une table
              </a>
              <span class="text-gray-600"><i class="far fa-clock mr-2"></i>Ouvert 7j/7 · 12h-14h30, 19h-22h30</span>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden shadow-lg">
              <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Restaurant" 
                   class="w-full h-64 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg mt-8">
              <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Plat" 
                   class="w-full h-64 object-cover">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Spa Details -->
    <section class="py-20" id="spa">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="order-2 lg:order-1 grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden shadow-lg">
              <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Spa" 
                   class="w-full h-64 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg mt-8">
              <img src="https://images.unsplash.com/photo-1596178060671-7a80dc8059ea?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Massage" 
                   class="w-full h-64 object-cover">
            </div>
          </div>
          <div class="order-1 lg:order-2">
            <div class="inline-block px-4 py-2 bg-purple-100 text-purple-800 rounded-full mb-6">
              <i class="fas fa-spa mr-2"></i>Spa & Bien-être
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Spa & Bien-être</h2>
            <p class="text-lg text-gray-600 mb-6">
              Notre spa de luxe est un véritable havre de paix où vous pourrez vous détendre et vous ressourcer. Nos thérapeutes expérimentés vous proposent une large gamme de soins personnalisés.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Massages thérapeutiques</h4>
                  <p class="text-gray-600">Suédois, deep tissue, pierres chaudes, aromathérapie</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Soins du visage</h4>
                  <p class="text-gray-600">Traitements anti-âge avec produits biologiques premium</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Installations de luxe</h4>
                  <p class="text-gray-600">Sauna, hammam, jacuzzi et salles de relaxation</p>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <a href="{{ route('chambres') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Réserver un soin
              </a>
              <span class="text-gray-600"><i class="far fa-clock mr-2"></i>9h-21h tous les jours</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Piscine Details -->
    <section class="py-20 bg-gray-50" id="piscine">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full mb-6">
              <i class="fas fa-swimming-pool mr-2"></i>Piscine & Fitness
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Piscine & Centre de Fitness</h2>
            <p class="text-lg text-gray-600 mb-6">
              Maintenez votre routine fitness ou détendez-vous simplement dans notre piscine chauffée. Nos installations de sport et de détente sont conçues pour votre bien-être.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Piscine chauffée</h4>
                  <p class="text-gray-600">Intérieure et extérieure avec vue panoramique</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Salle de fitness moderne</h4>
                  <p class="text-gray-600">Équipements Technogym dernier cri</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Coach personnel</h4>
                  <p class="text-gray-600">Programmes d'entraînement sur mesure disponibles</p>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <span class="text-gray-600"><i class="far fa-clock mr-2"></i>Accès 24h/24 pour les résidents</span>
            </div>
          </div>
          <div class="rounded-2xl overflow-hidden shadow-lg">
            <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                 alt="Piscine" 
                 class="w-full h-96 object-cover">
          </div>
        </div>
      </div>
    </section>

    <!-- Salles de Conférence Details -->
    <section class="py-20 bg-gray-50" id="evenements">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-block px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full mb-6">
              <i class="fas fa-calendar-alt mr-2"></i>Salles de Conférence
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Salles de Conférence & Événements</h2>
            <p class="text-lg text-gray-600 mb-6">
              Organisez vos événements professionnels ou privés dans nos salles modernes et élégantes. 
              Équipées des dernières technologies, nos espaces modulables s'adaptent à tous vos besoins : 
              conférences, séminaires, mariages, galas ou réunions d'affaires.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Capacité Modulable</h4>
                  <p class="text-gray-600">De 20 à 500 personnes selon vos besoins</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Équipement High-Tech</h4>
                  <p class="text-gray-600">Écrans LED, vidéoconférence, sonorisation professionnelle</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Service Traiteur</h4>
                  <p class="text-gray-600">Restauration sur mesure par notre chef étoilé</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Support Technique</h4>
                  <p class="text-gray-600">Équipe technique dédiée pendant vos événements</p>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
              <a href="{{ route('evenements') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Découvrir nos salles
              </a>
              <span class="text-gray-600"><i class="fas fa-users mr-2"></i>Jusqu'à 500 personnes</span>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden shadow-lg">
              <img src="https://images.unsplash.com/photo-1519167758481-83f29da8c6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Salle de conférence" 
                   class="w-full h-64 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg mt-8">
              <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Événement" 
                   class="w-full h-64 object-cover">
            </div>
          </div>
        </div>
      </div>
    </section>

  

    <!-- Bar Details -->
    <section class="py-20 bg-gray-50" id="bar">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full mb-6">
              <i class="fas fa-cocktail mr-2"></i>Bar & Lounge
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Bar & Lounge</h2>
            <p class="text-lg text-gray-600 mb-6">
              Notre bar & lounge vous accueille dans un cadre élégant et chaleureux. Nos mixologues experts créent pour vous des cocktails signature uniques. Avec plus de 50 cocktails et une cave premium, chaque visite devient une expérience gustative mémorable.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Cocktails Signature</h4>
                  <p class="text-gray-600">Plus de 50 créations originales de nos mixologues</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Cave Premium</h4>
                  <p class="text-gray-600">Vins & spiritueux rares soigneusement sélectionnés</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Live Music</h4>
                  <p class="text-gray-600">Jazz en direct tous les vendredis soirs</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Lounge Privé VIP</h4>
                  <p class="text-gray-600">Espace exclusif avec service personnalisé</p>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
              <a href="{{ route('bar') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Découvrir notre carte
              </a>
              <span class="text-gray-600"><i class="far fa-clock mr-2"></i>Ouvert 7j/7 · 18h-02h (04h weekend)</span>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden shadow-lg">
              <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Bar" 
                   class="w-full h-64 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg mt-8">
              <img src="https://images.unsplash.com/photo-1572116469696-31de0f17cc34?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Cocktails" 
                   class="w-full h-64 object-cover">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Boîte de Nuit Details -->
    <section class="py-20 bg-black text-white" id="boite-nuit">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="order-2 lg:order-1 grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden shadow-2xl">
              <img src="https://images.unsplash.com/photo-1566737236500-c8ac43014a67?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="Nightclub" 
                   class="w-full h-64 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-2xl mt-8">
              <img src="https://images.unsplash.com/photo-1571266028243-d220c6e2a4d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                   alt="DJ" 
                   class="w-full h-64 object-cover">
            </div>
          </div>
          <div class="order-1 lg:order-2">
            <div class="inline-block px-4 py-2 bg-purple-600 text-white rounded-full mb-6">
              <i class="fas fa-music mr-2"></i>Boîte de Nuit
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Boîte de Nuit</h2>
            <p class="text-lg text-gray-300 mb-6">
              Vivez l'expérience nightlife ultime dans notre boîte de nuit moderne. Avec une capacité de 500 personnes, un système son de pointe, des DJ internationaux et des espaces VIP exclusifs, chaque soirée devient une célébration inoubliable.
            </p>
            <div class="space-y-4 mb-8">
              <div class="flex items-start">
                <i class="fas fa-check-circle text-purple-400 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">DJ Internationaux</h4>
                  <p class="text-gray-400">Les meilleurs DJs de la scène mondiale</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-purple-400 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Sound System Premium</h4>
                  <p class="text-gray-400">Système son et éclairage de dernière génération</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-purple-400 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Lounges VIP</h4>
                  <p class="text-gray-400">12 salons privés avec service dédié</p>
                </div>
              </div>
              <div class="flex items-start">
                <i class="fas fa-check-circle text-purple-400 mt-1 mr-3"></i>
                <div>
                  <h4 class="font-bold mb-1">Événements Exclusifs</h4>
                  <p class="text-gray-400">Soirées thématiques et événements spéciaux</p>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
              <a href="{{ route('boite-nuit') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Voir les événements
              </a>
              <span class="text-gray-400"><i class="far fa-clock mr-2"></i>Jeu-Sam · 23h-06h · Dim 14h-22h</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Découvrez l'Excellence de Nos Services</h2>
          <p class="text-xl opacity-90 mb-10">
            Réservez dès maintenant et profitez de tous nos services premium pour un séjour d'exception
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('chambres') }}" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              Réserver maintenant
            </a>
            <a href="contact.html" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              Nous contacter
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
            Un havre de paix où luxe, confort et excellence se rencontrent pour créer des souvenirs inoubliables.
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
            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition">
              <i class="fab fa-youtube"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Liens rapides</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Accueil</a></li>
            <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
            <li><a href="{{ route('chambres') }}" class="text-gray-400 hover:text-white transition">Chambres & Suites</a></li>
            <li><a href="{{ route('galerie') }}" class="text-gray-400 hover:text-white transition">Galerie</a></li>
            <li><a href="contact.html" class="text-gray-400 hover:text-white transition">Contact</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Services</h4>
          <ul class="space-y-3">
            <li><a href="#restaurant" class="text-gray-400 hover:text-white transition">Restaurant gastronomique</a></li>
            <li><a href="#spa" class="text-gray-400 hover:text-white transition">Spa & Bien-être</a></li>
            <li><a href="#evenements" class="text-gray-400 hover:text-white transition">Salles d'événements</a></li>
            <li><a href="#piscine" class="text-gray-400 hover:text-white transition">Piscine & Fitness</a></li>
            <li><a href="#conciergerie" class="text-gray-400 hover:text-white transition">Conciergerie</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Contact</h4>
          <div class="space-y-4">
            <div class="flex items-start">
              <i class="fas fa-map-marker-alt text-blue-400 mt-1 mr-3"></i>
              <span class="text-gray-400">{{\App\Models\SiteSetting::get('adresse') ?? '123 Avenue du Luxe, 75008 Paris'}}</span>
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
      
      <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
        <p class="text-gray-400 text-sm mb-4 md:mb-0">
          © 2024 Ada Cristal. Tous droits réservés.
        </p>
        <div class="flex space-x-6">
          <a href="#" class="text-gray-400 hover:text-white text-sm transition">Mentions légales</a>
          <a href="#" class="text-gray-400 hover:text-white text-sm transition">Politique de confidentialité</a>
          <a href="#" class="text-gray-400 hover:text-white text-sm transition">Conditions générales</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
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

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        if (this.getAttribute('href') !== '#') {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        }
      });
    });
  </script>
</body>
</html>
