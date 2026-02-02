<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $salle->nom_salle }} - Détails</title>
    <link rel="stylesheet" href="{{url('asset/vendors/bootstrap/bootstrap.min.css')}}">
    <style>
        body {
            background-color: #f5f5f5;
            padding: 20px 0;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }
        .salle-details {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .detail-item {
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .detail-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            font-weight: bold;
        }
        .detail-value {
            font-size: 18px;
            color: #333;
            margin-top: 5px;
        }
        .reservation-card {
            background: white;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-confirme {
            background-color: #28a745;
            color: white;
        }
        .status-en-attente {
            background-color: #ffc107;
            color: black;
        }
        .status-annule {
            background-color: #dc3545;
            color: white;
        }
        .status-termine {
            background-color: #17a2b8;
            color: white;
        }
        .btn-back {
            margin-bottom: 20px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1>{{ $salle->nom_salle }}</h1>
            <p>Détails de la salle de conférence</p>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('salles.index') }}" class="btn btn-secondary btn-back">← Retour aux salles</a>

        <div class="salle-details">
            <h2 class="mb-3">Informations de la salle</h2>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">👥 Capacité</div>
                    <div class="detail-value">{{ $salle->capacite }} personnes</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">💰 Prix</div>
                    <div class="detail-value">${{ number_format($salle->prix_location, 2) }}/jour</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📍 Localisation</div>
                    <div class="detail-value">{{ $salle->localisation ?? 'Non spécifiée' }}</div>
                </div>
            </div>

            @if($salle->description)
                <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-radius: 5px;">
                    <h4>Description</h4>
                    <p>{{ $salle->description }}</p>
                </div>
            @endif
        </div>

        <h2 class="mb-4">Réservations Confirmées ({{ $reservations->count() }})</h2>

        @if($reservations->count() > 0)
            @foreach($reservations as $reservation)
                <div class="reservation-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h3>{{ $reservation->nom_client }}</h3>
                        <span class="status-badge status-confirme">Confirmée</span>
                    </div>
                    
                    <div class="detail-grid" style="margin-top: 15px;">
                        <div class="detail-item" style="background-color: transparent; border-left: none; padding: 0;">
                            <div class="detail-label">📧 Email</div>
                            <div class="detail-value">{{ $reservation->email_client }}</div>
                        </div>
                        <div class="detail-item" style="background-color: transparent; border-left: none; padding: 0;">
                            <div class="detail-label">📞 Téléphone</div>
                            <div class="detail-value">{{ $reservation->telephone_client }}</div>
                        </div>
                        <div class="detail-item" style="background-color: transparent; border-left: none; padding: 0;">
                            <div class="detail-label">📅 Du</div>
                            <div class="detail-value">{{ $reservation->date_debut->format('d/m/Y') }}</div>
                        </div>
                        <div class="detail-item" style="background-color: transparent; border-left: none; padding: 0;">
                            <div class="detail-label">📅 Au</div>
                            <div class="detail-value">{{ $reservation->date_fin->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    @if($reservation->message_client)
                        <div style="margin-top: 15px; padding: 10px; background-color: #f0f0f0; border-radius: 5px;">
                            <strong>Détails supplémentaires:</strong><br>
                            {{ $reservation->message_client }}
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <h4>Aucune réservation confirmée</h4>
                <p>Il n'y a actuellement aucune réservation confirmée pour cette salle.</p>
            </div>
        @endif
    </div>

    <script src="{{url('asset/vendors/jquery/jquery-3.2.1.min.js')}}"></script>
    <script src="{{url('asset/vendors/bootstrap/bootstrap.bundle.min.js')}}"></script>
</body>
</html>
