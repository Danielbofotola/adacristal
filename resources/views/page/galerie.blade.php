<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Galerie - Ada Cristal</title>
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
    
    .filter-btn {
      transition: all 0.3s ease;
    }
    
    .filter-btn.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .gallery-item {
      position: relative;
      overflow: hidden;
      cursor: pointer;
      border-radius: 1rem;
    }
    
    .gallery-item img {
      transition: transform 0.5s ease;
    }
    
    .gallery-item:hover img {
      transform: scale(1.1);
    }
    
    .gallery-item .overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
      opacity: 0;
      transition: opacity 0.3s ease;
      display: flex;
      align-items: flex-end;
      padding: 1.5rem;
    }
    
    .gallery-item:hover .overlay {
      opacity: 1;
    }
    
    /* Lightbox styles */
    .lightbox {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.95);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    
    .lightbox.active {
      display: flex;
    }
    
    .lightbox-content {
      max-width: 90vw;
      max-height: 90vh;
      position: relative;
    }
    
    .lightbox-content img {
      max-width: 100%;
      max-height: 90vh;
      object-fit: contain;
    }
    
    .lightbox-close {
      position: absolute;
      top: -40px;
      right: 0;
      color: white;
      font-size: 2rem;
      cursor: pointer;
      background: transparent;
      border: none;
      padding: 0.5rem;
    }
    
    .lightbox-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      color: white;
      border: none;
      padding: 1rem;
      cursor: pointer;
      font-size: 1.5rem;
      border-radius: 0.5rem;
      transition: background 0.3s ease;
    }
    
    .lightbox-nav:hover {
      background: rgba(255, 255, 255, 0.3);
    }
    
    .lightbox-prev {
      left: 2rem;
    }
    
    .lightbox-next {
      right: 2rem;
    }
    
    .gallery-item.hidden {
      display: none;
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
          <a href="{{ route('galerie') }}" class="font-medium text-blue-900">Galerie</a>
          <a href="{{ route('services') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Services</a>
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
      <a href="{{ route('galerie') }}" class="text-xl font-medium text-blue-900">Galerie</a>
      <a href="{{ route('services') }}" class="text-xl font-medium text-gray-700">Services</a>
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
            Notre <span class="gradient-text">Galerie</span>
          </h1>
          <p class="text-xl text-gray-600 mb-8">
            Découvrez l'élégance et le raffinement d'Ada Cristal à travers nos images
          </p>
        </div>
      </div>
    </section>

    <!-- Filter Section -->
    <section class="py-12 bg-white sticky top-20 z-40 shadow-md">
      <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-4">
          <button class="filter-btn active px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="all">
            <i class="fas fa-th mr-2"></i>Tout voir
          </button>
          <button class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="chambres">
            <i class="fas fa-bed mr-2"></i>Chambres
          </button>
          <button class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="restaurant">
            <i class="fas fa-utensils mr-2"></i>Restaurant
          </button>
          <button class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="spa">
            <i class="fas fa-spa mr-2"></i>Spa & Bien-être
          </button>
          <button class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="piscine">
            <i class="fas fa-swimming-pool mr-2"></i>Piscine
          </button>
          <button class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-purple-600 text-purple-600" data-filter="evenements">
            <i class="fas fa-calendar-alt mr-2"></i>Événements
          </button>
        </div>
      </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="gallery-container">
          
          @if(isset($chambres) && $chambres->count() > 0)
            @foreach($chambres as $chambre)
              @if($chambre->photos && $chambre->photos->count() > 0)
                @foreach($chambre->photos->take(2) as $photo)
                  <div class="gallery-item" data-category="chambres" data-image="{{url('storage/' . $photo->photo_path)}}" data-title="{{$chambre->titre}}">
                    <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                      <img src="{{url('storage/' . $photo->photo_path)}}" alt="{{$chambre->titre}}" class="w-full h-full object-cover">
                    </div>
                    <div class="overlay">
                      <div class="text-white">
                        <h3 class="text-xl font-bold mb-1">{{$chambre->titre}}</h3>
                        <p class="text-sm opacity-90">Chambres & Suites</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif
            @endforeach
          @endif

          @if(isset($piscine) && $piscine->photos && $piscine->photos->count() > 0)
            @foreach($piscine->photos->take(3) as $photo)
              <div class="gallery-item" data-category="piscine" data-image="{{url('storage/' . $photo->photo_path)}}" data-title="{{$piscine->nom}}">
                <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                  <img src="{{url('storage/' . $photo->photo_path)}}" alt="{{$piscine->nom}}" class="w-full h-full object-cover">
                </div>
                <div class="overlay">
                  <div class="text-white">
                    <h3 class="text-xl font-bold mb-1">{{$piscine->nom}}</h3>
                    <p class="text-sm opacity-90">Piscine & Détente</p>
                  </div>
                </div>
              </div>
            @endforeach
          @endif

          @if(isset($menus) && $menus->count() > 0)
            @foreach($menus as $menu)
              @if($menu->photos && $menu->photos->count() > 0)
                @foreach($menu->photos->take(2) as $photo)
                  <div class="gallery-item" data-category="restaurant" data-image="{{url('storage/' . $photo->photo_path)}}" data-title="{{$menu->nom}}">
                    <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                      <img src="{{url('storage/' . $photo->photo_path)}}" alt="{{$menu->nom}}" class="w-full h-full object-cover">
                    </div>
                    <div class="overlay">
                      <div class="text-white">
                        <h3 class="text-xl font-bold mb-1">{{$menu->nom}}</h3>
                        <p class="text-sm opacity-90">Restaurant</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif
            @endforeach
          @endif

          @if(isset($salles) && $salles->count() > 0)
            @foreach($salles as $salle)
              @if($salle->photos && $salle->photos->count() > 0)
                @foreach($salle->photos->take(2) as $photo)
                  <div class="gallery-item" data-category="evenements" data-image="{{url('storage/' . $photo->photo_path)}}" data-title="{{$salle->nom}}">
                    <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                      <img src="{{url('storage/' . $photo->photo_path)}}" alt="{{$salle->nom}}" class="w-full h-full object-cover">
                    </div>
                    <div class="overlay">
                      <div class="text-white">
                        <h3 class="text-xl font-bold mb-1">{{$salle->nom}}</h3>
                        <p class="text-sm opacity-90">Salle de Conférence</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif
            @endforeach
          @endif

          <!-- Fallback images si pas de données -->
          @if((!isset($chambres) || $chambres->count() == 0) && (!isset($piscine) || !$piscine->photos || $piscine->photos->count() == 0))
            <!-- Chambres -->
            <div class="gallery-item" data-category="chambres" data-image="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Suite Présidentielle">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Suite" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Suite Présidentielle</h3>
                  <p class="text-sm opacity-90">Chambres & Suites</p>
                </div>
              </div>
            </div>

            <div class="gallery-item" data-category="chambres" data-image="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Chambre Deluxe">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chambre" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Chambre Deluxe</h3>
                  <p class="text-sm opacity-90">Chambres & Suites</p>
                </div>
              </div>
            </div>

            <!-- Restaurant -->
            <div class="gallery-item" data-category="restaurant" data-image="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Restaurant Gastronomique">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Restaurant Gastronomique</h3>
                  <p class="text-sm opacity-90">Restaurant</p>
                </div>
              </div>
            </div>

            <div class="gallery-item" data-category="restaurant" data-image="https://images.unsplash.com/photo-1559339352-11d035aa65de?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Cuisine Raffinée">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cuisine" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Cuisine Raffinée</h3>
                  <p class="text-sm opacity-90">Restaurant</p>
                </div>
              </div>
            </div>

            <!-- Spa -->
            <div class="gallery-item" data-category="spa" data-image="https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Spa & Bien-être">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Spa" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Spa & Bien-être</h3>
                  <p class="text-sm opacity-90">Spa</p>
                </div>
              </div>
            </div>

            <div class="gallery-item" data-category="spa" data-image="https://images.unsplash.com/photo-1596178060671-7a80dc8059ea?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Salle de Massage">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1596178060671-7a80dc8059ea?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Massage" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Salle de Massage</h3>
                  <p class="text-sm opacity-90">Spa</p>
                </div>
              </div>
            </div>

            <!-- Piscine -->
            <div class="gallery-item" data-category="piscine" data-image="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Piscine Extérieure">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Piscine" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Piscine Extérieure</h3>
                  <p class="text-sm opacity-90">Piscine</p>
                </div>
              </div>
            </div>

            <div class="gallery-item" data-category="piscine" data-image="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Piscine Couverte">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Piscine couverte" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Piscine Couverte</h3>
                  <p class="text-sm opacity-90">Piscine</p>
                </div>
              </div>
            </div>

            <!-- Événements -->
            <div class="gallery-item" data-category="evenements" data-image="https://images.unsplash.com/photo-1519167758481-83f29da8c6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Salle de Conférence">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1519167758481-83f29da8c6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Conférence" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Salle de Conférence</h3>
                  <p class="text-sm opacity-90">Événements</p>
                </div>
              </div>
            </div>

            <div class="gallery-item" data-category="evenements" data-image="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" data-title="Salle de Réception">
              <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Réception" class="w-full h-full object-cover">
              </div>
              <div class="overlay">
                <div class="text-white">
                  <h3 class="text-xl font-bold mb-1">Salle de Réception</h3>
                  <p class="text-sm opacity-90">Événements</p>
                </div>
              </div>
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Vivez l'Expérience Ada Cristal</h2>
          <p class="text-xl opacity-90 mb-10">
            Réservez dès maintenant et découvrez pourquoi Ada Cristal est la destination privilégiée pour un séjour inoubliable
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
            <li><a href="#" class="text-gray-400 hover:text-white transition">Restaurant gastronomique</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Spa & Bien-être</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Salles d'événements</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Piscine & Fitness</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Conciergerie</a></li>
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

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox">
    <div class="lightbox-content">
      <button class="lightbox-close" onclick="closeLightbox()">
        <i class="fas fa-times"></i>
      </button>
      <button class="lightbox-nav lightbox-prev" onclick="changeImage(-1)">
        <i class="fas fa-chevron-left"></i>
      </button>
      <img src="" alt="" id="lightbox-img">
      <button class="lightbox-nav lightbox-next" onclick="changeImage(1)">
        <i class="fas fa-chevron-right"></i>
      </button>
      <div class="text-center mt-4">
        <h3 class="text-white text-xl font-bold" id="lightbox-title"></h3>
      </div>
    </div>
  </div>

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

    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
      button.addEventListener('click', () => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');

        const filterValue = button.getAttribute('data-filter');

        galleryItems.forEach(item => {
          if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
            item.classList.remove('hidden');
            setTimeout(() => {
              item.style.opacity = '1';
              item.style.transform = 'scale(1)';
            }, 10);
          } else {
            item.style.opacity = '0';
            item.style.transform = 'scale(0.8)';
            setTimeout(() => {
              item.classList.add('hidden');
            }, 300);
          }
        });
      });
    });

    // Lightbox functionality
    let currentImageIndex = 0;
    const images = [];

    galleryItems.forEach((item, index) => {
      images.push({
        src: item.getAttribute('data-image'),
        title: item.getAttribute('data-title')
      });

      item.addEventListener('click', () => {
        currentImageIndex = index;
        openLightbox();
      });
    });

    function openLightbox() {
      const lightbox = document.getElementById('lightbox');
      const img = document.getElementById('lightbox-img');
      const title = document.getElementById('lightbox-title');

      img.src = images[currentImageIndex].src;
      title.textContent = images[currentImageIndex].title;
      lightbox.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      const lightbox = document.getElementById('lightbox');
      lightbox.classList.remove('active');
      document.body.style.overflow = 'auto';
    }

    function changeImage(direction) {
      currentImageIndex += direction;
      
      if (currentImageIndex < 0) {
        currentImageIndex = images.length - 1;
      } else if (currentImageIndex >= images.length) {
        currentImageIndex = 0;
      }

      const img = document.getElementById('lightbox-img');
      const title = document.getElementById('lightbox-title');
      
      img.style.opacity = '0';
      setTimeout(() => {
        img.src = images[currentImageIndex].src;
        title.textContent = images[currentImageIndex].title;
        img.style.opacity = '1';
      }, 150);
    }

    // Close lightbox on ESC key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft') {
        changeImage(-1);
      } else if (e.key === 'ArrowRight') {
        changeImage(1);
      }
    });

    // Close lightbox on background click
    document.getElementById('lightbox').addEventListener('click', (e) => {
      if (e.target.id === 'lightbox') {
        closeLightbox();
      }
    });
  </script>
</body>
</html>
