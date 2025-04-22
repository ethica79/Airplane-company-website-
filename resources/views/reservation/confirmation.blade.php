@extends('layouts.app')

@section('title', 'Confirmation de réservation')

@section('styles')
<style>
    /* Variables de couleurs */
    :root {
        --primary: #4f46e5;
        --primary-hover: #4338ca;
        --primary-light: #f5f3ff;
        --success: #10b981;
        --light-gray: #f8fafc;
        --border-color: #e5e7eb;
        --text-dark: #1f2937;
        --text-muted: #6b7280;
    }
    
    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-in {
        animation: fadeInUp 0.5s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    
    /* Styles personnalisés */
    .confirmation-container {
        max-width: 1000px;
        margin: 0 auto 3rem;
    }
    
    .success-icon {
        font-size: 3rem;
        color: var(--success);
        margin-bottom: 1.5rem;
    }
    
    .reservation-card {
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        border-left: 4px solid var(--success);
    }
    
    .card-header {
        padding: 1.25rem 1.5rem;
        background-color: white;
        border-bottom: 1px solid var(--border-color);
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .tickets-table th {
        font-weight: 600;
        color: var(--text-dark);
        padding: 0.75rem 1rem;
    }
    
    .tickets-table td {
        padding: 1rem;
        vertical-align: middle;
    }
    
    .tickets-table tbody tr {
        border-bottom: 1px solid var(--border-color);
    }
    
    .tickets-table tbody tr:last-child {
        border-bottom: none;
    }
    
    .passenger-info {
        padding: 1rem;
        background-color: var(--light-gray);
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .info-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .btn-action {
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .total-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="confirmation-container">
        @if(session('reservation'))
            <div class="text-center mb-5 fade-in">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="mb-2 text-2xl font-bold">Votre réservation est confirmée !</h1>
                <p class="text-muted">Un email de confirmation a été envoyé à l'adresse {{ session('reservation')->email }}</p>
            </div>
            
            <div class="reservation-card fade-in delay-1">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 font-weight-bold">Détails de la réservation</h2>
                        <span class="badge badge-success">Confirmée</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="info-label">Numéro de réservation</p>
                            <p class="info-value">{{ session('reservation')->id }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="info-label">Date de réservation</p>
                            <p class="info-value">{{ \Carbon\Carbon::parse(session('reservation')->reserved_at)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    
                    <h3 class="mb-3 font-weight-bold">Vos billets</h3>
                    
                    @if(count(session('tickets', [])) > 0)
                        <div class="table-responsive">
                            <table class="table tickets-table">
                                <thead>
                                    <tr>
                                        <th>Vol</th>
                                        <th>Départ</th>
                                        <th>Arrivée</th>
                                        <th>Date & heure départ</th>
                                        <th>Date & heure arrivée</th>
                                        <th>Siège</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('tickets', []) as $ticket)
                                        <tr>
                                            <td>{{ $ticket->flight->flight_number ?? 'N/A' }}</td>
                                            <td>
                                                @if($ticket->flight && $ticket->flight->departAirport)
                                                    {{ $ticket->flight->departAirport->city }} ({{ $ticket->flight->departAirport->code }})
                                                @else
                                                    Information non disponible
                                                @endif
                                            </td>
                                            <td>
                                                @if($ticket->flight && $ticket->flight->arrivalAirport)
                                                    {{ $ticket->flight->arrivalAirport->city }} ({{ $ticket->flight->arrivalAirport->code }})
                                                @else
                                                    Information non disponible
                                                @endif
                                            </td>
                                            <td>{{ $ticket->flight ? \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d/m/Y H:i') : 'N/A' }}</td>
                                            <td>{{ $ticket->flight ? \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('d/m/Y H:i') : 'N/A' }}</td>
                                            <td>{{ $ticket->seat_number ?? 'Non assigné' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            Aucun billet trouvé pour cette réservation.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="reservation-card fade-in delay-2">
                <div class="card-header">
                    <h2 class="mb-0 font-weight-bold">Informations passager</h2>
                </div>
                <div class="card-body">
                    <div class="passenger-info">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="info-label">Nom</p>
                                <p class="info-value">{{ session('reservation')->last_name }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="info-label">Prénom</p>
                                <p class="info-value">{{ session('reservation')->first_name }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="info-label">Email</p>
                                <p class="info-value">{{ session('reservation')->email }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="info-label">Téléphone</p>
                                <p class="info-value">{{ session('reservation')->phone ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="reservation-card fade-in delay-3">
                <div class="card-header">
                    <h2 class="mb-0 font-weight-bold">Récapitulatif du paiement</h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="info-label">Méthode de paiement</p>
                            <p class="info-value">Carte bancaire</p>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <p class="info-label">Total payé</p>
                            <p class="total-price">{{ number_format(session('total', 0), 2, ',', ' ') }} €</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('flights.index') }}" class="btn btn-primary btn-action">
                    <i class="fas fa-search mr-2"></i>Rechercher d'autres vols
                </a>
                <a href="#" class="btn btn-outline-primary btn-action ml-3" onclick="window.print()">
                    <i class="fas fa-print mr-2"></i>Imprimer la confirmation
                </a>
            </div>
        @else
            <div class="alert alert-warning">
                <h4 class="alert-heading">Aucune confirmation trouvée</h4>
                <p>Nous n'avons pas pu trouver les détails de votre réservation. Veuillez vérifier votre email pour la confirmation ou contactez notre service client.</p>
                <hr>
                <a href="{{ route('flights.index') }}" class="btn btn-primary">Retour à la recherche de vols</a>
            </div>
        @endif
    </div>
</div>
@endsection
