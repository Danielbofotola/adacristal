<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{$evenement->nom_evenement}} - Ada Cristal</title>
  <link rel="icon" href="{{url('storage/' . \App\Models\SiteSetting::getFavicon())}}" type="image/png">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
<body class="text-gray-800 bg-gray-50">
  <!-- Header -->
  <header class="fixed w-full z-50 bg-white shadow-md">
    <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-purple-900 text-white py-3 hidden lg:block">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center text-sm">
          <div class="flex items-center space-x-8">
            <div class="flex items-center space-x-2">
              <i class="fas fa-phone-alt text-blue-300"></i>
              <a href="tel:+243123456789" class="font-medium">+243 123 456 789</a>
            </div>
            <div class="flex items-center space-x-2">
              <i class="fas fa-envelope text-blue-300"></i>
              <a href="mailto:contact@adacristal.cd" class="font-medium">contact@adacristal.cd</a>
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
          
          <div class="flex items-center space-x-4">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-gray-100 transition">
              <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="pt-32 pb-20">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-12">
        <!-- Main Content -->
        <div class="lg:col-span-2">
          <!-- Event Header -->
          <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-8">
            <!-- Event Image -->
            <div class="relative h-96 overflow-hidden">
              @if($evenement->background_image)
                <img src="{{url('storage/' . $evenement->background_image)}}" 
                     alt="{{$evenement->nom_evenement}}" 
                     class="w-full h-full object-cover">
              @else
                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                  <i class="fas fa-calendar-alt text-9xl text-white opacity-20"></i>
                </div>
              @endif
              
              <!-- Play Button if video -->
              @if($evenement->url_video)
              <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                <a href="{{$evenement->url_video}}" target="_blank" 
                   class="w-20 h-20 bg-white rounded-full flex items-center justify-center hover:scale-110 transition">
                  <i class="fas fa-play text-blue-600 text-2xl ml-1"></i>
                </a>
              </div>
              @endif
              
              <!-- Status Badge -->
              <div class="absolute top-6 right-6 bg-white px-6 py-3 rounded-full shadow-lg">
                @if($evenement->date_debut && \Carbon\Carbon::parse($evenement->date_debut)->isFuture())
                  <span class="text-green-600 font-bold flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    Disponible
                  </span>
                @else
                  <span class="text-red-600 font-bold flex items-center">
                    <i class="fas fa-times-circle mr-2"></i>
                    Terminé
                  </span>
                @endif
              </div>
            </div>
            
            <!-- Event Info -->
            <div class="p-8">
              <h1 class="text-4xl font-serif font-bold mb-6">
                {{$evenement->titre_video ?? $evenement->nom_evenement}}
              </h1>
              
              <!-- Event Details Grid -->
              <div class="grid md:grid-cols-3 gap-6 mb-8">
                @if($evenement->date_debut)
                <div class="flex items-center p-4 bg-blue-50 rounded-xl">
                  <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-calendar text-white text-xl"></i>
                  </div>
                  <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase">Date</p>
                    <p class="font-bold text-gray-900">{{\Carbon\Carbon::parse($evenement->date_debut)->format('d M Y')}}</p>
                    <p class="text-sm text-gray-600">{{\Carbon\Carbon::parse($evenement->date_debut)->format('H:i')}}</p>
                  </div>
                </div>
                @endif
                
                @if($evenement->capacite_maximum)
                <div class="flex items-center p-4 bg-purple-50 rounded-xl">
                  <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-users text-white text-xl"></i>
                  </div>
                  <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase">Capacité</p>
                    <p class="font-bold text-gray-900">{{$evenement->capacite_maximum}}</p>
                    <p class="text-sm text-gray-600">places</p>
                  </div>
                </div>
                @endif
                
                @if($evenement->prix_participation)
                <div class="flex items-center p-4 bg-green-50 rounded-xl">
                  <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-tag text-white text-xl"></i>
                  </div>
                  <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase">Tarif</p>
                    <p class="font-bold text-gray-900">{{number_format($evenement->prix_participation, 0)}} FCFA</p>
                    <p class="text-sm text-gray-600">par personne</p>
                  </div>
                </div>
                @endif
              </div>
              
              <!-- Description -->
              @if($evenement->description)
              <div class="mb-8">
                <h3 class="text-2xl font-serif font-bold mb-4">À propos de l'événement</h3>
                <div class="text-gray-700 leading-relaxed text-lg">
                  {{$evenement->description}}
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
        
        <!-- Sidebar - Reservation Form -->
        <div class="lg:col-span-1">
          <div class="sticky top-32">
            <!-- Reservation Card -->
            <div class="bg-white rounded-3xl shadow-xl p-8 mb-8" id="participation">
              <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-serif font-bold">Participer</h3>
                @if($evenement->prix_participation)
                <div class="text-right">
                  <p class="text-3xl font-bold gradient-text">{{number_format($evenement->prix_participation, 0)}}</p>
                  <p class="text-sm text-gray-500">FCFA/pers</p>
                </div>
                @endif
              </div>
              
              <!-- Error Messages -->
              @if ($errors->any())
              <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                <div class="flex items-start">
                  <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-1"></i>
                  <div class="flex-1">
                    <p class="font-semibold text-red-800 mb-2">Erreur de réservation</p>
                    <ul class="space-y-1">
                      @foreach ($errors->all() as $error)
                        <li class="text-red-700 text-sm">{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
              @endif
              
              <!-- Reservation Form -->
              <form action="{{ route('evenements.participer', $evenement->id) }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Nom -->
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-2 text-blue-600"></i>Nom complet *
                  </label>
                  <input type="text" name="nom_participant" value="{{old('nom_participant')}}" required
                         class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                
                <!-- Téléphone -->
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-phone mr-2 text-blue-600"></i>Téléphone *
                  </label>
                  <input type="tel" name="telephone_participant" value="{{old('telephone_participant')}}" required
                         class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                
                <!-- Email -->
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2 text-blue-600"></i>Email
                  </label>
                  <input type="email" name="email_participant" value="{{old('email_participant')}}"
                         class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                
                <!-- Nombre de participants -->
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-users mr-2 text-blue-600"></i>Nombre de participants *
                  </label>
                  <input type="number" name="nombre_participants" value="{{old('nombre_participants', 1)}}" min="1" max="50" required
                         class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full gradient-bg text-white py-4 rounded-xl font-bold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 flex items-center justify-center">
                  <i class="fas fa-calendar-check mr-3"></i>
                  Confirmer ma participation
                  <i class="fas fa-arrow-right ml-3"></i>
                </button>
                
                <p class="text-xs text-gray-500 text-center">
                  <i class="fas fa-lock mr-1"></i>
                  Vos informations sont sécurisées
                </p>
              </form>
            </div>
            
            <!-- Contact Info -->
            <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-3xl shadow-xl p-8 text-white">
              <h4 class="text-xl font-bold mb-6">Besoin d'aide ?</h4>
              <div class="space-y-4">
                <a href="tel:+243123456789" class="flex items-center hover:bg-white/10 p-3 rounded-lg transition">
                  <i class="fas fa-phone-alt text-xl mr-4"></i>
                  <div>
                    <p class="text-xs opacity-80">Appelez-nous</p>
                    <p class="font-semibold">+243 123 456 789</p>
                  </div>
                </a>
                <a href="mailto:contact@adacristal.cd" class="flex items-center hover:bg-white/10 p-3 rounded-lg transition">
                  <i class="fas fa-envelope text-xl mr-4"></i>
                  <div>
                    <p class="text-xs opacity-80">Email</p>
                    <p class="font-semibold">contact@adacristal.cd</p>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Similar Events -->
      @if($similarEvenements && $similarEvenements->count() > 0)
      <div class="mt-20">
        <h2 class="text-4xl font-serif font-bold mb-12 text-center">Autres événements</h2>
        <div class="grid md:grid-cols-3 gap-8">
          @foreach($similarEvenements as $event)
          <a href="{{ route('evenements.show', $event->id) }}" class="group bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
            <div class="relative h-56 overflow-hidden">
              @if($event->background_image)
                <img src="{{url('storage/' . $event->background_image)}}" 
                     alt="{{$event->nom_evenement}}" 
                     class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
              @else
                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600"></div>
              @endif
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <div class="absolute bottom-4 left-4 right-4">
                <h3 class="text-xl font-bold text-white mb-1">{{$event->nom_evenement}}</h3>
                @if($event->date_debut)
                <p class="text-white text-sm">
                  <i class="fas fa-calendar mr-2"></i>
                  {{\Carbon\Carbon::parse($event->date_debut)->format('d M Y')}}
                </p>
                @endif
              </div>
            </div>
            <div class="p-6">
              <div class="flex justify-between items-center">
                @if($event->prix_participation)
                <span class="text-2xl font-bold gradient-text">{{number_format($event->prix_participation, 0)}} FCFA</span>
                @endif
                <span class="text-blue-600 font-semibold flex items-center">
                  Voir détails <i class="fas fa-arrow-right ml-2"></i>
                </span>
              </div>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @endif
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

  <script>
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
  </script>
</body>
</html>
