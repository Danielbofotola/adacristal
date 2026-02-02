<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Contact - Ada Cristal</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    
    .hover-lift {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="text-gray-800 bg-gray-50">
  <!-- Header -->
  <header class="fixed w-full z-50 bg-white shadow-md">
    <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-purple-900 text-white py-3 hidden lg:block">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center text-sm">
          <div class="flex items-center space-x-8">
            <div class="flex items-center space-x-2">
              <i class="fas fa-phone-alt text-blue-300"></i>
              <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+243123456789')}}" class="font-medium">{{\App\Models\SiteSetting::get('telephone_1', '+243 123 456 789')}}</a>
            </div>
            <div class="flex items-center space-x-2">
              <i class="fas fa-envelope text-blue-300"></i>
              <a href="mailto:{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.cd')}}" class="font-medium">{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.cd')}}</a>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-facebook-f text-sm"></i>
            </a>
            <a href="#" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
              <i class="fab fa-instagram text-sm"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    
    <nav class="bg-white/95 backdrop-blur-md shadow-lg py-4">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center">
          <a href="{{ route('home') }}" class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
              <i class="fas fa-gem text-white text-xl"></i>
            </div>
            <div class="hidden md:block">
              <h1 class="font-serif font-bold text-2xl gradient-text leading-none">ADA CRISTAL</h1>
              <p class="text-xs text-gray-500 font-medium">Luxury Hotel & Resort</p>
            </div>
          </a>
          
          <div class="hidden lg:flex items-center space-x-1">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 transition">
              <i class="fas fa-home mr-2"></i>Accueil
            </a>
            <a href="{{ route('about') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 transition">
              <i class="fas fa-info-circle mr-2"></i>À propos
            </a>
            <a href="{{ route('chambres') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 transition">
              <i class="fas fa-bed mr-2"></i>Chambres
            </a>
            <a href="{{ route('contact') }}" class="px-4 py-2 rounded-lg font-medium text-blue-900 bg-blue-50 transition">
              <i class="fas fa-envelope mr-2"></i>Contact
            </a>
          </div>
          
          <div class="hidden lg:flex items-center">
            <a href="{{ route('chambres') }}" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-2xl transition">
              <i class="fas fa-calendar-check mr-2"></i>
              Réserver
            </a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="pt-32 pb-20">
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 to-purple-600 text-white py-20 mb-20">
      <div class="container mx-auto px-4 text-center">
        <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full mb-6">
          <i class="fas fa-envelope mr-2"></i>
          <span class="font-semibold">Contactez-nous</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-serif font-bold mb-6">Nous sommes à votre écoute</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto">
          Une question ? Un besoin particulier ? Notre équipe est disponible 24h/24 pour vous répondre
        </p>
      </div>
    </section>

    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-12 mb-20">
        <!-- Contact Cards -->
        <div class="bg-white rounded-3xl shadow-xl p-8 hover-lift">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
            <i class="fas fa-phone-alt text-3xl text-white"></i>
          </div>
          <h3 class="text-2xl font-serif font-bold mb-4">Téléphone</h3>
          <p class="text-gray-600 mb-4">Disponible 24h/24, 7j/7</p>
          <a href="tel:{{\App\Models\SiteSetting::get('telephone_1', '+243123456789')}}" class="text-blue-600 font-bold text-lg hover:text-blue-700 transition">
            {{\App\Models\SiteSetting::get('telephone_1', '+243 123 456 789')}}
          </a>
          @if(\App\Models\SiteSetting::get('telephone_2'))
          <br>
          <a href="tel:{{\App\Models\SiteSetting::get('telephone_2')}}" class="text-blue-600 font-bold text-lg hover:text-blue-700 transition">
            {{\App\Models\SiteSetting::get('telephone_2')}}
          </a>
          @endif
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8 hover-lift">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
            <i class="fas fa-envelope text-3xl text-white"></i>
          </div>
          <h3 class="text-2xl font-serif font-bold mb-4">Email</h3>
          <p class="text-gray-600 mb-4">Réponse sous 24h</p>
          <a href="mailto:{{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.cd')}}" class="text-blue-600 font-bold text-lg hover:text-blue-700 transition break-all">
            {{\App\Models\SiteSetting::get('email_1', 'contact@adacristal.cd')}}
          </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8 hover-lift">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
            <i class="fas fa-map-marker-alt text-3xl text-white"></i>
          </div>
          <h3 class="text-2xl font-serif font-bold mb-4">Adresse</h3>
          <p class="text-gray-600 mb-4">Venez nous rendre visite</p>
          <p class="text-gray-700 font-semibold leading-relaxed">
            {!! \App\Models\SiteSetting::get('adresse', '123 Avenue du Luxe<br>Kinshasa, RDC') !!}
          </p>
        </div>
      </div>

      <div class="grid lg:grid-cols-2 gap-12 mb-20">
        <!-- Contact Form -->
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12">
          <h2 class="text-3xl font-serif font-bold mb-6">Envoyez-nous un message</h2>
          <p class="text-gray-600 mb-8">Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
          
          <!-- Error Messages -->
          @if ($errors->any())
          <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
            <div class="flex items-start">
              <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-1"></i>
              <div class="flex-1">
                <p class="font-semibold text-red-800 mb-2">Erreur lors de l'envoi</p>
                <ul class="space-y-1">
                  @foreach ($errors->all() as $error)
                    <li class="text-red-700 text-sm">{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
          @endif
          
          <form action="{{ route('contact.envoyer') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Nom complet -->
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-user mr-2 text-blue-600"></i>Nom complet *
              </label>
              <input type="text" name="nom_complet" value="{{old('nom_complet')}}" required
                     class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            
            <!-- Email -->
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope mr-2 text-blue-600"></i>Email *
              </label>
              <input type="email" name="email" value="{{old('email')}}" required
                     class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            
            <!-- Téléphone -->
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-phone mr-2 text-blue-600"></i>Téléphone
              </label>
              <input type="tel" name="telephone" value="{{old('telephone')}}"
                     class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            
            <!-- Sujet -->
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-tag mr-2 text-blue-600"></i>Sujet *
              </label>
              <select name="sujet" required
                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <option value="">Sélectionner un sujet</option>
                <option value="Réservation" {{old('sujet') == 'Réservation' ? 'selected' : ''}}>Réservation</option>
                <option value="Information" {{old('sujet') == 'Information' ? 'selected' : ''}}>Demande d'information</option>
                <option value="Événement" {{old('sujet') == 'Événement' ? 'selected' : ''}}>Organisation d'événement</option>
                <option value="Service" {{old('sujet') == 'Service' ? 'selected' : ''}}>Services & équipements</option>
                <option value="Réclamation" {{old('sujet') == 'Réclamation' ? 'selected' : ''}}>Réclamation</option>
                <option value="Autre" {{old('sujet') == 'Autre' ? 'selected' : ''}}>Autre</option>
              </select>
            </div>
            
            <!-- Message -->
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-comment mr-2 text-blue-600"></i>Message *
              </label>
              <textarea name="message" rows="6" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-none">{{old('message')}}</textarea>
              <p class="text-xs text-gray-500 mt-1">Maximum 2000 caractères</p>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full gradient-bg text-white py-4 rounded-xl font-bold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 flex items-center justify-center">
              <i class="fas fa-paper-plane mr-3"></i>
              Envoyer le message
              <i class="fas fa-arrow-right ml-3"></i>
            </button>
            
            <p class="text-xs text-gray-500 text-center">
              <i class="fas fa-lock mr-1"></i>
              Vos informations sont sécurisées et confidentielles
            </p>
          </form>
        </div>

        <!-- Map & Additional Info -->
        <div class="space-y-8">
          <!-- Map -->
          <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div id="contact-map" class="h-96"></div>
          </div>

          <!-- Horaires -->
          <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-3xl shadow-xl p-8 text-white">
            <h3 class="text-2xl font-serif font-bold mb-6">Horaires d'ouverture</h3>
            <div class="space-y-4">
              <div class="flex justify-between items-center pb-4 border-b border-white/20">
                <span class="font-semibold">Réception</span>
                <span>24h/24 - 7j/7</span>
              </div>
              <div class="flex justify-between items-center pb-4 border-b border-white/20">
                <span class="font-semibold">Restaurant</span>
                <span>06:00 - 23:00</span>
              </div>
              <div class="flex justify-between items-center pb-4 border-b border-white/20">
                <span class="font-semibold">Piscine</span>
                <span>06:00 - 22:00</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="font-semibold">Spa</span>
                <span>09:00 - 20:00</span>
              </div>
            </div>
          </div>

          <!-- Social Media -->
          <div class="bg-white rounded-3xl shadow-xl p-8">
            <h3 class="text-2xl font-serif font-bold mb-6">Suivez-nous</h3>
            <div class="flex space-x-4">
              <a href="#" class="w-14 h-14 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center text-white hover:shadow-xl transform hover:scale-110 transition">
                <i class="fab fa-facebook-f text-xl"></i>
              </a>
              <a href="#" class="w-14 h-14 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center text-white hover:shadow-xl transform hover:scale-110 transition">
                <i class="fab fa-instagram text-xl"></i>
              </a>
              <a href="#" class="w-14 h-14 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center text-white hover:shadow-xl transform hover:scale-110 transition">
                <i class="fab fa-twitter text-xl"></i>
              </a>
              <a href="#" class="w-14 h-14 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center text-white hover:shadow-xl transform hover:scale-110 transition">
                <i class="fab fa-linkedin-in text-xl"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
      <div class="text-center">
        <p class="text-gray-400">© 2024 Ada Cristal. Tous droits réservés.</p>
      </div>
    </div>
  </footer>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  
  <script>
    // Initialize Leaflet map
    if (document.getElementById('contact-map')) {
      var map = L.map('contact-map').setView([-4.3276, 15.3136], 13);
      
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
      }).addTo(map);
      
      var marker = L.marker([-4.3276, 15.3136]).addTo(map);
      marker.bindPopup('<b>Ada Cristal</b><br>Luxury Hotel & Resort').openPopup();
    }
  </script>
</body>
</html>
