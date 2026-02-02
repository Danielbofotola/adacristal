<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - {{ $salle->nom_salle }}</title>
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
        .detail-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }
        .detail-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
        }
        .detail-value {
            color: #333;
            font-size: 16px;
            margin-top: 5px;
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
            <p>Détails des réservations</p>
        </div>
    </div>

    <div class="container">
        <a href="/" class="btn btn-secondary btn-back">← Retour à l'accueil</a>

        @if($reservations->count() > 0)
            <h2 class="mb-4">Réservations Confirmées ({{ $reservations->count() }})</h2>

            @foreach($reservations as $reservation)
                <div class="reservation-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3>{{ $reservation->nom_client }}</h3>
                        <span class="status-badge status-{{ str_replace(' ', '-', $reservation->statut) }}">
                            {{ ucfirst($reservation->statut) }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">📧 Email</div>
                            <div class="detail-value">{{ $reservation->email_client }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">📞 Téléphone</div>
                            <div class="detail-value">{{ $reservation->telephone_client }}</div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">📅 Date Début</div>
                            <div class="detail-value">{{ $reservation->date_debut->format('d/m/Y') }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">📅 Date Fin</div>
                            <div class="detail-value">{{ $reservation->date_fin->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">⏰ Heure Début</div>
                            <div class="detail-value">{{ $reservation->heure_debut ? $reservation->heure_debut->format('H:i') : 'Non spécifiée' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">⏰ Heure Fin</div>
                            <div class="detail-value">{{ $reservation->heure_fin ? $reservation->heure_fin->format('H:i') : 'Non spécifiée' }}</div>
                        </div>
                    </div>

                    @if($reservation->message_client)
                        <div class="detail-item">
                            <div class="detail-label">💬 Message</div>
                            <div class="detail-value">{{ $reservation->message_client }}</div>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <h3>Aucune réservation confirmée</h3>
                <p>Il n'y a actuellement aucune réservation pour cette salle.</p>
            </div>
        @endif
    </div>

    <script src="{{url('asset/vendors/jquery/jquery-3.2.1.min.js')}}"></script>
    <script src="{{url('asset/vendors/bootstrap/bootstrap.bundle.min.js')}}"></script>
</body>
</html>
