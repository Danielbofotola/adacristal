<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Ada Cristal - Site Touristique & Resort</title>
  <link rel="icon" href="{{url('storage/' . \App\Models\SiteSetting::getFavicon())}}" type="image/png">
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  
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
    
    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .hover-lift {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .video-play-button {
      width: 80px;
      height: 80px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 50%;
      transition: all 0.3s ease;
    }
    
    .video-play-button:hover {
      background: white;
      transform: scale(1.1);
    }
    
    .video-play-button::after {
      content: '';
      display: block;
      width: 0;
      height: 0;
      border-left: 20px solid #667eea;
      border-top: 12px solid transparent;
      border-bottom: 12px solid transparent;
      margin-left: 5px;
    }
    
    .navbar-active {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      backdrop-filter: blur(10px);
    }
    
    /* Hero Animations */
    @keyframes fade-in {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes slide-up {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .animate-fade-in {
      animation: fade-in 0.8s ease-out;
    }
    
    .animate-fade-in-delay {
      animation: fade-in 0.8s ease-out 0.2s both;
    }
    
    .animate-fade-in-delay-2 {
      animation: fade-in 0.8s ease-out 0.4s both;
    }
    
    .animate-slide-up {
      animation: slide-up 0.8s ease-out;
    }
    
    .animate-slide-up-delay {
      animation: slide-up 0.8s ease-out 0.2s both;
    }
  </style>
</head>
<body class="text-gray-800">
  <!-- Header -->
  <header class="fixed w-full z-50 transition-all duration-300 bg-black shadow-md" id="navbar">
    <!-- Top bar moderne avec gradient -->
    <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-purple-900 text-white py-3 hidden lg:block">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center text-sm">
          <div class="flex items-center space-x-8">
            <div class="flex items-center space-x-2 hover:text-blue-200 transition cursor-pointer">
              <i class="fas fa-phone-alt text-blue-300"></i>
              <a href="tel:+243123456789" class="font-medium">+243 123 456 789</a>
            </div>
            <div class="flex items-center space-x-2 hover:text-blue-200 transition cursor-pointer">
              <i class="fas fa-envelope text-blue-300"></i>
              <a href="mailto:contact@adacristal.cd" class="font-medium">contact@adacristal.cd</a>
            </div>
            <div class="flex items-center space-x-2 text-blue-200">
              <i class="fas fa-clock text-blue-300"></i>
              <span>Lun - Dim: 24h/24</span>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-xs text-blue-200 mr-2">Suivez-nous:</span>
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-facebook-f text-sm"></i>
            </a>
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-instagram text-sm"></i>
            </a>
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-twitter text-sm"></i>
            </a>
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-linkedin-in text-sm"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Main navigation moderne -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg py-4">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center">
          <!-- Logo avec style -->
          <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition duration-300 shadow-lg">
              <i class="fas fa-gem text-white text-xl"></i>
            </div>
            <div class="hidden md:block">
              <h1 class="font-serif font-bold text-2xl gradient-text leading-none">ADA CRISTAL</h1>
              <p class="text-xs text-gray-500 font-medium">Site Touristique & Resort</p>
            </div>
          </a>
          
          <!-- Desktop menu amélioré -->
          <div class="hidden lg:flex items-center space-x-1">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg font-medium text-blue-900 bg-blue-50 hover:bg-blue-100 transition-all">
              <i class="fas fa-home mr-2"></i>Accueil
            </a>
            <a href="{{ route('about') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 transition-all">
              <i class="fas fa-info-circle mr-2"></i>À propos
            </a>
            <a href="{{ route('chambres') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 transition-all">
              <i class="fas fa-bed mr-2"></i>Chambres
            </a>
            <a href="{{ route('galerie') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 transition-all">
              <i class="fas fa-images mr-2"></i>Galerie
            </a>
            <a href="{{ route('services') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 transition-all">
              <i class="fas fa-concierge-bell mr-2"></i>Services
            </a>
            <a href="{{ route('contact') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 transition-all">
              <i class="fas fa-envelope mr-2"></i>Contact
            </a>
          </div>
          
          <!-- CTA Button -->
          <div class="hidden lg:flex items-center space-x-3">
            <a href="{{ route('chambres') }}" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-2xl transform hover:-translate-y-0.5 transition duration-300 flex items-center">
              <i class="fas fa-calendar-check mr-2  bg-black"></i>
              Réserver
            </a>
          </div>
          
          <!-- Mobile menu button stylisé -->
          <button class="lg:hidden p-3 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-black hover:shadow-lg transition" id="mobile-menu-button">
            <i class="fas fa-bars text-xl"></i>
          </button>
        </div>
      </div>
    </nav>
  </header>

  <!-- Mobile menu -->
  <div class="fixed inset-0 bg-gray-900 z-50 hidden flex-col" id="mobile-menu">
    <!-- Header mobile menu -->
    <div class="bg-gray-900 text-white p-6">
      <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center">
            <i class="fas fa-gem text-white text-lg"></i>
          </div>
          <div>
            <h1 class="font-serif font-bold text-xl text-white">ADA CRISTAL</h1>
            <p class="text-xs text-gray-400">Site Touristique & Resort</p>
          </div>
        </div>
        <button id="close-mobile-menu" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-gray-700 flex items-center justify-center transition">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      
      <!-- Contact info mobile -->
      <div class="space-y-2 text-sm">
        <div class="flex items-center space-x-2 text-gray-400">
          <i class="fas fa-phone-alt text-xs"></i>
          <span>+243 123 456 789</span>
        </div>
        <div class="flex items-center space-x-2 text-gray-400">
          <i class="fas fa-envelope text-xs"></i>
          <span>contact@adacristal.cd</span>
        </div>
      </div>
    </div>

    <!-- Menu items -->
    <div class="flex-1 overflow-y-auto p-6">
      <nav class="space-y-2">
        <a href="{{ route('home') }}" class="flex items-center space-x-4 p-4 rounded-xl bg-blue-50 text-blue-900 font-semibold transition">
          <i class="fas fa-home text-xl w-6"></i>
          <span class="text-lg">Accueil</span>
        </a>
        <a href="{{ route('about') }}" class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-100 text-gray-700 font-medium transition">
          <i class="fas fa-info-circle text-xl w-6 text-purple-600"></i>
          <span class="text-lg">À propos</span>
        </a>
        <a href="{{ route('chambres') }}" class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-100 text-gray-700 font-medium transition">
          <i class="fas fa-bed text-xl w-6 text-purple-600"></i>
          <span class="text-lg">Chambres</span>
        </a>
        <a href="{{ route('galerie') }}" class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-100 text-gray-700 font-medium transition">
          <i class="fas fa-images text-xl w-6 text-purple-600"></i>
          <span class="text-lg">Galerie</span>
        </a>
        <a href="{{ route('services') }}" class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-100 text-gray-700 font-medium transition">
          <i class="fas fa-concierge-bell text-xl w-6 text-purple-600"></i>
          <span class="text-lg">Services</span>
        </a>
        <a href="{{ route('contact') }}" class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-100 text-gray-700 font-medium transition">
          <i class="fas fa-envelope text-xl w-6 text-purple-600"></i>
          <span class="text-lg">Contact</span>
        </a>
      </nav>
    </div>

    <!-- Footer mobile menu -->
    <div class="p-6 border-t bg-gray-50">
      <div class="flex justify-center space-x-4 mb-4">
        <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white flex items-center justify-center hover:shadow-lg transition">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white flex items-center justify-center hover:shadow-lg transition">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white flex items-center justify-center hover:shadow-lg transition">
          <i class="fab fa-twitter"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white flex items-center justify-center hover:shadow-lg transition">
          <i class="fab fa-linkedin-in"></i>
        </a>
      </div>
      <a href="{{ route('chambres') }}" class="block w-full gradient-bg text-white py-4 rounded-xl font-semibold text-center text-lg hover:shadow-xl transition">
        <i class="fas fa-calendar-check mr-2"></i>Réserver maintenant
      </a>
    </div>
  </div>

  <main class="pt-24">
    <!-- Hero Banner Modern & Static -->
    <section class="relative h-screen flex items-center bg-cover bg-center bg-fixed" 
             style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
      
      <!-- Particles Effect Overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-transparent via-blue-900/10 to-purple-900/20"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
          <!-- Badge Premium -->
          <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-full mb-8 shadow-2xl animate-fade-in">
            <i class="fas fa-award text-yellow-400 mr-3 text-xl"></i>
            <span class="text-white font-semibold">site touristique • Luxe & Excellence</span>
          </div>
          
          <!-- Main Title -->
          <h1 class="text-6xl md:text-7xl lg:text-8xl font-serif font-bold mb-6 leading-tight text-white drop-shadow-2xl animate-slide-up">
            Bienvenue chez<br/>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 via-purple-300 to-pink-300">ADA CRISTAL</span>
          </h1>
          
          <!-- Subtitle -->
          <p class="text-2xl md:text-3xl text-white/90 mb-6 font-light animate-slide-up-delay">
            Votre Destination Touristique d'Exception
          </p>
          
          <!-- Description -->
          <p class="text-lg md:text-xl text-white/80 mb-12 max-w-2xl mx-auto leading-relaxed animate-fade-in-delay">
            Explorez un site touristique unique où nature préservée, activités enrichissantes et confort premium se conjuguent pour créer une expérience de voyage inoubliable au cœur de paysages extraordinaires.
          </p>
          
          <!-- CTA Buttons Group -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16 animate-fade-in-delay-2">
            <a href="{{ route('chambres') }}" 
               class="group inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-10 py-5 rounded-xl font-bold text-lg shadow-2xl hover:shadow-blue-500/50 transform hover:scale-105 transition-all duration-300">
              <i class="fas fa-calendar-check mr-3 text-xl group-hover:rotate-12 transition-transform"></i>
              Réserver Maintenant
              <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
            </a>
            <a href="#welcome" 
               class="group inline-flex items-center justify-center bg-white/10 backdrop-blur-md border-2 border-white text-white px-10 py-5 rounded-xl font-bold text-lg hover:bg-white hover:text-blue-900 transform hover:scale-105 transition-all duration-300">
              <i class="fas fa-play-circle mr-3 text-xl group-hover:scale-110 transition-transform"></i>
              Découvrir Notre Site
            </a>
          </div>
          
          <!-- Features Quick Info -->
         
          </div>
        </div>
      </div>
      
      <!-- Scroll Indicator -->
      <a href="#welcome" class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce hover:scale-110 transition">
        <div class="flex flex-col items-center">
          <span class="text-sm mb-2 opacity-80">Découvrir</span>
          <i class="fas fa-chevron-down text-3xl"></i>
        </div>
      </a>
      
      <!-- Decorative Elements -->
      <div class="absolute top-20 left-10 w-20 h-20 bg-blue-400/20 rounded-full blur-3xl animate-pulse"></div>
      <div class="absolute bottom-20 right-10 w-32 h-32 bg-purple-400/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </section>

    <!-- Welcome Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50" id="welcome">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <!-- Images Grid avec badges -->
          <div class="relative">
            <div class="grid grid-cols-2 gap-4">
              <div class="space-y-4">
                <div class="rounded-2xl overflow-hidden shadow-xl hover-lift relative group">
                  <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lobby Luxueux" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="rounded-2xl overflow-hidden shadow-xl hover-lift relative group">
                  <img src="https://images.unsplash.com/photo-1596701062351-8c2c14d1fdd0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chambre Premium" class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
              </div>
              <div class="mt-12">
                <div class="rounded-2xl overflow-hidden shadow-xl hover-lift relative group">
                  <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Extérieur Hôtel" class="w-full h-80 object-cover group-hover:scale-110 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
              </div>
            </div>
            
            <!-- Badge Experience -->
            <div class="absolute -top-4 -right-4 bg-white rounded-full p-6 shadow-2xl hover-lift z-10">
              <div class="text-center">
                <p class="text-4xl font-bold gradient-text">15+</p>
                <p class="text-sm text-gray-600 font-semibold">Années</p>
                <p class="text-xs text-gray-500">d'Excellence</p>
              </div>
            </div>
            
            <!-- Badge Award -->
            <div class="absolute bottom-8 -left-4 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-2xl p-4 shadow-2xl hover-lift z-10">
              <div class="flex items-center space-x-3">
                <i class="fas fa-award text-3xl"></i>
                <div>
                  <p class="font-bold text-sm">5 Étoiles</p>
                  <p class="text-xs opacity-90">Certifié Luxe</p>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Content amélioré -->
          <div>
            <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 rounded-full mb-6 shadow-md">
              <i class="fas fa-map-marked-alt mr-2 text-purple-600"></i>
              <span class="font-semibold">Bienvenue sur notre Site Touristique</span>
            </div>
            
            <h2 class="text-5xl md:text-6xl font-serif font-bold mb-6 leading-tight">
              Votre Destination de <br/>
              <span class="gradient-text">Rêve & Découverte</span>
            </h2>
            
            <p class="text-gray-700 mb-6 text-lg leading-relaxed">
              Situé dans un cadre naturel exceptionnel, <strong>Ada Cristal</strong> est bien plus qu'un simple hébergement : c'est une véritable destination touristique où aventure, détente et découvertes culturelles se rencontrent. Notre site touristique vous offre une expérience unique alliant confort premium et authenticité locale.
            </p>
            
            <p class="text-gray-600 mb-8 text-base leading-relaxed">
              Explorez les merveilles de notre région, savourez une gastronomie authentique, détendez-vous dans nos espaces bien-être et participez à des activités inoubliables. Que vous soyez en quête d'évasion, de culture ou de moments privilégiés en famille, Ada Cristal est le point de départ idéal pour vos aventures touristiques.
            </p>
            
            <!-- Features Icons -->
            <div class="grid grid-cols-3 gap-4 mb-8">
              <div class="text-center p-4 bg-white rounded-xl shadow-md hover-lift">
                <i class="fas fa-hiking text-3xl text-blue-600 mb-2"></i>
                <p class="text-sm font-semibold text-gray-700">Activités</p>
              </div>
              <div class="text-center p-4 bg-white rounded-xl shadow-md hover-lift">
                <i class="fas fa-mountain text-3xl text-purple-600 mb-2"></i>
                <p class="text-sm font-semibold text-gray-700">Nature</p>
              </div>
              <div class="text-center p-4 bg-white rounded-xl shadow-md hover-lift">
                <i class="fas fa-camera text-3xl text-yellow-600 mb-2"></i>
                <p class="text-sm font-semibold text-gray-700">Découvertes</p>
              </div>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
              <a href="{{ route('about') }}" 
                 class="inline-flex items-center justify-center gradient-bg text-white px-8 py-4 rounded-xl font-semibold hover:opacity-90 hover:shadow-2xl transform hover:-translate-y-1 transition duration-300">
                <i class="fas fa-book-open mr-3"></i>
                Découvrir notre histoire
              </a>
              <a href="{{ route('chambres') }}" 
                 class="inline-flex items-center justify-center bg-white text-blue-900 border-2 border-blue-900 px-8 py-4 rounded-xl font-semibold hover:bg-blue-900 hover:text-white transform hover:-translate-y-1 transition duration-300">
                <i class="fas fa-bed mr-3"></i>
                Nos Chambres
              </a>
            </div>
            
        
          </div>
        </div>
      </div>
    </section>

    <!-- Rooms Section - Dynamic from Database -->
    <section class="py-24 bg-gradient-to-b from-white via-gray-50 to-blue-50" id="rooms">
      <div class="container mx-auto px-4">
        <!-- Section Header Modern -->
        <div class="text-center max-w-3xl mx-auto mb-20">
          <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 rounded-full mb-6 shadow-md">
            <i class="fas fa-bed mr-2 text-purple-600"></i>
            <span class="font-semibold text-sm">Hébergement Premium</span>
          </div>
          <h2 class="text-5xl md:text-6xl font-serif font-bold mb-6 leading-tight">
            Nos Chambres & <span class="gradient-text">Suites</span>
          </h2>
          <p class="text-gray-600 text-xl leading-relaxed">Des hébergements confortables pour profiter pleinement de votre séjour touristique</p>
          <div class="flex items-center justify-center gap-8 mt-8 text-sm text-gray-500">
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-500 mr-2"></i>
              <span>Wi-Fi Gratuit</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-500 mr-2"></i>
              <span>Petit-déjeuner inclus</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-500 mr-2"></i>
              <span>Annulation flexible</span>
            </div>
          </div>
        </div>
        
        <!-- Rooms Grid - Dynamic Content -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
          @forelse($chambres as $chambre)
          <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover-lift border border-gray-100">
            <!-- Room Image with Overlay -->
            <div class="relative h-72 overflow-hidden">
              @if($chambre->photos && $chambre->photos->count() > 0)
                <img src="{{url('storage/' . $chambre->photos->first()->chemin_fichier)}}" 
                     alt="{{$chambre->type_chambre}}" 
                     class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
              @else
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="{{$chambre->type_chambre}}" 
                     class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
              @endif
              
              <!-- Gradient Overlay -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
              
              <!-- Price Badge Premium -->
              <div class="absolute top-5 right-5 bg-gradient-to-br from-blue-600 to-purple-600 text-white px-5 py-3 rounded-2xl shadow-2xl backdrop-blur-sm">
                <div class="text-center">
                  <span class="font-bold text-2xl block leading-none">${{number_format($chambre->prix_nuit, 0)}}</span>
                  <span class="text-xs opacity-90">/nuit</span>
                </div>
              </div>
              
              <!-- Quick View Badge -->
              <div class="absolute top-5 left-5 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition duration-300">
                <span class="text-xs font-semibold text-gray-700 flex items-center">
                  <i class="fas fa-eye mr-2 text-blue-600"></i>
                  Vue détaillée
                </span>
              </div>
            </div>
            
            <!-- Room Content -->
            <div class="p-7">
              <div class="flex items-start justify-between mb-4">
                <h3 class="text-2xl font-serif font-bold text-gray-900 group-hover:text-blue-600 transition">
                  {{$chambre->type_chambre}}
                </h3>
                <div class="flex text-yellow-400 text-sm">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
              </div>
              
              <p class="text-gray-600 mb-6 leading-relaxed line-clamp-2">
                {{$chambre->description ?? 'Chambre élégante avec toutes les commodités modernes pour un séjour inoubliable'}}
              </p>
              
              <!-- Room Features -->
              <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b border-gray-100">
                <div class="flex items-center text-gray-600">
                  <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-user-friends text-blue-600"></i>
                  </div>
                  <div>
                    <p class="text-xs text-gray-500">Capacité</p>
                    <p class="font-semibold text-sm">2-4 pers.</p>
                  </div>
                </div>
                <div class="flex items-center text-gray-600">
                  <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-ruler-combined text-purple-600"></i>
                  </div>
                  <div>
                    <p class="text-xs text-gray-500">Surface</p>
                    <p class="font-semibold text-sm">45-60m²</p>
                  </div>
                </div>
              </div>
              
              <!-- Amenities Icons -->
              <div class="flex items-center gap-3 mb-6 text-gray-400 text-sm">
                <i class="fas fa-wifi" title="Wi-Fi gratuit"></i>
                <i class="fas fa-tv" title="TV écran plat"></i>
                <i class="fas fa-snowflake" title="Climatisation"></i>
                <i class="fas fa-bath" title="Salle de bain luxe"></i>
                <i class="fas fa-concierge-bell" title="Room service"></i>
              </div>
              
              <!-- CTA Button -->
              <a href="{{ route('chambres.show', $chambre->id) }}#reservation" class="group/btn w-full inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-4 rounded-xl font-bold hover:shadow-2xl hover:shadow-blue-500/50 transform hover:-translate-y-1 transition-all duration-300">  
                <i class="fas fa-calendar-check mr-2 group-hover/btn:rotate-12 transition-transform"></i>
                Voir détails & Réserver
                <i class="fas fa-arrow-right ml-2 group-hover/btn:translate-x-1 transition-transform"></i>
              </a>
            </div>
          </div>
          @empty
          <!-- Empty State Modern -->
          <div class="col-span-3">
            <div class="text-center py-20 bg-white rounded-3xl shadow-xl border border-gray-100">
              <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-bed text-4xl text-gray-400"></i>
              </div>
              <h3 class="text-3xl font-serif font-bold text-gray-700 mb-3">Aucune chambre disponible</h3>
              <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">
                Toutes nos chambres sont actuellement réservées. Revenez bientôt pour découvrir nos offres exceptionnelles.
              </p>
              <a href="#contact" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition">
                <i class="fas fa-envelope mr-2"></i>
                Être notifié des disponibilités
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>
          @endforelse
        </div>
        
        <!-- View All CTA -->
        @if($chambres && $chambres->count() > 0)
        <div class="text-center mt-16">
          <a href="{{ route('chambres') }}" 
             class="inline-flex items-center bg-white text-blue-900 border-2 border-blue-900 px-10 py-5 rounded-xl font-bold text-lg hover:bg-blue-900 hover:text-white shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <i class="fas fa-th-large mr-3"></i>
            Voir toutes nos chambres
            <span class="ml-3 bg-blue-100 text-blue-900 px-3 py-1 rounded-full text-sm font-bold">{{$chambres->count()}}</span>
          </a>
        </div>
        @endif
      </div>
    </section>

    <!-- Events/Video Section -->
    @if($evenements && $evenements->count() > 0)
    <section class="py-20 bg-linear-to-r from-blue-50 to-purple-50">
      <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <h2 class="text-4xl font-serif font-bold mb-6">Événements & Activités</h2>
          <p class="text-gray-600 text-lg">Découvrez nos événements exclusifs et expériences uniques</p>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <!-- Video/Event Highlight -->
          <div class="relative rounded-2xl overflow-hidden shadow-xl">
            @if($evenements->first()->background_image)
              <img src="{{url('storage/' . $evenements->first()->background_image)}}" 
                   alt="{{$evenements->first()->nom_evenement}}" 
                   class="w-full h-96 object-cover">
            @else
              <div class="w-full h-96 bg-linear-to-br from-blue-500 to-purple-600"></div>
            @endif
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
              <a href="{{ $evenements->first()->url_video ?? '#' }}" class="video-play-button"></a>
            </div>
          </div>
          
          <!-- Event Details -->
          <div>
            <h3 class="text-3xl font-serif font-bold mb-6">{{ $evenements->first()->titre_video ?? $evenements->first()->nom_evenement }}</h3>
            <p class="text-gray-600 mb-8 text-lg">{{ $evenements->first()->description ?? 'Venez vivre une expérience inoubliable dans notre cadre exceptionnel' }}</p>
            
            <div class="space-y-4 mb-8">
              @if($evenements->first()->date_debut)
              <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                  <i class="fas fa-calendar text-blue-600"></i>
                </div>
                <div>
                  <p class="font-semibold">Date</p>
                  <p class="text-gray-600">{{ \Carbon\Carbon::parse($evenements->first()->date_debut)->format('d M Y') }}</p>
                </div>
              </div>
              @endif
              
              @if($evenements->first()->capacite_maximum)
              <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                  <i class="fas fa-users text-purple-600"></i>
                </div>
                <div>
                  <p class="font-semibold">Capacité</p>
                  <p class="text-gray-600">{{ $evenements->first()->capacite_maximum }} places disponibles</p>
                </div>
              </div>
              @endif
              
              @if($evenements->first()->prix_participation)
              <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                  <i class="fas fa-tag text-green-600"></i>
                </div>
                <div>
                  <p class="font-semibold">Tarif</p>
                  <p class="text-gray-600">{{ number_format($evenements->first()->prix_participation, 2) }}€ par personne</p>
                </div>
              </div>
              @endif
            </div>
            
            <a href="{{ route('evenements.show', $evenements->first()->id) }}#participation" class="inline-flex items-center gradient-bg text-white px-8 py-4 rounded-lg font-semibold hover:opacity-90 transition duration-300">
              Participer à l'événement
              <i class="fas fa-arrow-right ml-3"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
    @endif

    <!-- Restaurant Section -->
    @if($menus && $menus->count() > 0)
    <section class="py-20 bg-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-6">
            <i class="fas fa-utensils text-2xl text-yellow-600"></i>
          </div>
          <h2 class="text-4xl font-serif font-bold mb-6">Notre Restaurant</h2>
          <p class="text-gray-300 text-lg">Découvrez une cuisine gastronomique signée par nos chefs étoilés</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach($menus->take(3) as $menu)
          <div class="bg-gray-800 rounded-2xl overflow-hidden hover-lift">
            <div class="h-56 overflow-hidden">
              @if($menu->photo_article)
                <img src="{{url('storage/' . $menu->photo_article)}}" 
                     alt="{{$menu->nom_article}}" 
                     class="w-full h-full object-cover transition duration-500 hover:scale-110">
              @else
                <div class="w-full h-full bg-linear-to-br from-yellow-600 to-red-600"></div>
              @endif
            </div>
            <div class="p-6">
              <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-serif font-bold">{{$menu->nom_article}}</h3>
                <span class="text-2xl font-bold text-yellow-400">{{number_format($menu->prix, 2)}}€</span>
              </div>
              <p class="text-gray-300 mb-6">{{$menu->description ?? 'Délicieux plat préparé avec les meilleurs ingrédients'}}</p>
              <div class="flex items-center justify-between">
                <span class="px-3 py-1 bg-gray-700 rounded-full text-sm">
                  {{$menu->type ?? 'Spécialité'}}
                </span>
                <a href="#" class="text-yellow-400 hover:text-yellow-300 font-semibold flex items-center">
                  Commander <i class="fas fa-arrow-right ml-2"></i>
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    <!-- Pool Section -->
    @if($piscine)
    <section class="py-20 bg-linear-to-b from-white to-blue-50">
      <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-6">
            <i class="fas fa-swimming-pool text-2xl text-blue-600"></i>
          </div>
          <h2 class="text-4xl font-serif font-bold mb-6">Piscine & Espace Détente</h2>
          <p class="text-gray-600 text-lg">Un oasis de tranquillité au cœur de notre complexe</p>
        </div>
        
        <div class="mb-12">
          <div class="relative rounded-2xl overflow-hidden shadow-xl">
            <!-- Pool Carousel -->
            <div class="swiper-container">
              <div class="swiper-wrapper">
                @forelse($photos as $photo)
                <div class="swiper-slide">
                  <img src="{{url('storage/' . $photo->photo_path)}}" 
                       alt="{{$piscine->nom_piscine}}" 
                       class="w-full h-96 object-cover">
                </div>
                @empty
                <div class="swiper-slide">
                  <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                       alt="Piscine" 
                       class="w-full h-96 object-cover">
                </div>
                @endforelse
              </div>
            </div>
            
            <!-- Overlay with CTA -->
            <div class="absolute inset-0 bg-linear-to-t from-black via-transparent to-transparent opacity-60"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center">
                <h3 class="text-4xl font-serif font-bold text-white mb-6">{{$piscine->nom_piscine}}</h3>
                <a href="{{ route('piscine.details') }}#reservation" class="inline-flex items-center bg-white text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-50 transition duration-300">
                  <i class="fas fa-calendar-check mr-3"></i>
                  Réserver une session
                </a>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Pool Features -->
        <div class="grid md:grid-cols-3 gap-8">
          <div class="text-center p-6 bg-white rounded-xl shadow-lg">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-temperature-high text-2xl text-blue-600"></i>
            </div>
            <h4 class="text-xl font-semibold mb-3">Chauffée toute l'année</h4>
            <p class="text-gray-600">Profitez de la piscine quelle que soit la saison</p>
          </div>
          <div class="text-center p-6 bg-white rounded-xl shadow-lg">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-clock text-2xl text-blue-600"></i>
            </div>
            <h4 class="text-xl font-semibold mb-3">Accès 24h/24</h4>
            <p class="text-gray-600">Accès illimité pour nos clients résidents</p>
          </div>
          <div class="text-center p-6 bg-white rounded-xl shadow-lg">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-concierge-bell text-2xl text-blue-600"></i>
            </div>
            <h4 class="text-xl font-semibold mb-3">Service à la demande</h4>
            <p class="text-gray-600">Rafraîchissements et en-cas disponibles</p>
          </div>
        </div>
      </div>
    </section>
    @endif

    <!-- Conference Rooms Section -->
    @if($salles && $salles->count() > 0)
    <section class="py-24 bg-gradient-to-b from-white via-gray-50 to-purple-50">
      <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-20">
          <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-100 to-blue-100 text-purple-800 rounded-full mb-6 shadow-md">
            <i class="fas fa-users mr-2 text-blue-600"></i>
            <span class="font-semibold text-sm">Espaces Professionnels</span>
          </div>
          <h2 class="text-5xl md:text-6xl font-serif font-bold mb-6 leading-tight">
            Salles de <span class="gradient-text">Conférence</span>
          </h2>
          <p class="text-gray-600 text-xl leading-relaxed">Espaces modernes et équipés pour vos événements d'entreprise et réunions professionnelles</p>
        </div>
        
        <div class="space-y-8">
          @foreach($salles as $salle)
          <div class="group bg-white rounded-3xl overflow-hidden shadow-2xl hover-lift border border-gray-100">
            <div class="grid lg:grid-cols-5 gap-0">
              <!-- Image Section -->
              <div class="lg:col-span-2 relative h-80 lg:h-auto overflow-hidden">
                @if($salle->photos && $salle->photos->count() > 0)
                  <img src="{{url('storage/' . $salle->photos->first()->photo_path)}}" 
                       alt="{{$salle->nom_salle}}" 
                       class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                @else
                  <div class="w-full h-full bg-gradient-to-br from-purple-600 via-blue-600 to-purple-700 flex items-center justify-center">
                    <i class="fas fa-users text-8xl text-white opacity-30"></i>
                  </div>
                @endif
                
                <!-- Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 via-transparent to-transparent"></div>
                
                <!-- Badge Capacité -->
                <div class="absolute bottom-6 left-6 bg-white/95 backdrop-blur-sm px-5 py-3 rounded-2xl shadow-xl">
                  <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-blue-600 rounded-xl flex items-center justify-center">
                      <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div>
                      <p class="text-xs text-gray-500 font-medium">Capacité max</p>
                      <p class="text-2xl font-bold text-gray-900">{{$salle->capacite}}</p>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Content Section -->
              <div class="lg:col-span-3 p-8 lg:p-10 flex flex-col justify-between">
                <div>
                  <!-- Header -->
                  <div class="flex items-start justify-between mb-6">
                    <div class="flex-1">
                      <h3 class="text-3xl lg:text-4xl font-serif font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition">
                        {{$salle->nom_salle}}
                      </h3>
                      <p class="text-gray-600 text-lg leading-relaxed">
                        {{$salle->description ?? 'Salle moderne et entièrement équipée, parfaite pour vos événements professionnels, conférences et réunions d\'entreprise'}}
                      </p>
                    </div>
                    
                    <!-- Price Badge Modern -->
                    <div class="ml-6 bg-gradient-to-br from-purple-600 to-blue-600 text-white px-6 py-4 rounded-2xl shadow-xl text-center min-w-[140px]">
                      <p class="text-xs opacity-90 mb-1">À partir de</p>
                      <p class="text-3xl font-bold">{{number_format($salle->prix_location, 0)}}€</p>
                      <p class="text-xs opacity-90 mt-1">/jour</p>
                    </div>
                  </div>
                  
                  <!-- Equipments -->
                  @if($salle->equipements)
                  <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-2xl p-6 mb-6">
                    <div class="flex items-start">
                      <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-blue-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-check-circle text-white"></i>
                      </div>
                      <div class="flex-1">
                        <h4 class="font-bold text-gray-900 mb-2 text-lg">Équipements inclus</h4>
                        <p class="text-gray-700 leading-relaxed">{{$salle->equipements}}</p>
                      </div>
                    </div>
                  </div>
                  @endif
                  
                  <!-- Features Grid -->
                  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                      <i class="fas fa-wifi text-2xl text-purple-600 mb-2"></i>
                      <p class="text-xs font-semibold text-gray-700">Wi-Fi Haut Débit</p>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                      <i class="fas fa-tv text-2xl text-blue-600 mb-2"></i>
                      <p class="text-xs font-semibold text-gray-700">Écran HD</p>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                      <i class="fas fa-microphone text-2xl text-purple-600 mb-2"></i>
                      <p class="text-xs font-semibold text-gray-700">Audio Pro</p>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                      <i class="fas fa-coffee text-2xl text-blue-600 mb-2"></i>
                      <p class="text-xs font-semibold text-gray-700">Catering</p>
                    </div>
                  </div>
                </div>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                  <a href="{{ route('contact') }}" class="group/btn flex-1 inline-flex items-center justify-center bg-gradient-to-r from-purple-600 to-blue-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:shadow-2xl hover:shadow-purple-500/50 transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-calendar-check mr-3 text-xl group-hover/btn:rotate-12 transition-transform"></i>
                    Réserver cette salle
                    <i class="fas fa-arrow-right ml-3 group-hover/btn:translate-x-1 transition-transform"></i>
                  </a>
                  <a href="{{ route('evenements.salle.show', $salle->id) }}" class="inline-flex items-center justify-center bg-white text-purple-600 border-2 border-purple-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-purple-600 hover:text-white transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-info-circle mr-2"></i>
                    Plus d'infos
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        
        <!-- CTA Footer -->
        <div class="text-center mt-16">
          <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-3xl p-10 text-white shadow-2xl">
            <h3 class="text-3xl font-serif font-bold mb-4">Besoin d'un espace sur mesure ?</h3>
            <p class="text-lg opacity-90 mb-6 max-w-2xl mx-auto">
              Contactez notre équipe pour discuter de vos besoins spécifiques et organiser une visite de nos salles
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-purple-600 px-8 py-4 rounded-xl font-bold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
              <i class="fas fa-phone-alt mr-3"></i>
              Contactez-nous
            </a>
          </div>
        </div>
      </div>
    </section>
    @endif

    

    <!-- Section Carte -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-serif font-bold mb-4">Notre Emplacement</h2>
          <p class="text-xl text-gray-600">Trouvez-nous facilement</p>
        </div>
        <div class="max-w-6xl mx-auto">
          <div id="hs-basic-leaflet" class="h-96 rounded-2xl shadow-xl z-10"></div>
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
          <p class="text-gray-400 mb-6">Une destination touristique exceptionnelle où nature, culture et confort se rencontrent pour créer des souvenirs inoubliables.</p>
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
            <li><a href="/" class="text-gray-400 hover:text-white transition">Accueil</a></li>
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
              <span class="text-gray-400">{!! \App\Models\SiteSetting::get('adresse', '123 Avenue du Luxe<br>75008 Paris, France') !!}</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-phone text-blue-400 mr-3"></i>
              <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+12 365 5233')}}" class="text-gray-400 hover:text-white transition">{{\App\Models\SiteSetting::get('telephone_1', '+12 365 5233')}}</a>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope text-blue-400 mr-3"></i>
              <a href="mailto:{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.com')}}" class="text-gray-400 hover:text-white transition">{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.com')}}</a>
            </div>
          </div>
          
          <div class="mt-8">
            <h5 class="font-semibold mb-4">Newsletter</h5>
            <div class="flex">
              <input type="email" placeholder="Votre email" class="bg-gray-800 text-white px-4 py-3 rounded-l-lg w-full focus:outline-none">
              <button class="gradient-bg px-4 py-3 rounded-r-lg hover:opacity-90 transition">
                <i class="fas fa-paper-plane"></i>
              </button>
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
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 100) {
        navbar.classList.add('navbar-active');
      } else {
        navbar.classList.remove('navbar-active');
      }
    });
    
    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
    
    // Initialize Swiper for pool section
    if (typeof Swiper !== 'undefined') {
      new Swiper('.swiper-container', {
        loop: true,
        autoplay: {
          delay: 3000,
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
      });
    }
  </script>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  
  <script>
    // Initialiser la carte Leaflet
    if (document.getElementById('hs-basic-leaflet')) {
      // Coordonnées par défaut (Kinshasa, RDC) - à modifier selon votre adresse
      var map = L.map('hs-basic-leaflet').setView([-4.3276, 15.3136], 13);
      
      // Ajouter les tuiles OpenStreetMap
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
      }).addTo(map);
      
      // Ajouter un marqueur
      var marker = L.marker([-4.3276, 15.3136]).addTo(map);
      marker.bindPopup('<b>Ada Cristal</b><br>Luxury Hotel & Resort').openPopup();
    }
  </script>
</body>
</html>