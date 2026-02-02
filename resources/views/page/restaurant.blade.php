<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Restaurant Gastronomique - Ada Cristal</title>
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

    .menu-item {
      position: relative;
      overflow: hidden;
    }
    
    .menu-item::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    
    .menu-item:hover::before {
      transform: scaleX(1);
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
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1920');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
      </div>
      <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">
          Restaurant <span class="gradient-text">Gastronomique</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
          Une expérience culinaire d'exception dans un cadre raffiné
        </p>
        <a href="#reservation" class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition duration-300">
          <i class="fas fa-calendar-check mr-2"></i>Réserver une table
        </a>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">L'Art de la Gastronomie</h2>
          <p class="text-xl text-gray-600 leading-relaxed mb-8">
            Notre restaurant gastronomique vous invite à un voyage culinaire exceptionnel où chaque plat est une œuvre d'art. 
            Notre chef étoilé et son équipe créent des expériences gustatives inoubliables en utilisant les meilleurs produits 
            locaux et de saison.
          </p>
          <div class="grid md:grid-cols-3 gap-8 mt-12">
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-star text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Chef Étoilé</h3>
              <p class="text-gray-600">Cuisine d'exception par un chef reconnu</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-leaf text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Produits Locaux</h3>
              <p class="text-gray-600">Ingrédients frais et de saison</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-wine-glass text-2xl text-white"></i>
              </div>
              <h3 class="font-bold text-xl mb-2">Cave d'Exception</h3>
              <p class="text-gray-600">Plus de 500 références de vins</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Menu Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Notre Carte</h2>
          <p class="text-xl text-gray-600">Des créations culinaires qui éveillent les sens</p>
        </div>

        @if($menus && $menus->count() > 0)
          <div class="grid lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            @foreach($menus as $menu)
              <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift">
                @if($menu->photos && $menu->photos->count() > 0)
                  <div class="h-64 bg-cover bg-center" style="background-image: url('{{ url('storage/' . $menu->photos->first()->url) }}');"></div>
                @else
                  <div class="h-64 bg-gradient-to-br from-blue-400 to-purple-500"></div>
                @endif
                <div class="p-8">
                  <div class="flex justify-between items-start mb-4">
                    <h3 class="text-2xl font-serif font-bold">{{ $menu->nom }}</h3>
                    <span class="text-2xl font-bold gradient-text">{{ number_format($menu->prix, 0, ',', ' ') }} FCFA</span>
                  </div>
                  <p class="text-gray-600 mb-6">{{ $menu->description }}</p>
                  @if($menu->disponibilite)
                    <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                      <i class="fas fa-check-circle mr-2"></i>Disponible
                    </span>
                  @else
                    <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-semibold">
                      <i class="fas fa-times-circle mr-2"></i>Non disponible
                    </span>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        @else
          <!-- Menu statique si pas de données -->
          <div class="max-w-4xl mx-auto space-y-12">
            <!-- Entrées -->
            <div>
              <h3 class="text-3xl font-serif font-bold mb-8 text-center">Entrées</h3>
              <div class="space-y-6">
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Foie Gras de Canard Mi-Cuit</h4>
                    <span class="text-xl font-bold gradient-text">28€</span>
                  </div>
                  <p class="text-gray-600">Chutney de figues, pain d'épices toasté</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Saint-Jacques Poêlées</h4>
                    <span class="text-xl font-bold gradient-text">32€</span>
                  </div>
                  <p class="text-gray-600">Purée de butternut, émulsion de vanille</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Carpaccio de Bœuf</h4>
                    <span class="text-xl font-bold gradient-text">24€</span>
                  </div>
                  <p class="text-gray-600">Copeaux de parmesan, roquette, huile de truffe</p>
                </div>
              </div>
            </div>

            <!-- Plats -->
            <div>
              <h3 class="text-3xl font-serif font-bold mb-8 text-center">Plats Principaux</h3>
              <div class="space-y-6">
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Filet de Bœuf Rossini</h4>
                    <span class="text-xl font-bold gradient-text">48€</span>
                  </div>
                  <p class="text-gray-600">Foie gras poêlé, jus de truffe, légumes de saison</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Turbot Rôti</h4>
                    <span class="text-xl font-bold gradient-text">42€</span>
                  </div>
                  <p class="text-gray-600">Risotto aux asperges, beurre blanc au citron</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Carré d'Agneau</h4>
                    <span class="text-xl font-bold gradient-text">45€</span>
                  </div>
                  <p class="text-gray-600">Croûte d'herbes, gratin dauphinois, jus au thym</p>
                </div>
              </div>
            </div>

            <!-- Desserts -->
            <div>
              <h3 class="text-3xl font-serif font-bold mb-8 text-center">Desserts</h3>
              <div class="space-y-6">
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Sphère Chocolat</h4>
                    <span class="text-xl font-bold gradient-text">16€</span>
                  </div>
                  <p class="text-gray-600">Cœur coulant, glace vanille bourbon</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Tarte Tatin Revisitée</h4>
                    <span class="text-xl font-bold gradient-text">14€</span>
                  </div>
                  <p class="text-gray-600">Pommes caramélisées, glace caramel beurre salé</p>
                </div>
                <div class="menu-item bg-white p-6 rounded-lg shadow-md">
                  <div class="flex justify-between items-start mb-3">
                    <h4 class="text-xl font-semibold">Soufflé Grand Marnier</h4>
                    <span class="text-xl font-bold gradient-text">18€</span>
                  </div>
                  <p class="text-gray-600">Crème anglaise à l'orange</p>
                </div>
              </div>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- Chef Section -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
          <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
              <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=800" alt="Chef" class="rounded-2xl shadow-2xl">
            </div>
            <div>
              <h2 class="text-4xl font-serif font-bold mb-6">Notre Chef</h2>
              <h3 class="text-2xl font-semibold mb-4 gradient-text">Chef Pierre Dubois</h3>
              <p class="text-gray-600 mb-6 leading-relaxed">
                Formé dans les plus grandes cuisines parisiennes et récompensé d'une étoile au Guide Michelin, 
                le Chef Pierre Dubois apporte son savoir-faire et sa créativité à notre table. Sa philosophie : 
                sublimer les produits locaux avec des techniques modernes tout en respectant les traditions culinaires.
              </p>
              <div class="space-y-4">
                <div class="flex items-center">
                  <i class="fas fa-award text-yellow-500 text-2xl mr-4"></i>
                  <span class="text-gray-700">1 Étoile Michelin depuis 2020</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-trophy text-yellow-500 text-2xl mr-4"></i>
                  <span class="text-gray-700">Meilleur Chef de l'année 2022</span>
                </div>
                <div class="flex items-center">
                  <i class="fas fa-book text-yellow-500 text-2xl mr-4"></i>
                  <span class="text-gray-700">Auteur de 3 livres de cuisine</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Wine Cellar -->
    <section class="py-20 bg-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
          <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
              <h2 class="text-4xl font-serif font-bold mb-6">Notre Cave à Vins</h2>
              <p class="text-gray-300 mb-6 leading-relaxed">
                Découvrez notre cave exceptionnelle composée de plus de 500 références soigneusement sélectionnées 
                par notre sommelier. Des grands crus classés aux vins de vignerons passionnés, nous vous proposons 
                l'accord parfait pour sublimer votre repas.
              </p>
              <div class="grid grid-cols-2 gap-6 mb-8">
                <div class="text-center">
                  <div class="text-4xl font-bold gradient-text mb-2">500+</div>
                  <p class="text-gray-400">Références</p>
                </div>
                <div class="text-center">
                  <div class="text-4xl font-bold gradient-text mb-2">15</div>
                  <p class="text-gray-400">Pays</p>
                </div>
                <div class="text-center">
                  <div class="text-4xl font-bold gradient-text mb-2">50+</div>
                  <p class="text-gray-400">Grands Crus</p>
                </div>
                <div class="text-center">
                  <div class="text-4xl font-bold gradient-text mb-2">1</div>
                  <p class="text-gray-400">Sommelier Expert</p>
                </div>
              </div>
              <a href="#reservation" class="inline-block bg-white text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Demander la carte des vins
              </a>
            </div>
            <div class="order-1 lg:order-2">
              <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=800" alt="Cave à vins" class="rounded-2xl shadow-2xl">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ambiance Gallery -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Notre Restaurant</h2>
          <p class="text-xl text-gray-600">Un cadre élégant pour une expérience inoubliable</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div class="h-80 bg-cover bg-center rounded-2xl shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800');"></div>
          <div class="h-80 bg-cover bg-center rounded-2xl shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800');"></div>
          <div class="h-80 bg-cover bg-center rounded-2xl shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1578474846511-04ba529f0b88?w=800');"></div>
        </div>
      </div>
    </section>

    <!-- Horaires & Infos -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
          <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-clock text-blue-600 mr-3"></i>
                Horaires d'Ouverture
              </h3>
              <div class="space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                  <span class="font-semibold">Déjeuner</span>
                  <span class="text-gray-600">12h00 - 14h30</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                  <span class="font-semibold">Dîner</span>
                  <span class="text-gray-600">19h00 - 22h30</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                  <span class="font-semibold">Brunch Weekend</span>
                  <span class="text-gray-600">11h00 - 15h00</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="font-semibold">Jour de fermeture</span>
                  <span class="text-gray-600">Mardi</span>
                </div>
              </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-serif font-bold mb-6 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                Informations Pratiques
              </h3>
              <ul class="space-y-4">
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Réservation recommandée</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Menu végétarien disponible</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Menus adaptés allergies et intolérances</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Cave à vins d'exception</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Parking valet disponible</span>
                </li>
                <li class="flex items-start">
                  <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                  <span>Salon privé pour groupes</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Reservation Form -->
    <section id="reservation" class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold mb-4">Réserver une Table</h2>
            <p class="text-xl text-gray-600">
              Garantissez votre place pour une expérience culinaire exceptionnelle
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

            <div class="grid md:grid-cols-3 gap-6 mb-6">
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Date *</label>
                <input type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Heure *</label>
                <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <option value="">Choisir</option>
                  <option value="12:00">12h00</option>
                  <option value="12:30">12h30</option>
                  <option value="13:00">13h00</option>
                  <option value="13:30">13h30</option>
                  <option value="14:00">14h00</option>
                  <option value="19:00">19h00</option>
                  <option value="19:30">19h30</option>
                  <option value="20:00">20h00</option>
                  <option value="20:30">20h30</option>
                  <option value="21:00">21h00</option>
                  <option value="21:30">21h30</option>
                  <option value="22:00">22h00</option>
                </select>
              </div>
              <div>
                <label class="block text-gray-700 font-semibold mb-2">Personnes *</label>
                <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <option value="">Nombre</option>
                  <option value="1">1 personne</option>
                  <option value="2">2 personnes</option>
                  <option value="3">3 personnes</option>
                  <option value="4">4 personnes</option>
                  <option value="5">5 personnes</option>
                  <option value="6">6 personnes</option>
                  <option value="7">7 personnes</option>
                  <option value="8">8 personnes</option>
                  <option value="9">9+ personnes</option>
                </select>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-gray-700 font-semibold mb-2">Demandes spéciales</label>
              <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Allergies, intolérances, occasion spéciale..."></textarea>
            </div>

            <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
              <i class="fas fa-calendar-check mr-2"></i>Confirmer la réservation
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Une Question ?</h2>
          <p class="text-xl opacity-90 mb-8">
            Notre équipe est à votre disposition pour toute information
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:{{\App\Models\SiteSetting::get('telephone_1')}}" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-phone mr-2"></i>{{ \App\Models\SiteSetting::get('telephone_1') ?? '+12 365 5233' }}
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition">
              <i class="fas fa-envelope mr-2"></i>Nous contacter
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
            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Spa & Bien-être</a></li>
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
