@extends('layouts.app')

@section('title', 'Mes réservations')

@section('styles')
<style>
    /* Animation d'entrée pour les cartes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translate3d(0, 20px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    .reservation-card {
        animation: fadeInUp 0.4s ease-out forwards;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .reservation-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border-left-color: #4f46e5;
    }
    
    .reservation-card:nth-child(1) { animation-delay: 0.1s; }
    .reservation-card:nth-child(2) { animation-delay: 0.2s; }
    .reservation-card:nth-child(3) { animation-delay: 0.3s; }
    .reservation-card:nth-child(4) { animation-delay: 0.4s; }
    .reservation-card:nth-child(5) { animation-delay: 0.5s; }
    
    /* Style pour les badges */
    .badge-custom {
        display: inline-block;
        padding: 0.25em 0.6em;
        font-size: 0.75em;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
    }
    
    .badge-primary {
        color: #fff;
        background-color: #4f46e5;
    }
    
    .badge-info {
        color: #fff;
        background-color: #0ea5e9;
    }

    .card-compact {
        padding: 0.75rem 1.25rem;
    }
    
    .reservation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        margin-bottom: 0.75rem;
    }
    
    .reservation-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .reservation-detail {
        flex: 1;
        min-width: 150px;
        margin: 0.5rem 0;
    }
    
    .detail-label {
        display: block;
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }
    
    .detail-value {
        font-weight: 600;
        color: #111827;
    }
    
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }
    
    .empty-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f3f4f6;
        border-radius: 50%;
        margin-bottom: 1rem;
    }
    
    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #111827;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Mes réservations</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-action">
            <i class="fas fa-arrow-left"></i> Tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Historique des réservations</h2>
                <a href="{{ route('flights.index') }}" class="btn btn-sm btn-primary btn-action">
                    <i class="fas fa-plus-circle"></i> Nouvelle réservation
                </a>
            </div>
        </div>

        @if($reservations->count() > 0)
            @foreach($reservations as $reservation)
                @php
                    $total = 0;
                    foreach($reservation->tickets as $ticket) {
                        if ($ticket->flight) {
                            $total += $ticket->flight->price;
                        }
                    }
                @endphp
                <div class="col-md-12 mb-3">
                    <div class="card shadow-sm reservation-card">
                        <div class="card-body p-0">
                            <div class="reservation-header card-compact">
                                <div class="d-flex align-items-center">
                                    <div class="mr-2">
                                        <span class="badge badge-custom badge-primary">Réservation #{{ $reservation->id }}</span>
                                    </div>
                                    <small class="text-muted ml-2">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <a href="{{ route('client.reservations.show', $reservation->id) }}" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                            </div>
                            
                            <div class="reservation-content card-compact">
                                <div class="reservation-detail">
                                    <span class="detail-label">Destination</span>
                                    @if($reservation->tickets->count() > 0 && $reservation->tickets->first()->flight)
                                        <span class="detail-value">{{ $reservation->tickets->first()->flight->arrivalAirport->city ?? 'Non disponible' }}</span>
                                    @else
                                        <span class="detail-value text-muted">Non disponible</span>
                                    @endif
                                </div>
                                
                                <div class="reservation-detail">
                                    <span class="detail-label">Nombre de billets</span>
                                    <span class="detail-value">
                                        <span class="badge badge-custom badge-info">{{ $reservation->tickets->count() }}</span>
                                    </span>
                                </div>
                                
                                <div class="reservation-detail">
                                    <span class="detail-label">Date de voyage</span>
                                    @if($reservation->tickets->count() > 0 && $reservation->tickets->first()->flight)
                                        <span class="detail-value">{{ \Carbon\Carbon::parse($reservation->tickets->first()->flight->departure_time)->format('d/m/Y') }}</span>
                                    @else
                                        <span class="detail-value text-muted">Non disponible</span>
                                    @endif
                                </div>
                                
                                <div class="reservation-detail">
                                    <span class="detail-label">Total</span>
                                    <span class="detail-value text-primary">{{ number_format($total, 2, ',', ' ') }} €</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            
            @if($reservations->hasPages())
                <div class="col-md-12">
                    <div class="d-flex justify-content-center mt-3">
                        {{ $reservations->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-ticket-alt text-muted"></i>
                        </div>
                        <h5>Aucune réservation</h5>
                        <p class="text-muted mb-4">Vous n'avez pas encore effectué de réservation.</p>
                        <a href="{{ route('flights.index') }}" class="btn btn-primary btn-action">
                            <i class="fas fa-plane-departure"></i> Réserver un vol
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection