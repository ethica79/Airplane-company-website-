@extends('layouts.app')

@section('title', 'Détails de la réservation #' . $reservation->id)

@section('styles')
<style>
    /* Animations et transitions */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .reservation-card {
        animation: fadeIn 0.4s ease-out forwards;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .reservation-card:hover {
        border-left-color: #4f46e5;
    }
    
    .ticket-card {
        animation: fadeIn 0.4s ease-out forwards;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .ticket-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border-left-color: #4f46e5;
    }
    
    .ticket-card:nth-child(1) { animation-delay: 0.1s; }
    .ticket-card:nth-child(2) { animation-delay: 0.2s; }
    .ticket-card:nth-child(3) { animation-delay: 0.3s; }
    
    /* Badges et étiquettes */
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
    }
    
    .badge-primary {
        color: #fff;
        background-color: #4f46e5;
    }
    
    .badge-info {
        color: #fff;
        background-color: #0ea5e9;
    }

    .badge-success {
        color: #fff;
        background-color: #10b981;
    }
    
    /* Layout des informations */
    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 0.5rem;
        opacity: 0.8;
    }
    
    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .info-list li {
        padding: 0.75rem 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    .info-list li:last-child {
        border-bottom: none;
    }
    
    .info-label {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .info-value {
        font-weight: 500;
        color: #111827;
    }
    
    /* Carte de vol */
    .flight-header {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }
    
    .flight-number {
        margin: 0 0 0 0.5rem;
        color: #4f46e5;
        font-weight: 600;
    }
    
    .flight-icon {
        width: 36px;
        height: 36px;
        background-color: #EEF2FF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
    }
    
    .airports {
        display: flex;
        align-items: center;
        margin: 1rem 0;
    }
    
    .airport {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 100px;
    }
    
    .airport-code {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
    }
    
    .airport-name {
        font-size: 0.75rem;
        color: #6b7280;
        text-align: center;
    }
    
    .flight-line {
        flex-grow: 1;
        height: 2px;
        background-color: #e5e7eb;
        position: relative;
        margin: 0 1rem;
    }
    
    .flight-line::after {
        content: '';
        position: absolute;
        right: -4px;
        top: -4px;
        width: 10px;
        height: 10px;
        border-top: 2px solid #e5e7eb;
        border-right: 2px solid #e5e7eb;
        transform: rotate(45deg);
    }
    
    .flight-times {
        display: flex;
        justify-content: space-between;
        margin: 0.5rem 0 1rem;
    }
    
    .time-block {
        text-align: center;
    }
    
    .time {
        font-weight: 600;
        font-size: 1rem;
    }
    
    .date {
        color: #6b7280;
        font-size: 0.75rem;
    }
    
    .passenger-info {
        background-color: #f9fafb;
        padding: 0.75rem;
        border-radius: 0.375rem;
        margin-top: 1rem;
    }
    
    .passenger-name {
        font-weight: 500;
        color: #111827;
        margin-bottom: 0.25rem;
    }
    
    .btn-download {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: #4f46e5;
        color: white;
        font-weight: 500;
        border-radius: 0.375rem;
        padding: 0.5rem 1rem;
        transition: all 0.2s;
        text-decoration: none;
        border: none;
    }
    
    .btn-download:hover {
        background-color: #4338ca;
        transform: translateY(-1px);
        color: white;
        text-decoration: none;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #4f46e5;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-back:hover {
        color: #4338ca;
        text-decoration: none;
    }

    .duration-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color: #6b7280;
        font-weight: 500;
    }
    
    .flight-path-container {
        position: relative;
        margin: 1rem 0;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('client.reservations') }}" class="btn-back mb-2">
                <i class="fas fa-arrow-left"></i> Retour aux réservations
            </a>
            <h1 class="h3 mb-0">
                <span class="badge badge-custom badge-primary mr-2">Réservation #{{ $reservation->id }}</span>
                <span class="text-muted font-weight-normal">
                    <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}
                </span>
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- Informations sur la réservation -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm reservation-card">
                <div class="card-body">
                    <h2 class="section-title">
                        <i class="fas fa-info-circle"></i> Informations de réservation
                    </h2>
                    
                    <ul class="info-list">
                        <li>
                            <span class="info-label">Numéro de réservation</span>
                            <span class="info-value">{{ $reservation->id }}</span>
                        </li>
                        <li>
                            <span class="info-label">Date de réservation</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}</span>
                        </li>
                        <li>
                            <span class="info-label">Contact principal</span>
                            <span class="info-value">{{ $reservation->first_name }} {{ $reservation->last_name }}</span>
                        </li>
                        <li>
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $reservation->email }}</span>
                        </li>
                        <li>
                            <span class="info-label">Nombre de billets</span>
                            <span class="info-value">
                                <span class="badge badge-custom badge-info">{{ $reservation->tickets->count() }}</span>
                            </span>
                        </li>
                        @php
                            $total = 0;
                            foreach($reservation->tickets as $t) {
                                if ($t->flight) {
                                    $total += $t->flight->price;
                                }
                            }
                        @endphp
                        <li>
                            <span class="info-label">Total payé</span>
                            <span class="info-value text-primary font-weight-bold">{{ number_format($total, 2, ',', ' ') }} €</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Liste des billets -->
        <div class="col-lg-8">
            <h2 class="section-title">
                <i class="fas fa-ticket-alt"></i> Billets 
                <span class="badge badge-custom badge-info ml-2">{{ $reservation->tickets->count() }}</span>
            </h2>
            
            @foreach($reservation->tickets as $ticket)
                <div class="card shadow-sm mb-4 ticket-card">
                    <div class="card-body">
                        <div class="flight-header">
                            <div class="flight-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h3 class="flight-number">Vol #{{ $ticket->flight->flight_number ?? $ticket->flight->id }}</h3>
                            <div class="ml-auto">
                                <span class="badge badge-custom badge-success">
                                    <i class="fas fa-check"></i> Confirmé
                                </span>
                            </div>
                        </div>
                        
                        <div class="airports">
                            <div class="airport">
                                <div class="airport-code">{{ $ticket->flight->departAirport->code }}</div>
                                <div class="airport-name">{{ $ticket->flight->departAirport->name }}</div>
                            </div>
                            
                            <div class="flight-path-container">
                                <div class="flight-line"></div>
                                @php
                                    $departure = \Carbon\Carbon::parse($ticket->flight->departure_time);
                                    $arrival = \Carbon\Carbon::parse($ticket->flight->arrival_time);
                                    $duration = $departure->diff($arrival);
                                    $durationStr = '';
                                    if ($duration->h > 0) {
                                        $durationStr .= $duration->h . 'h ';
                                    }
                                    $durationStr .= $duration->i . 'min';
                                @endphp
                                <div class="duration-badge">
                                    <i class="far fa-clock mr-1"></i> {{ $durationStr }}
                                </div>
                            </div>
                            
                            <div class="airport">
                                <div class="airport-code">{{ $ticket->flight->arrivalAirport->code }}</div>
                                <div class="airport-name">{{ $ticket->flight->arrivalAirport->name }}</div>
                            </div>
                        </div>
                        
                        <div class="flight-times">
                            <div class="time-block">
                                <div class="time">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('H:i') }}</div>
                                <div class="date">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d M Y') }}</div>
                            </div>
                            <div class="time-block">
                                <div class="time">{{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('H:i') }}</div>
                                <div class="date">{{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('d M Y') }}</div>
                            </div>
                        </div>
                        
                        <div class="passenger-info">
                            <div class="mb-2">
                                <span class="text-muted font-weight-bold">Passager</span>
                            </div>
                            <div class="passenger-name">
                                <i class="fas fa-user mr-1"></i> {{ $ticket->passager_first_name }} {{ $ticket->passager_last_name }}
                            </div>
                            <div class="text-muted small">{{ $ticket->passager_email }}</div>
                        </div>
                        
                        <!-- Bouton pour télécharger le billet -->
                        <div class="mt-4 text-right">
                            <a href="#" class="btn-download">
                                <i class="fas fa-download"></i> 
                                Télécharger le billet
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection