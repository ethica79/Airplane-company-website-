@extends('layouts.app')

@section('title', 'Tableau de bord - Mon compte')

@section('styles')
<style>
    .dashboard-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    
    .card-compact {
        min-height: 125px;
    }
    
    .flight-item, .reservation-item {
        transition: background-color 0.2s;
    }
    
    .flight-item:hover, .reservation-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Tableau de bord</h1>
        <a href="{{ route('flights.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-search mr-1"></i> Rechercher un vol
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="row">
        <!-- Card Utilisateur -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm dashboard-card h-100">
                <div class="card-body d-flex align-items-center card-compact">
                    <div class="stat-icon bg-primary text-white">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h6 class="text-muted mb-1">Mon Profil</h6>
                        <h5 class="mb-0">{{ $user->name }}</h5>
                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-link px-0">Gérer mon profil</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Réservations -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm dashboard-card h-100">
                <div class="card-body d-flex align-items-center card-compact">
                    <div class="stat-icon bg-success text-white">
                        <i class="fas fa-ticket-alt fa-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h6 class="text-muted mb-1">Mes réservations</h6>
                        <h5 class="mb-0">{{ $totalReservations }}</h5>
                        <a href="{{ route('client.reservations') }}" class="btn btn-sm btn-link px-0">Voir toutes mes réservations</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Vols à venir -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm dashboard-card h-100">
                <div class="card-body d-flex align-items-center card-compact">
                    <div class="stat-icon bg-info text-white">
                        <i class="fas fa-plane-departure fa-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h6 class="text-muted mb-1">Vols à venir</h6>
                        <h5 class="mb-0">{{ $upcomingFlights->count() }}</h5>
                        <a href="{{ route('flights.index') }}" class="btn btn-sm btn-link px-0">Explorer les vols disponibles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <!-- Réservations récentes -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Réservations récentes</h5>
                    <a href="{{ route('client.reservations') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($reservations->take(3) as $reservation)
                        <a href="{{ route('client.reservations.show', $reservation->id) }}" class="list-group-item list-group-item-action reservation-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 text-primary">Réservation #{{ $reservation->id }}</h6>
                                    <p class="mb-1 text-muted small">{{ $reservation->tickets->count() }} billet(s)</p>
                                </div>
                                <span class="badge badge-info badge-pill">{{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center py-4">
                            <p class="text-muted mb-0">Vous n'avez pas encore de réservations</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Vols prochains -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Mes prochains vols</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($upcomingFlights as $ticket)
                        <div class="list-group-item flight-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-1 text-primary">Vol #{{ $ticket->flight->id }}</h6>
                                    <p class="mb-1 small"><span class="font-weight-bold">Passager:</span> {{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="mb-1 small text-muted">Départ:</p>
                                    <p class="mb-0 badge badge-light">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center py-4">
                            <p class="text-muted mb-0">Vous n'avez pas de vols à venir</p>
                            <a href="{{ route('flights.index') }}" class="btn btn-sm btn-primary mt-2">Réserver un vol</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection