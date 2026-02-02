<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Boîte de Nuit - Ada Cristal</title>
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

    .pulse-animation {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }
  </style>
</head>
<body class="text-gray-800">
  <!-- Header -->
  <header class="fixed w-full z-50 transition-all duration-300 bg-black/90 backdrop-blur-md">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <a href="/" class="flex items-center space-x-3">
          <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
        </a>
        
        <div class="hidden lg:flex items-center space-x-8">
          <a href="{{ route('home') }}" class="font-medium text-white hover:text-purple-400 transition">Accueil</a>
          <a href="{{ route('about') }}" class="font-medium text-white hover:text-purple-400 transition">À propos</a>
          <a href="{{ route('chambres') }}" class="font-medium text-white hover:text-purple-400 transition">Chambres</a>
          <a href="{{ route('galerie') }}" class="font-medium text-white hover:text-purple-400 transition">Galerie</a>
          <a href="{{ route('services') }}" class="font-medium text-white hover:text-purple-400 transition">Services</a>
          <a href="{{ route('contact') }}" class="font-medium text-white hover:text-purple-400 transition">Contact</a>
        </div>
        
        <div class="flex items-center space-x-4">
          <a href="#reservation" class="hidden md:inline-block gradient-bg text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition duration-300">
            Réserver
          </a>
          <button class="lg:hidden text-white" id="mobile-menu-button">
            <i class="fas fa-bars text-2xl"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile menu -->
  <div class="fixed inset-0 bg-black z-50 hidden flex-col p-6" id="mobile-menu">
    <div class="flex justify-between items-center mb-8">
      <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
      <button id="close-mobile-menu" class="text-white">
        <i class="fas fa-times text-2xl"></i>
      </button>
    </div>
    <div class="flex flex-col space-y-6">
      <a href="{{ route('home') }}" class="text-xl font-medium text-white">Accueil</a>
      <a href="{{ route('about') }}" class="text-xl font-medium text-white">À propos</a>
      <a href="{{ route('chambres') }}" class="text-xl font-medium text-white">Chambres</a>
      <a href="{{ route('galerie') }}" class="text-xl font-medium text-white">Galerie</a>
      <a href="{{ route('services') }}" class="text-xl font-medium text-white">Services</a>
      <a href="{{ route('contact') }}" class="text-xl font-medium text-white">Contact</a>
    </div>
    <div class="mt-auto pt-8 border-t border-gray-700">
      <a href="#reservation" class="block w-full gradient-bg text-white py-3 rounded-lg font-semibold text-center">
        Réserver maintenant
      </a>
    </div>
  </div>

  <main class="pt-20">
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1566737236500-c8ac43014a67?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/50 to-black/80"></div>
        <div class="absolute inset-0 bg-purple-900/30"></div>
      </div>
      
      <div class="relative z-10 text-center text-white px-4">
        <div class="pulse-animation mb-8">
          <i class="fas fa-music text-6xl text-purple-400"></i>
        </div>
        <h1 class="text-6xl md:text-8xl font-serif font-bold mb-6">Boîte de Nuit</h1>
        <p class="text-xl md:text-3xl mb-12 max-w-3xl mx-auto font-light">
          La destination nightlife incontournable de la ville
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="#evenements" class="gradient-bg text-white px-10 py-5 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
            <i class="fas fa-calendar-alt mr-2"></i>
            Prochains événements
          </a>
          <a href="#vip" class="border-2 border-white text-white px-10 py-5 rounded-lg font-semibold text-lg hover:bg-white hover:text-black transition duration-300">
            <i class="fas fa-crown mr-2"></i>
            Espace VIP
          </a>
        </div>
      </div>

      <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i class="fas fa-chevron-down text-white text-3xl"></i>
      </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-black text-white py-4">
      <div class="container mx-auto px-4">
        <div class="flex items-center text-sm text-gray-400">
          <a href="{{ route('home') }}" class="hover:text-purple-400">Accueil</a>
          <i class="fas fa-chevron-right mx-3 text-xs"></i>
          <a href="{{ route('services') }}" class="hover:text-purple-400">Services</a>
          <i class="fas fa-chevron-right mx-3 text-xs"></i>
          <span class="text-purple-400">Boîte de Nuit</span>
        </div>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20 bg-gradient-to-b from-black to-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-5xl font-serif font-bold mb-6">L'Expérience Ultime</h2>
          <p class="text-xl leading-relaxed mb-8 text-gray-300">
            Plongez dans l'univers électrisant de notre nightclub où musique, lumières et ambiance se fusionnent 
            pour créer des nuits inoubliables. Avec nos DJ internationaux, notre système son de dernière génération 
            et nos espaces VIP exclusifs, chaque soirée devient une célébration.
          </p>
          <div class="grid md:grid-cols-4 gap-8 mt-12">
            <div class="text-center">
              <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-4xl text-white"></i>
              </div>
              <h3 class="font-bold text-2xl mb-2">500+</h3>
              <p class="text-gray-400">Capacité</p>
            </div>
            <div class="text-center">
              <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-compact-disc text-4xl text-white"></i>
              </div>
              <h3 class="font-bold text-2xl mb-2">Top DJs</h3>
              <p class="text-gray-400">Internationaux</p>
            </div>
            <div class="text-center">
              <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-volume-up text-4xl text-white"></i>
              </div>
              <h3 class="font-bold text-2xl mb-2">Sound System</h3>
              <p class="text-gray-400">Premium</p>
            </div>
            <div class="text-center">
              <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-crown text-4xl text-white"></i>
              </div>
              <h3 class="font-bold text-2xl mb-2">VIP</h3>
              <p class="text-gray-400">Lounges exclusifs</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Espaces -->
    <section class="py-20 bg-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-5xl font-serif font-bold mb-4">Nos Espaces</h2>
          <p class="text-xl text-gray-400">Chaque zone une ambiance unique</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <div class="bg-black rounded-2xl overflow-hidden shadow-2xl hover-lift">
            <div class="h-72 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1571266028243-d220c6e2a4d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
            <div class="p-8">
              <h3 class="text-3xl font-serif font-bold mb-4">Main Floor</h3>
              <p class="text-gray-400 mb-6">
                La piste principale avec écran LED géant, effets spéciaux et système son immersif. 
                C'est ici que l'énergie est à son maximum.
              </p>
              <ul class="space-y-2 text-gray-300">
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Piste de danse 300m²
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  LED wall 15m²
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Effets laser & pyrotechnie
                </li>
              </ul>
            </div>
          </div>

          <div class="bg-black rounded-2xl overflow-hidden shadow-2xl hover-lift">
            <div class="h-72 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
            <div class="p-8">
              <h3 class="text-3xl font-serif font-bold mb-4">Lounge VIP</h3>
              <p class="text-gray-400 mb-6">
                Espaces privatifs avec vue sur la piste, service de bouteilles premium et 
                accès prioritaire. L'exclusivité à l'état pur.
              </p>
              <ul class="space-y-2 text-gray-300">
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  12 salons privés
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Service dédié
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Vue panoramique
                </li>
              </ul>
            </div>
          </div>

          <div class="bg-black rounded-2xl overflow-hidden shadow-2xl hover-lift">
            <div class="h-72 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
            <div class="p-8">
              <h3 class="text-3xl font-serif font-bold mb-4">Rooftop Bar</h3>
              <p class="text-gray-400 mb-6">
                Notre bar en terrasse offre une pause rafraîchissante avec vue sur la ville. 
                Idéal pour prendre l'air entre deux danses.
              </p>
              <ul class="space-y-2 text-gray-300">
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Vue sur la ville
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Bar cocktails premium
                </li>
                <li class="flex items-center">
                  <i class="fas fa-check-circle text-purple-500 mr-3"></i>
                  Espace chill-out
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Événements -->
    <section class="py-20 bg-black text-white" id="evenements">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-5xl font-serif font-bold mb-4">Événements à venir</h2>
          <p class="text-xl text-gray-400">Les meilleures soirées de la ville</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
          <!-- Event 1 -->
          <div class="bg-gradient-to-br from-purple-900 to-indigo-900 rounded-2xl p-8 shadow-2xl hover-lift">
            <div class="flex justify-between items-start mb-6">
              <div>
                <span class="inline-block bg-red-500 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">SAMEDI</span>
                <h3 class="text-3xl font-bold mb-2">DJ International Night</h3>
                <p class="text-gray-300">Avec DJ Snake</p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">15</div>
                <div class="text-gray-300">FÉV</div>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Une nuit exceptionnelle avec le célèbre DJ Snake pour un show électro inoubliable.
            </p>
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-400">
                <i class="fas fa-clock mr-2"></i>23h00 - 05h00
              </div>
              <a href="#reservation" class="bg-white text-purple-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Réserver
              </a>
            </div>
          </div>

          <!-- Event 2 -->
          <div class="bg-gradient-to-br from-pink-900 to-red-900 rounded-2xl p-8 shadow-2xl hover-lift">
            <div class="flex justify-between items-start mb-6">
              <div>
                <span class="inline-block bg-yellow-500 text-black px-4 py-1 rounded-full text-sm font-bold mb-3">VENDREDI</span>
                <h3 class="text-3xl font-bold mb-2">Ladies Night</h3>
                <p class="text-gray-300">Entrée gratuite pour les dames</p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">21</div>
                <div class="text-gray-300">FÉV</div>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Soirée spéciale avec entrée gratuite pour les dames jusqu'à minuit et cocktails à prix réduits.
            </p>
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-400">
                <i class="fas fa-clock mr-2"></i>22h00 - 04h00
              </div>
              <a href="#reservation" class="bg-white text-pink-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Réserver
              </a>
            </div>
          </div>

          <!-- Event 3 -->
          <div class="bg-gradient-to-br from-blue-900 to-cyan-900 rounded-2xl p-8 shadow-2xl hover-lift">
            <div class="flex justify-between items-start mb-6">
              <div>
                <span class="inline-block bg-green-500 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">SAMEDI</span>
                <h3 class="text-3xl font-bold mb-2">Afrobeat Party</h3>
                <p class="text-gray-300">100% Afro vibes</p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">28</div>
                <div class="text-gray-300">FÉV</div>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              La meilleure soirée Afrobeat de la ville avec DJ Spinall en guest.
            </p>
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-400">
                <i class="fas fa-clock mr-2"></i>23h00 - 05h00
              </div>
              <a href="#reservation" class="bg-white text-cyan-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Réserver
              </a>
            </div>
          </div>

          <!-- Event 4 -->
          <div class="bg-gradient-to-br from-orange-900 to-yellow-900 rounded-2xl p-8 shadow-2xl hover-lift">
            <div class="flex justify-between items-start mb-6">
              <div>
                <span class="inline-block bg-purple-500 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">DIMANCHE</span>
                <h3 class="text-3xl font-bold mb-2">Sunday Brunch & Day Party</h3>
                <p class="text-gray-300">De 14h à 22h</p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">02</div>
                <div class="text-gray-300">MAR</div>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Brunch chic suivi d'une soirée day party pour terminer le weekend en beauté.
            </p>
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-400">
                <i class="fas fa-clock mr-2"></i>14h00 - 22h00
              </div>
              <a href="#reservation" class="bg-white text-orange-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Réserver
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VIP Tables -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black text-white" id="vip">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-5xl font-serif font-bold mb-4">Tables VIP</h2>
          <p class="text-xl text-gray-400">L'expérience premium</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <!-- Bronze -->
          <div class="bg-gradient-to-b from-orange-900/30 to-black border-2 border-orange-600 rounded-2xl p-8 text-center hover-lift">
            <div class="mb-6">
              <i class="fas fa-medal text-5xl text-orange-400 mb-4"></i>
              <h3 class="text-2xl font-bold mb-2">Bronze</h3>
              <p class="text-gray-400">Table standard</p>
            </div>
            <div class="text-4xl font-bold mb-6">50,000 <span class="text-xl">FC</span></div>
            <ul class="space-y-3 mb-8 text-left">
              <li class="flex items-center">
                <i class="fas fa-check text-orange-400 mr-3"></i>
                Table pour 4 personnes
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-orange-400 mr-3"></i>
                1 bouteille incluse
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-orange-400 mr-3"></i>
                Accès prioritaire
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-orange-400 mr-3"></i>
                Service dédié
              </li>
            </ul>
            <a href="#reservation" class="block w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-lg font-semibold transition">
              Réserver
            </a>
          </div>

          <!-- Silver -->
          <div class="bg-gradient-to-b from-gray-500/30 to-black border-2 border-gray-400 rounded-2xl p-8 text-center hover-lift transform scale-105">
            <div class="absolute top-0 right-0 bg-purple-600 text-white px-4 py-1 rounded-bl-xl rounded-tr-xl text-sm font-bold">
              POPULAIRE
            </div>
            <div class="mb-6">
              <i class="fas fa-medal text-5xl text-gray-300 mb-4"></i>
              <h3 class="text-2xl font-bold mb-2">Silver</h3>
              <p class="text-gray-400">Table premium</p>
            </div>
            <div class="text-4xl font-bold mb-6">100,000 <span class="text-xl">FC</span></div>
            <ul class="space-y-3 mb-8 text-left">
              <li class="flex items-center">
                <i class="fas fa-check text-gray-300 mr-3"></i>
                Table pour 6 personnes
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-gray-300 mr-3"></i>
                2 bouteilles incluses
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-gray-300 mr-3"></i>
                Coupe-file garanti
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-gray-300 mr-3"></i>
                Meilleur emplacement
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-gray-300 mr-3"></i>
                Service premium
              </li>
            </ul>
            <a href="#reservation" class="block w-full bg-gray-400 hover:bg-gray-500 text-black py-3 rounded-lg font-semibold transition">
              Réserver
            </a>
          </div>

          <!-- Gold -->
          <div class="bg-gradient-to-b from-yellow-600/30 to-black border-2 border-yellow-500 rounded-2xl p-8 text-center hover-lift">
            <div class="mb-6">
              <i class="fas fa-crown text-5xl text-yellow-400 mb-4"></i>
              <h3 class="text-2xl font-bold mb-2">Gold</h3>
              <p class="text-gray-400">Expérience VIP ultime</p>
            </div>
            <div class="text-4xl font-bold mb-6">200,000 <span class="text-xl">FC</span></div>
            <ul class="space-y-3 mb-8 text-left">
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                Salon privé 10 personnes
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                4 bouteilles premium
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                Entrée VIP privée
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                Majordome personnel
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                Vue panoramique
              </li>
              <li class="flex items-center">
                <i class="fas fa-check text-yellow-400 mr-3"></i>
                Champagne offert
              </li>
            </ul>
            <a href="#reservation" class="block w-full bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-lg font-semibold transition">
              Réserver
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Informations pratiques -->
    <section class="py-20 bg-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
          <div class="bg-black rounded-2xl shadow-2xl p-8 md:p-12">
            <h2 class="text-4xl font-serif font-bold mb-12 text-center">Informations Pratiques</h2>
            
            <div class="grid md:grid-cols-2 gap-12">
              <div>
                <h3 class="text-2xl font-bold mb-6 flex items-center">
                  <i class="fas fa-clock text-purple-500 mr-3"></i>
                  Horaires
                </h3>
                <div class="space-y-4">
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Jeudi</span>
                    <span class="font-semibold">23h00 - 04h00</span>
                  </div>
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Vendredi - Samedi</span>
                    <span class="font-semibold">23h00 - 06h00</span>
                  </div>
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Dimanche (Day Party)</span>
                    <span class="font-semibold">14h00 - 22h00</span>
                  </div>
                </div>

                <h3 class="text-2xl font-bold mb-6 mt-10 flex items-center">
                  <i class="fas fa-ticket-alt text-purple-500 mr-3"></i>
                  Tarifs Entrée
                </h3>
                <div class="space-y-3">
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Avant minuit</span>
                    <span class="font-semibold text-green-400">10,000 FC</span>
                  </div>
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Après minuit</span>
                    <span class="font-semibold">15,000 FC</span>
                  </div>
                  <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span>Événements spéciaux</span>
                    <span class="font-semibold">Variable</span>
                  </div>
                </div>
              </div>

              <div>
                <h3 class="text-2xl font-bold mb-6 flex items-center">
                  <i class="fas fa-info-circle text-purple-500 mr-3"></i>
                  Règlement
                </h3>
                <ul class="space-y-4">
                  <li class="flex items-start">
                    <i class="fas fa-id-card text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Âge minimum:</strong>
                      <p class="text-gray-400">21 ans révolus (pièce d'identité obligatoire)</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-tshirt text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Dress code:</strong>
                      <p class="text-gray-400">Smart & Chic - Pas de tongs, shorts ou survêtements</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-shield-alt text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Sécurité:</strong>
                      <p class="text-gray-400">Fouille systématique à l'entrée - Personnel de sécurité formé</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-camera text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Photos/Vidéos:</strong>
                      <p class="text-gray-400">Autorisées mais respectez la vie privée des autres clients</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-parking text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Parking:</strong>
                      <p class="text-gray-400">Parking sécurisé gratuit + service voiturier</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-credit-card text-purple-500 mr-3 mt-1"></i>
                    <div>
                      <strong>Paiement:</strong>
                      <p class="text-gray-400">Carte bancaire, espèces, mobile money</p>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Réservation -->
    <section class="py-20 bg-black text-white" id="reservation">
      <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
          <div class="text-center mb-12">
            <h2 class="text-5xl font-serif font-bold mb-4">Réserver</h2>
            <p class="text-xl text-gray-400">Tables VIP & Liste prioritaire</p>
          </div>

          <div class="bg-gradient-to-br from-purple-900/50 to-black rounded-2xl shadow-2xl p-8 border border-purple-500/30">
            <form action="#" method="POST">
              @csrf
              <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                  <label class="block text-white font-medium mb-2">Nom complet *</label>
                  <input type="text" name="nom" required class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                </div>
                <div>
                  <label class="block text-white font-medium mb-2">Téléphone *</label>
                  <input type="tel" name="telephone" required class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                </div>
              </div>

              <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                  <label class="block text-white font-medium mb-2">Type de réservation *</label>
                  <select name="type" required class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                    <option value="">Choisir</option>
                    <option value="liste">Liste prioritaire (entrée gratuite)</option>
                    <option value="bronze">Table Bronze</option>
                    <option value="silver">Table Silver</option>
                    <option value="gold">Table Gold</option>
                  </select>
                </div>
                <div>
                  <label class="block text-white font-medium mb-2">Date *</label>
                  <input type="date" name="date" required class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                </div>
              </div>

              <div class="mb-6">
                <label class="block text-white font-medium mb-2">Nombre de personnes *</label>
                <select name="personnes" required class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                  <option value="">Choisir</option>
                  <option value="2">2 personnes</option>
                  <option value="4">4 personnes</option>
                  <option value="6">6 personnes</option>
                  <option value="8">8 personnes</option>
                  <option value="10">10+ personnes</option>
                </select>
              </div>

              <div class="mb-6">
                <label class="block text-white font-medium mb-2">Demandes spéciales</label>
                <textarea name="message" rows="4" class="w-full px-4 py-3 rounded-lg bg-black/50 border border-purple-500/30 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition" placeholder="Anniversaire, enterrement de vie, demandes particulières..."></textarea>
              </div>

              <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
                <i class="fas fa-check-circle mr-2"></i>
                Confirmer la réservation
              </button>

              <p class="text-sm text-gray-400 text-center mt-4">
                * Champs obligatoires. Confirmation par SMS sous 24h.
              </p>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 gradient-bg text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Prêt pour une nuit inoubliable ?</h2>
          <p class="text-xl opacity-90 mb-10">
            Rejoignez-nous et vivez l'expérience nightlife ultime
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="bg-white text-purple-900 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              Nous contacter
            </a>
            <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+243 123 456 789')}}" class="border-2 border-white text-white hover:bg-white hover:text-purple-900 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              <i class="fas fa-phone mr-2"></i>
              Appeler maintenant
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-black text-white py-12">
    <div class="container mx-auto px-4">
      <div class="grid md:grid-cols-4 gap-8 mb-8">
        <div>
          <h4 class="text-xl font-semibold mb-6">Ada Cristal</h4>
          <p class="text-gray-400 mb-4">L'excellence hôtelière à votre service depuis plus de 10 ans.</p>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Liens rapides</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Accueil</a></li>
            <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
            <li><a href="{{ route('chambres') }}" class="text-gray-400 hover:text-white transition">Chambres</a></li>
            <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Services</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('restaurant') }}" class="text-gray-400 hover:text-white transition">Restaurant</a></li>
            <li><a href="{{ route('bar') }}" class="text-gray-400 hover:text-white transition">Bar</a></li>
            <li><a href="{{ route('boite-nuit') }}" class="text-gray-400 hover:text-white transition">Boîte de Nuit</a></li>
            <li><a href="{{ route('spa') }}" class="text-gray-400 hover:text-white transition">Spa</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-xl font-semibold mb-6">Contact</h4>
          <ul class="space-y-3 text-gray-400">
            <li class="flex items-start">
              <i class="fas fa-phone mt-1 mr-3"></i>
              <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+243 123 456 789')}}" class="hover:text-white transition">{{\App\Models\SiteSetting::get('telephone_1', '+243 123 456 789')}}</a>
            </li>
            <li class="flex items-start">
              <i class="fas fa-envelope mt-1 mr-3"></i>
              <a href="mailto:{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.com')}}" class="hover:text-white transition">{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.com')}}</a>
            </li>
          </ul>
        </div>
      </div>
      
      <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
        <p>&copy; 2026 Ada Cristal. Tous droits réservés.</p>
      </div>
    </div>
  </footer>

  <script>
    // Mobile menu
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const closeMobileMenu = document.getElementById('close-mobile-menu');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuButton?.addEventListener('click', () => {
      mobileMenu.classList.remove('hidden');
      mobileMenu.classList.add('flex');
    });

    closeMobileMenu?.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
      mobileMenu.classList.remove('flex');
    });
  </script>
</body>
</html>
