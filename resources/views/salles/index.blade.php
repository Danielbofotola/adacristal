<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salles de Conférence</title>
    <link rel="stylesheet" href="{{url('asset/vendors/bootstrap/bootstrap.min.css')}}">
    <style>
        body {
            background-color: #f5f5f5;
            padding: 20px 0;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .salle-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .salle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.15);
        }
        .salle-card-body {
            padding: 30px;
        }
        .salle-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .salle-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-icon {
            font-size: 24px;
            color: #667eea;
        }
        .info-text {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        .info-value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .salle-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #667eea;
            border-radius: 4px;
        }
        .btn-action {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
        }
        .availability-badge {
            display: inline-block;
            padding: 5px 12px;
            background-color: #28a745;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1>Salles de Conférence</h1>
            <p>Découvrez nos salles disponibles et leurs réservations</p>
        </div>
    </div>

    <div class="container">
        <a href="/" class="btn btn-secondary mb-4">← Retour à l'accueil</a>

        @if($salles->count() > 0)
            <div class="row">
                @foreach($salles as $salle)
                    <div class="col-12">
                        <div class="salle-card">
                            <div class="salle-card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h2 class="salle-title">{{ $salle->nom_salle }}</h2>
                                    <span class="availability-badge">Disponible</span>
                                </div>

                                <div class="salle-info">
                                    <div class="info-item">
                                        <div class="info-icon">👥</div>
                                        <div class="info-text">
                                            <span class="info-label">Capacité</span>
                                            <span class="info-value">{{ $salle->capacite }} personnes</span>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-icon">💰</div>
                                        <div class="info-text">
                                            <span class="info-label">Prix</span>
                                            <span class="info-value">${{ number_format($salle->prix_location, 2) }}/jour</span>
                                        </div>
                                    </div>
                                </div>

                                @if($salle->description)
                                    <div class="salle-description">
                                        {{ $salle->description }}
                                    </div>
                                @endif

                                <div>
                                    <a href="{{ route('salles.show', $salle->id) }}" class="btn btn-primary btn-action">
                                        Voir les détails
                                    </a>
                                    <a href="{{ route('salles.reservations', $salle->id) }}" class="btn btn-outline-primary btn-action">
                                        Voir les réservations
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h3>Aucune salle disponible</h3>
                <p>Il n'y a actuellement aucune salle de conférence disponible.</p>
            </div>
        @endif
    </div>

    <script src="{{url('asset/vendors/jquery/jquery-3.2.1.min.js')}}"></script>
    <script src="{{url('asset/vendors/bootstrap/bootstrap.bundle.min.js')}}"></script>
</body>
</html>
