<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>À propos - Ada Cristal</title>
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
    
    .navbar-active {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      backdrop-filter: blur(10px);
    }
    
    .stat-number {
      font-size: 3.5rem;
      font-weight: 700;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -30px;
      top: 0;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #667eea;
      border: 3px solid white;
      box-shadow: 0 0 0 4px #667eea;
    }
    
    .timeline-item::after {
      content: '';
      position: absolute;
      left: -22px;
      top: 16px;
      width: 2px;
      height: calc(100% + 20px);
      background: #e5e7eb;
    }
    
    .timeline-item:last-child::after {
      display: none;
    }
    
    .testimonial-quote::before {
      content: '"';
      position: absolute;
      top: -20px;
      left: -10px;
      font-size: 4rem;
      color: #667eea;
      opacity: 0.2;
      font-family: serif;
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
          <a href="{{ route('about') }}" class="font-medium text-blue-900">À propos</a>
          <a href="{{ route('chambres') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Chambres</a>
          <a href="{{ route('galerie') }}" class="font-medium text-gray-700 hover:text-purple-600 transition">Galerie</a>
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
      <a href="{{ route('about') }}" class="text-xl font-medium text-blue-900">À propos</a>
      <a href="{{ route('chambres') }}" class="text-xl font-medium text-gray-700">Chambres</a>
      <a href="{{ route('galerie') }}" class="text-xl font-medium text-gray-700">Galerie</a>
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
            Notre <span class="gradient-text">Histoire</span>
          </h1>
          <p class="text-xl text-gray-600 mb-8">
            Découvrez l'essence d'Ada Cristal, un lieu où l'excellence rencontre l'authenticité
          </p>
          <div class="flex justify-center space-x-4">
            <a href="#story" class="gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
              Notre Histoire
            </a>
            <a href="" class="border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
              Nos Valeurs
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20" id="story">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full mb-6">
              Depuis 1998
            </div>
            <h2 class="text-4xl font-serif font-bold mb-8">Notre Histoire</h2>
            <div class="space-y-6">
              <p class="text-lg text-gray-600">
                Fondé en 1998 par la famille Ada, Ada Cristal est né d'une vision : créer un havre de paix où chaque détail contribue à une expérience mémorable. Ce qui a commencé comme une modeste maison d'hôtes est rapidement devenu une référence dans l'hôtellerie de luxe.
              </p>
              <p class="text-lg text-gray-600">
                Notre nom "Cristal" symbolise la pureté, la transparence et la perfection que nous nous efforçons d'offrir à chacun de nos clients. Comme le cristal, nous croyons que la véritable beauté réside dans la clarté et l'authenticité.
              </p>
              <p class="text-lg text-gray-600">
                Aujourd'hui, dirigé par la troisième génération de la famille Ada, nous continuons à évoluer tout en préservant les valeurs fondamentales qui ont fait notre succès : excellence, authenticité et service personnalisé.
              </p>
            </div>
            
            <!-- Founder Quote -->
            <div class="mt-12 p-8 bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl">
              <div class="flex items-center mb-4">
                <div class="w-16 h-16 rounded-full overflow-hidden mr-4">
                  <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Fondateur" class="w-full h-full object-cover">
                </div>
                <div>
                  <h4 class="font-bold text-lg">Jean Ada</h4>
                  <p class="text-gray-600">Fondateur & PDG</p>
                </div>
              </div>
              <p class="text-gray-700 italic">
                "Notre mission est simple : créer des moments inoubliables où chaque client se sent unique et choyé."
              </p>
            </div>
          </div>
          
          <div class="relative">
            <div class="grid grid-cols-2 gap-6">
              <div class="space-y-6">
                <div class="rounded-2xl overflow-hidden shadow-lg hover-lift">
                  <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Histoire 1" class="w-full h-64 object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-lg hover-lift">
                  <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Histoire 2" class="w-full h-48 object-cover">
                </div>
              </div>
              <div class="mt-12">
                <div class="rounded-2xl overflow-hidden shadow-lg hover-lift">
                  <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Histoire 3" class="w-full h-80 object-cover">
                </div>
              </div>
            </div>
            
            <!-- Floating stats -->
            <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl">
              <div class="text-center">
                <div class="stat-number">25+</div>
                <p class="text-gray-600 font-semibold">Ans d'expérience</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Mission Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-6">Notre Mission & Vision</h2>
          <p class="text-xl text-gray-600">
            Redéfinir l'excellence dans l'industrie hôtelière grâce à l'innovation et au service personnalisé
          </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-star text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-serif font-bold mb-4">Excellence</h3>
            <p class="text-gray-600">
              Nous nous engageons à fournir un service d'exception où chaque détail est parfaitement exécuté pour dépasser vos attentes.
            </p>
          </div>
          
          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-heart text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-serif font-bold mb-4">Authenticité</h3>
            <p class="text-gray-600">
              Nous valorisons les relations authentiques et créons des expériences qui reflètent la véritable culture et tradition de notre région.
            </p>
          </div>
          
          <div class="bg-white p-8 rounded-2xl shadow-lg text-center hover-lift">
            <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-leaf text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-serif font-bold mb-4">Durabilité</h3>
            <p class="text-gray-600">
              Nous nous engageons à minimiser notre impact environnemental tout en soutenant les communautés locales et leurs traditions.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-20" id="timeline">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
          <h2 class="text-4xl font-serif font-bold text-center mb-16">Notre Parcours</h2>
          
          <div class="relative pl-8 space-y-12">
            <!-- Timeline Item 1 -->
            <div class="timeline-item relative">
              <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-blue-600">
                <div class="flex flex-wrap items-center justify-between mb-4">
                  <span class="px-4 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold">1998</span>
                  <span class="text-gray-500">Fondation</span>
                </div>
                <h3 class="text-2xl font-serif font-bold mb-4">Naissance d'Ada Cristal</h3>
                <p class="text-gray-600">
                  Ouverture de notre première maison d'hôtes avec seulement 5 chambres. L'attention personnalisée et la qualité exceptionnelle posent les bases de notre réputation.
                </p>
              </div>
            </div>
            
            <!-- Timeline Item 2 -->
            <div class="timeline-item relative">
              <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-purple-600">
                <div class="flex flex-wrap items-center justify-between mb-4">
                  <span class="px-4 py-1 bg-purple-100 text-purple-800 rounded-full font-semibold">2005</span>
                  <span class="text-gray-500">Expansion</span>
                </div>
                <h3 class="text-2xl font-serif font-bold mb-4">Première Extension</h3>
                <p class="text-gray-600">
                  Ajout de 15 nouvelles suites et création de notre restaurant gastronomique. Introduction des premières certifications de qualité.
                </p>
              </div>
            </div>
            
            <!-- Timeline Item 3 -->
            <div class="timeline-item relative">
              <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-green-600">
                <div class="flex flex-wrap items-center justify-between mb-4">
                  <span class="px-4 py-1 bg-green-100 text-green-800 rounded-full font-semibold">2015</span>
                  <span class="text-gray-500">Innovation</span>
                </div>
                <h3 class="text-2xl font-serif font-bold mb-4">Centre de Bien-être</h3>
                <p class="text-gray-600">
                  Ouverture du spa Ada Cristal et introduction de notre programme de développement durable. Reconnaissance internationale avec plusieurs prix d'excellence.
                </p>
              </div>
            </div>
            
            <!-- Timeline Item 4 -->
            <div class="timeline-item relative">
              <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-yellow-600">
                <div class="flex flex-wrap items-center justify-between mb-4">
                  <span class="px-4 py-1 bg-yellow-100 text-yellow-800 rounded-full font-semibold">2023</span>
                  <span class="text-gray-500">Aujourd'hui</span>
                </div>
                <h3 class="text-2xl font-serif font-bold mb-4">Excellence Renouvelée</h3>
                <p class="text-gray-600">
                  Rénovation complète avec technologies intelligentes tout en préservant notre héritage. Lancement de notre programme d'expériences exclusives.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Values Section -->
    <section class="py-20 bg-gradient-to-r from-blue-900 to-purple-800 text-white" id="values">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-6">Nos Valeurs Fondamentales</h2>
          <p class="text-xl opacity-90">
            Les principes qui guident chaque décision et chaque interaction
          </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="glass-card p-8 rounded-2xl text-center hover-lift">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-hands-helping text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Service Exceptionnel</h3>
            <p class="opacity-90">
              Anticiper les besoins de nos clients pour créer des expériences sur mesure et mémorables.
            </p>
          </div>
          
          <div class="glass-card p-8 rounded-2xl text-center hover-lift">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-handshake text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Intégrité</h3>
            <p class="opacity-90">
              Transparence totale et éthique dans toutes nos relations et transactions.
            </p>
          </div>
          
          <div class="glass-card p-8 rounded-2xl text-center hover-lift">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-users text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Esprit d'Équipe</h3>
            <p class="opacity-90">
              Collaboration et respect mutuel pour atteindre l'excellence collective.
            </p>
          </div>
          
          <div class="glass-card p-8 rounded-2xl text-center hover-lift">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-lightbulb text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Innovation</h3>
            <p class="opacity-90">
              Recherche constante de nouvelles façons d'améliorer l'expérience client.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-6">Notre Équipe</h2>
          <p class="text-xl text-gray-600">
            Des professionnels passionnés dédiés à votre confort et satisfaction
          </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Team Member 1 -->
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                   alt="Directeur Général" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-6 text-center">
              <h3 class="text-xl font-bold mb-1">Jean Ada</h3>
              <p class="text-blue-600 font-semibold mb-4">Directeur Général</p>
              <p class="text-gray-600 text-sm mb-4">
                25 ans d'expérience dans l'hôtellerie de luxe
              </p>
              <div class="flex justify-center space-x-3">
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-twitter"></i>
                </a>
              </div>
            </div>
          </div>
          
          <!-- Team Member 2 -->
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                   alt="Directrice des Opérations" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-6 text-center">
              <h3 class="text-xl font-bold mb-1">Sophie Martin</h3>
              <p class="text-blue-600 font-semibold mb-4">Directrice des Opérations</p>
              <p class="text-gray-600 text-sm mb-4">
                Expertise en gestion hôtelière et service client
              </p>
              <div class="flex justify-center space-x-3">
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-instagram"></i>
                </a>
              </div>
            </div>
          </div>
          
          <!-- Team Member 3 -->
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                   alt="Chef Exécutif" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-6 text-center">
              <h3 class="text-xl font-bold mb-1">Thomas Dubois</h3>
              <p class="text-blue-600 font-semibold mb-4">Chef Exécutif</p>
              <p class="text-gray-600 text-sm mb-4">
                2 étoiles Michelin, spécialiste de la cuisine méditerranéenne
              </p>
              <div class="flex justify-center space-x-3">
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-twitter"></i>
                </a>
              </div>
            </div>
          </div>
          
          <!-- Team Member 4 -->
          <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="h-64 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1551836026-d5c2c0b6c06d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                   alt="Directeur du Spa" 
                   class="w-full h-full object-cover transition duration-500 hover:scale-110">
            </div>
            <div class="p-6 text-center">
              <h3 class="text-xl font-bold mb-1">Marie Laurent</h3>
              <p class="text-blue-600 font-semibold mb-4">Directrice du Spa</p>
              <p class="text-gray-600 text-sm mb-4">
                Expert en bien-être avec 15 ans d'expérience
              </p>
              <div class="flex justify-center space-x-3">
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-instagram"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20">
      <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
          <h2 class="text-4xl font-serif font-bold mb-6">Ce que disent nos clients</h2>
          <p class="text-xl text-gray-600">
            La satisfaction de nos clients est notre plus grande récompense
          </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="flex items-center mb-6">
              <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Client" class="w-full h-full object-cover">
              </div>
              <div>
                <h4 class="font-bold">Claire Dubois</h4>
                <p class="text-gray-500 text-sm">Séjour d'affaires</p>
              </div>
            </div>
            <p class="text-gray-600 mb-4 relative testimonial-quote pl-4">
              "L'attention aux détails est exceptionnelle. Chaque aspect de mon séjour était parfaitement pensé."
            </p>
            <div class="flex text-yellow-400">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
          
          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="flex items-center mb-6">
              <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Client" class="w-full h-full object-cover">
              </div>
              <div>
                <h4 class="font-bold">Marc Lambert</h4>
                <p class="text-gray-500 text-sm">Voyage en couple</p>
              </div>
            </div>
            <p class="text-gray-600 mb-4 relative testimonial-quote pl-4">
              "Le service est au-delà de tout ce que nous avons connu. Une expérience vraiment mémorable."
            </p>
            <div class="flex text-yellow-400">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
          </div>
          
          <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="flex items-center mb-6">
              <div class="w-12 h-12 rounded-full overflow-hidden mr-4">
                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Client" class="w-full h-full object-cover">
              </div>
              <div>
                <h4 class="font-bold">Sophie Martin</h4>
                <p class="text-gray-500 text-sm">Séjour familial</h3>
              </div>
            </div>
            <p class="text-gray-600 mb-4 relative testimonial-quote pl-4">
              "Parfait pour les familles. Les enfants ont adoré et nous avons pu nous détendre complètement."
            </p>
            <div class="flex text-yellow-400">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        
        <!-- Stats -->
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8">
          <div class="text-center">
            <div class="stat-number">98%</div>
            <p class="text-gray-600 font-semibold">Satisfaction client</p>
          </div>
          <div class="text-center">
            <div class="stat-number">25k+</div>
            <p class="text-gray-600 font-semibold">Clients satisfaits</p>
          </div>
          <div class="text-center">
            <div class="stat-number">50+</div>
            <p class="text-gray-600 font-semibold">Employés dédiés</p>
          </div>
          <div class="text-center">
            <div class="stat-number">15</div>
            <p class="text-gray-600 font-semibold">Prix d'excellence</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h2 class="text-4xl font-serif font-bold mb-6">Prêt à vivre l'expérience Ada Cristal ?</h2>
          <p class="text-xl opacity-90 mb-10">
            Rejoignez nos nombreux clients satisfaits et découvrez pourquoi nous sommes la référence en matière d'excellence hôtelière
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
              <span class="text-gray-400">123 Avenue du Luxe<br>75008 Paris, France</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-phone text-blue-400 mr-3"></i>
              <a href="tel:+1234567890" class="text-gray-400 hover:text-white transition">+12 365 5233</a>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope text-blue-400 mr-3"></i>
              <a href="mailto:contact@adacristal.com" class="text-gray-400 hover:text-white transition">contact@adacristal.com</a>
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