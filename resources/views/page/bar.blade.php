<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Bar & Lounge - Ada Cristal</title>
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
  <header class="fixed w-full z-50 transition-all duration-300 bg-white shadow-md">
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
    <section class="relative h-[70vh] flex items-center justify-center overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/40"></div>
      </div>
      
      <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">Bar & Lounge</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
          L'art de la mixologie dans une ambiance raffinée
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="#menu" class="gradient-bg text-white px-8 py-4 rounded-lg font-semibold hover:opacity-90 transition duration-300">
            Voir la carte
          </a>
          <a href="#reservation" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition duration-300">
            Réserver une table
          </a>
        </div>
      </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-4">
      <div class="container mx-auto px-4">
        <div class="flex items-center text-sm text-gray-600">
          <a href="{{ route('home') }}" class="hover:text-purple-600">Accueil</a>
          <i class="fas fa-chevron-right mx-3 text-xs"></i>
          <a href="{{ route('services') }}" class="hover:text-purple-600">Services</a>
          <i class="fas fa-chevron-right mx-3 text-xs"></i>
          <span class="text-purple-600">Bar & Lounge</span>
        </div>
      </div>
    </section>

    <!-- Introduction -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Une Expérience Unique</h2>
          <p class="text-xl text-gray-600 leading-relaxed mb-8">
            Notre bar & lounge vous accueille dans un cadre élégant et chaleureux. Que ce soit pour un cocktail après le travail, 
            un apéritif entre amis ou une soirée romantique, notre équipe de mixologues experts créera pour vous des expériences 
            gustatives inoubliables.
          </p>
          <div class="grid md:grid-cols-3 gap-8 mt-12">
            <div class="text-center">
              <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-cocktail text-3xl text-white"></i>
              </div>
              <h3 class="font-bold text-lg mb-2">50+ Cocktails</h3>
              <p class="text-gray-600">Signature & classiques</p>
            </div>
            <div class="text-center">
              <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-wine-bottle text-3xl text-white"></i>
              </div>
              <h3 class="font-bold text-lg mb-2">Cave Premium</h3>
              <p class="text-gray-600">Vins & spiritueux rares</p>
            </div>
            <div class="text-center">
              <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-music text-3xl text-white"></i>
              </div>
              <h3 class="font-bold text-lg mb-2">Live Music</h3>
              <p class="text-gray-600">Tous les vendredis</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ambiances -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Nos Ambiances</h2>
          <p class="text-xl text-gray-600">Plusieurs espaces pour tous vos moments</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1572116469696-31de0f17cc34?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
            <div class="p-8">
              <h3 class="text-2xl font-serif font-bold mb-4">Bar Principal</h3>
              <p class="text-gray-600 mb-4">
                Notre bar principal avec son comptoir en marbre et son ambiance feutrée est l'endroit idéal pour 
                déguster nos cocktails signature préparés par nos mixologues talentueux.
              </p>
              <ul class="space-y-2">
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  Comptoir en marbre de 15 mètres
                </li>
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  30 places assises
                </li>
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  Vue sur le jardin
                </li>
              </ul>
            </div>
          </div>

          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1470337458703-46ad1756a187?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
            <div class="p-8">
              <h3 class="text-2xl font-serif font-bold mb-4">Lounge Privé</h3>
              <p class="text-gray-600 mb-4">
                Pour plus d'intimité, notre lounge privé vous offre un espace exclusif avec service personnalisé 
                et carte premium. Idéal pour vos événements privés.
              </p>
              <ul class="space-y-2">
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  Espace privatif 20 personnes
                </li>
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  Service de majordome
                </li>
                <li class="flex items-center text-gray-700">
                  <i class="fas fa-check-circle text-green-500 mr-3"></i>
                  Carte premium exclusive
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Cocktails Signature -->
    <section class="py-20" id="menu">
      <div class="container mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-4">Cocktails Signature</h2>
          <p class="text-xl text-gray-600">Créations exclusives de nos mixologues</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <!-- Cocktail 1 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Ada Cristal</h3>
                <p class="text-sm text-gray-500">Notre cocktail signature</p>
              </div>
              <span class="text-2xl font-bold gradient-text">12,000 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Vodka premium, champagne, jus de fruits exotiques, sirop de fleur de sureau
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-fire text-orange-500 mr-2"></i>
              <span>Doux & Rafraîchissant</span>
            </div>
          </div>

          <!-- Cocktail 2 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Purple Sunset</h3>
                <p class="text-sm text-gray-500">Création du mixologue</p>
              </div>
              <span class="text-2xl font-bold gradient-text">10,000 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Gin artisanal, liqueur de violette, citron vert, blanc d'œuf, lavande
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-leaf text-green-500 mr-2"></i>
              <span>Floral & Délicat</span>
            </div>
          </div>

          <!-- Cocktail 3 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Tropical Dream</h3>
                <p class="text-sm text-gray-500">Best-seller</p>
              </div>
              <span class="text-2xl font-bold gradient-text">9,500 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Rhum ambré, passion, mangue, coco, jus d'ananas frais
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-sun text-yellow-500 mr-2"></i>
              <span>Fruité & Exotique</span>
            </div>
          </div>

          <!-- Cocktail 4 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Smoky Old Fashion</h3>
                <p class="text-sm text-gray-500">Classique revisité</p>
              </div>
              <span class="text-2xl font-bold gradient-text">13,000 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Whisky fumé, angostura, sirop d'érable, zeste d'orange
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-fire text-red-500 mr-2"></i>
              <span>Puissant & Fumé</span>
            </div>
          </div>

          <!-- Cocktail 5 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Garden Mojito</h3>
                <p class="text-sm text-gray-500">Version premium</p>
              </div>
              <span class="text-2xl font-bold gradient-text">8,500 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Rhum blanc agricole, menthe fraîche du jardin, citron vert, sucre de canne
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-leaf text-green-500 mr-2"></i>
              <span>Frais & Herbacé</span>
            </div>
          </div>

          <!-- Cocktail 6 -->
          <div class="bg-white rounded-xl p-6 shadow-lg hover-lift">
            <div class="flex items-start justify-between mb-4">
              <div>
                <h3 class="text-xl font-bold mb-2">Midnight Martini</h3>
                <p class="text-sm text-gray-500">Élégance absolue</p>
              </div>
              <span class="text-2xl font-bold gradient-text">11,500 FC</span>
            </div>
            <p class="text-gray-600 mb-4">
              Vodka Grey Goose, vermouth sec, olive noire, twist de citron
            </p>
            <div class="flex items-center text-sm text-gray-500">
              <i class="fas fa-gem text-purple-500 mr-2"></i>
              <span>Sec & Sophistiqué</span>
            </div>
          </div>
        </div>

        <div class="text-center mt-12">
          <a href="#reservation" class="gradient-bg text-white px-8 py-4 rounded-lg font-semibold hover:opacity-90 transition duration-300 inline-block">
            Réserver une table
          </a>
        </div>
      </div>
    </section>

    <!-- Horaires & Informations -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
          <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12">
            <h2 class="text-3xl font-serif font-bold mb-8 text-center">Horaires & Informations</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
              <div>
                <h3 class="text-xl font-bold mb-4 flex items-center">
                  <i class="fas fa-clock text-purple-600 mr-3"></i>
                  Horaires d'ouverture
                </h3>
                <div class="space-y-3">
                  <div class="flex justify-between items-center py-2 border-b">
                    <span class="text-gray-700">Lundi - Jeudi</span>
                    <span class="font-semibold">18h00 - 02h00</span>
                  </div>
                  <div class="flex justify-between items-center py-2 border-b">
                    <span class="text-gray-700">Vendredi - Samedi</span>
                    <span class="font-semibold">18h00 - 04h00</span>
                  </div>
                  <div class="flex justify-between items-center py-2 border-b">
                    <span class="text-gray-700">Dimanche</span>
                    <span class="font-semibold">18h00 - 01h00</span>
                  </div>
                </div>

                <div class="mt-8">
                  <h3 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-music text-purple-600 mr-3"></i>
                    Événements
                  </h3>
                  <ul class="space-y-2">
                    <li class="flex items-start">
                      <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                      <span>Live Jazz tous les vendredis à partir de 21h</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                      <span>Happy Hour du lundi au jeudi de 18h à 20h</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                      <span>DJ set tous les samedis dès 22h</span>
                    </li>
                  </ul>
                </div>
              </div>

              <div>
                <h3 class="text-xl font-bold mb-4 flex items-center">
                  <i class="fas fa-info-circle text-purple-600 mr-3"></i>
                  Informations pratiques
                </h3>
                <ul class="space-y-4">
                  <li class="flex items-start">
                    <i class="fas fa-users text-purple-600 mr-3 mt-1"></i>
                    <div>
                      <strong>Capacité:</strong>
                      <p class="text-gray-600">80 personnes (bar principal + lounge)</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-user-tie text-purple-600 mr-3 mt-1"></i>
                    <div>
                      <strong>Dress Code:</strong>
                      <p class="text-gray-600">Élégant & décontracté (smart casual)</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-shield-alt text-purple-600 mr-3 mt-1"></i>
                    <div>
                      <strong>Âge minimum:</strong>
                      <p class="text-gray-600">21 ans (carte d'identité requise)</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-parking text-purple-600 mr-3 mt-1"></i>
                    <div>
                      <strong>Parking:</strong>
                      <p class="text-gray-600">Service de voiturier disponible</p>
                    </div>
                  </li>
                  <li class="flex items-start">
                    <i class="fas fa-credit-card text-purple-600 mr-3 mt-1"></i>
                    <div>
                      <strong>Paiement:</strong>
                      <p class="text-gray-600">Espèces, cartes bancaires, mobile money</p>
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
    <section class="py-20" id="reservation">
      <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold mb-4">Réserver une Table</h2>
            <p class="text-xl text-gray-600">Garantissez votre place pour une soirée inoubliable</p>
          </div>

          <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="#" method="POST">
              @csrf
              <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Nom complet *</label>
                  <input type="text" name="nom" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                </div>
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Téléphone *</label>
                  <input type="tel" name="telephone" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                </div>
              </div>

              <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Date *</label>
                  <input type="date" name="date" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                </div>
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Heure *</label>
                  <select name="heure" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                    <option value="">Choisir une heure</option>
                    <option value="18:00">18:00</option>
                    <option value="19:00">19:00</option>
                    <option value="20:00">20:00</option>
                    <option value="21:00">21:00</option>
                    <option value="22:00">22:00</option>
                    <option value="23:00">23:00</option>
                  </select>
                </div>
              </div>

              <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Nombre de personnes *</label>
                  <select name="personnes" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                    <option value="">Choisir</option>
                    <option value="1">1 personne</option>
                    <option value="2">2 personnes</option>
                    <option value="3">3 personnes</option>
                    <option value="4">4 personnes</option>
                    <option value="5">5 personnes</option>
                    <option value="6">6+ personnes</option>
                  </select>
                </div>
                <div>
                  <label class="block text-gray-700 font-medium mb-2">Zone préférée</label>
                  <select name="zone" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                    <option value="">Pas de préférence</option>
                    <option value="bar">Comptoir bar</option>
                    <option value="lounge">Lounge</option>
                    <option value="terrasse">Terrasse</option>
                  </select>
                </div>
              </div>

              <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Message (optionnel)</label>
                <textarea name="message" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition" placeholder="Occasions spéciales, préférences particulières..."></textarea>
              </div>

              <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">
                <i class="fas fa-calendar-check mr-2"></i>
                Confirmer la réservation
              </button>

              <p class="text-sm text-gray-500 text-center mt-4">
                * Champs obligatoires. Vous recevrez une confirmation par SMS.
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
          <h2 class="text-4xl font-serif font-bold mb-6">Questions ou demandes spéciales ?</h2>
          <p class="text-xl opacity-90 mb-10">
            Notre équipe est à votre disposition pour organiser vos événements privés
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
  <footer class="bg-gray-900 text-white py-12">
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
            <li><a href="{{ route('spa') }}" class="text-gray-400 hover:text-white transition">Spa</a></li>
            <li><a href="{{ route('bar') }}" class="text-gray-400 hover:text-white transition">Bar</a></li>
            <li><a href="{{ route('piscine') }}" class="text-gray-400 hover:text-white transition">Piscine</a></li>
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
