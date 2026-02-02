<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Nos Chambres - Ada Cristal</title>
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
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3">
          <img src="{{url('storage/' . \App\Models\SiteSetting::getLogo())}}" alt="Ada Cristal" class="h-10">
        </a>
        
        <!-- Desktop menu -->
        <div class="hidden lg:flex items-center space-x-8">
          <a href="{{ route('home') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Accueil</a>
          <a href="{{ route('about') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">À propos</a>
          <a href="{{ route('chambres') }}" class="font-medium text-blue-900">Chambres</a>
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
      <a href="{{ route('chambres') }}" class="text-xl font-medium text-blue-900">Chambres</a>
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
    <section class="relative py-20 md:py-32 bg-gradient-to-r from-blue-50 to-purple-50">
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-200 rounded-full opacity-20"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-200 rounded-full opacity-20"></div>
      </div>
      <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
          <h1 class="text-4xl md:text-6xl font-serif font-bold mb-6">
            Nos <span class="gradient-text">Chambres & Suites</span>
          </h1>
          <p class="text-xl text-gray-600 mb-8">
            Découvrez nos espaces élégants conçus pour votre confort absolu
          </p>
        </div>
      </div>
    </section>

    <!-- Chambres Section -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          @forelse($chambres as $chambre)
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="relative h-72 overflow-hidden">
              @if($chambre->photos && $chambre->photos->count() > 0)
                <img src="{{url('storage/' . $chambre->photos->first()->chemin_fichier)}}" 
                     alt="{{$chambre->type_chambre}}" 
                     class="w-full h-full object-cover transition duration-500 hover:scale-110">
              @else
                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                  <i class="fas fa-bed text-6xl text-white opacity-50"></i>
                </div>
              @endif
              <div class="absolute top-4 right-4 bg-white px-4 py-2 rounded-lg shadow">
                <span class="font-bold text-lg text-blue-900">{{number_format($chambre->prix_nuit, 2)}}€</span>
                <span class="text-sm text-gray-500">/nuit</span>
              </div>
              @if($chambre->disponibilite)
                <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                  Disponible
                </div>
              @else
                <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                  Réservée
                </div>
              @endif
            </div>
            <div class="p-6">
              <h3 class="text-2xl font-serif font-bold mb-3">{{$chambre->type_chambre}}</h3>
              <p class="text-gray-600 mb-6">{{$chambre->description ?? 'Chambre élégante avec toutes les commodités modernes'}}</p>
              
              <div class="space-y-3 mb-6">
                <div class="flex items-center text-gray-600">
                  <i class="fas fa-user-friends text-blue-600 mr-3"></i>
                  <span>Capacité: <strong>{{$chambre->capacite_personnes ?? 2}}</strong> personnes</span>
                </div>
                <div class="flex items-center text-gray-600">
                  <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                  <span>Surface: <strong>{{$chambre->surface ?? 45}}</strong> m²</span>
                </div>
                @if($chambre->vue)
                <div class="flex items-center text-gray-600">
                  <i class="fas fa-mountain text-blue-600 mr-3"></i>
                  <span>Vue: <strong>{{$chambre->vue}}</strong></span>
                </div>
                @endif
              </div>
              
              <div class="flex gap-2">
                <a href="{{ route('chambres.show', $chambre->id) }}" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition text-center">
                  <i class="fas fa-eye mr-2"></i>
                  Voir détails
                </a>
                @if($chambre->disponibilite)
                  <a href="{{ route('chambres.show', $chambre->id) }}#reservation" class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition text-center">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Réserver
                  </a>
                @endif
              </div>
            </div>
          </div>
          @empty
          <div class="col-span-3 text-center py-20">
            <i class="fas fa-bed text-6xl text-gray-300 mb-6"></i>
            <h3 class="text-3xl font-semibold text-gray-500 mb-3">Aucune chambre disponible</h3>
            <p class="text-gray-400 text-lg">Veuillez revenir plus tard pour découvrir nos offres</p>
          </div>
          @endforelse
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Besoin d'aide pour choisir ?</h2>
          <p class="text-xl opacity-90 mb-10">
            Notre équipe est à votre disposition pour vous aider à trouver la chambre parfaite pour votre séjour
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              Nous contacter
            </a>
            <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+12 365 5233')}}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-semibold text-lg transition duration-300">
              <i class="fas fa-phone mr-2"></i>
              Appeler maintenant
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
            <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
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
  </script>
</body>
</html>
