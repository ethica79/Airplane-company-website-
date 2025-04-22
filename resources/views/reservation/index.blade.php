@extends('layouts.app')

@section('title', 'Finalisation de votre réservation')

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

    /* Animations et transitions */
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

    .animate-fade-in {
        animation: fadeInUp 0.5s ease-out forwards;
    }

    .animate-delay-1 { animation-delay: 0.1s; }
    .animate-delay-2 { animation-delay: 0.2s; }
    .animate-delay-3 { animation-delay: 0.3s; }

    /* Styles généraux */
    .reservation-container {
        max-width: 1000px;
        margin: 0 auto 4rem;
    }
    
    /* Indicateur d'étapes */
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .step-indicator::before {
        content: '';
        position: absolute;
        top: 1.25rem;
        left: 2rem;
        right: 2rem;
        height: 2px;
        background-color: var(--border-color);
        z-index: 0;
    }
    
    .step {
        position: relative;
        z-index: 1;
        text-align: center;
        flex: 1;
    }
    
    .step-number {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background-color: white;
        border: 2px solid var(--border-color);
        color: var(--text-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        transition: all 0.3s ease;
    }
    
    .step.active .step-number {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
        box-shadow: 0 0 0 5px var(--primary-light);
    }
    
    .step.completed .step-number {
        background-color: var(--success);
        border-color: var(--success);
        color: white;
    }
    
    .step-title {
        font-size: 0.875rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    
    .step.active .step-title {
        color: var(--primary);
        font-weight: 600;
    }
    
    .step.completed .step-title {
        color: var(--success);
    }
    
    /* Cartes et sections */
    .reservation-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        overflow: hidden;
        border-left: 4px solid transparent;
    }
    
    .reservation-card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-3px);
        border-left-color: var(--primary);
    }
    
    .card-header {
        padding: 1rem 1.5rem;
        background-color: var(--light-gray);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    /* Style des vols */
    .flight-item {
        display: flex;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        background-color: var(--light-gray);
        border-left: 3px solid var(--primary);
    }
    
    .flight-icon {
        background-color: var(--primary-light);
        color: var(--primary);
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-right: 1rem;
    }
    
    .flight-details {
        flex: 1;
    }
    
    .flight-route {
        display: flex;
        align-items: center;
        margin-top: 0.5rem;
    }
    
    .flight-route-divider {
        flex: 1;
        height: 2px;
        background-color: var(--border-color);
        margin: 0 1rem;
        position: relative;
    }
    
    .flight-route-divider::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 1.25rem;
        height: 1.25rem;
        background-color: white;
        border: 2px solid var(--primary);
        border-radius: 50%;
    }
    
    .flight-time {
        font-weight: 600;
        font-size: 1rem;
        color: var(--text-dark);
    }
    
    .flight-airport {
        font-size: 0.875rem;
        color: var(--text-muted);
    }
    
    .flight-price {
        text-align: right;
        padding-left: 1rem;
        border-left: 1px solid var(--border-color);
    }
    
    .price-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.25rem;
    }
    
    .price-label {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    
    /* Formulaire de passager */
    .passenger-form {
        background-color: white;
        border-radius: 0.5rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid var(--border-color);
    }
    
    .passenger-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--border-color);
    }
    
    /* Résumé du prix */
    .price-summary {
        background-color: var(--light-gray);
        border-radius: 0.5rem;
        padding: 1.25rem;
    }
    
    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }
    
    .price-divider {
        border-top: 1px solid var(--border-color);
        margin: 0.75rem 0;
    }
    
    .total-price-row {
        display: flex;
        justify-content: space-between;
        font-weight: 700;
        color: var(--text-dark);
        font-size: 1.2rem;
    }
    
    .btn-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-continue {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }
    
    .btn-continue:hover {
        background-color: var(--primary-hover);
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div class="container py-4 reservation-container">
    <!-- Indicateur d'étapes -->
    <div class="step-indicator mb-4">
        <div class="step completed">
            <div class="step-number">
                <i class="fas fa-check"></i>
            </div>
            <div class="step-title">Sélection du vol</div>
        </div>
        <div class="step active">
            <div class="step-number">2</div>
            <div class="step-title">Informations</div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-title">Paiement</div>
        </div>
        <div class="step">
            <div class="step-number">4</div>
            <div class="step-title">Confirmation</div>
        </div>
    </div>

    <h1 class="mb-4 text-2xl font-semibold">Finalisation de votre réservation</h1>

    @if(session('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('reservation.confirm') }}" method="POST">
        @csrf
        
        <!-- Récapitulatif du panier -->
        <div class="reservation-card animate-fade-in animate-delay-1">
            <div class="card-header">
                <h2 class="text-lg font-semibold">Récapitulatif de votre réservation</h2>
            </div>
            <div class="card-body">
                @php
                    $total = 0;
                @endphp

                @foreach($cart as $flightId => $item)
                    @php
                        $flight = App\Models\Flight::with(['departAirport', 'arrivalAirport'])->find($flightId);
                        if ($flight) {
                            $subtotal = $flight->price * $item['quantity'];
                            $total += $subtotal;
                        }
                    @endphp
                    @if($flight)
                        <div class="flight-item">
                            <div class="flight-icon">
                                <i class="fas fa-plane-departure"></i>
                            </div>
                            <div class="flight-details">
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-1 font-semibold">Vol {{ $flight->flight_number }}</h5>
                                    <span class="badge badge-primary">{{ $item['quantity'] }} passager(s)</span>
                                </div>
                                <p class="mb-2 text-sm text-muted">{{ \Carbon\Carbon::parse($flight->departure_time)->format('d/m/Y') }}</p>
                                <div class="flight-route">
                                    <div class="text-center">
                                        <div class="flight-time">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</div>
                                        <div class="flight-airport">{{ $flight->departAirport->code }}</div>
                                    </div>
                                    <div class="flight-route-divider"></div>
                                    <div class="text-center">
                                        <div class="flight-time">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</div>
                                        <div class="flight-airport">{{ $flight->arrivalAirport->code }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flight-price">
                                <div class="price-value">{{ number_format($subtotal, 2, ',', ' ') }} €</div>
                                <div class="price-label">{{ $item['quantity'] }} x {{ number_format($flight->price, 2, ',', ' ') }} €</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Informations du contact principal -->
        <div class="reservation-card animate-fade-in animate-delay-2">
            <div class="card-header">
                <h2 class="text-lg font-semibold">Informations de contact</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">Prénom</label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Nom</label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails des passagers -->
        <div class="reservation-card animate-fade-in animate-delay-3">
            <div class="card-header">
                <h2 class="text-lg font-semibold">Détails des passagers</h2>
            </div>
            <div class="card-body">
                @foreach($cart as $flightId => $item)
                    @php
                        $flight = App\Models\Flight::find($flightId);
                    @endphp
                    @if($flight)
                        <div class="mb-4">
                            <h5 class="mb-3">Vol {{ $flight->flight_number }} - {{ $flight->departAirport->code }} → {{ $flight->arrivalAirport->code }}</h5>
                            
                            @for($i = 0; $i < $item['quantity']; $i++)
                                <div class="passenger-form">
                                    <div class="passenger-header">
                                        <h6 class="mb-0">Passager {{ $i + 1 }}</h6>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Prénom</label>
                                            <input type="text" name="passenger_first_name[{{ $flightId }}][{{ $i }}]" class="form-control @error('passenger_first_name.'.$flightId.'.'.$i) is-invalid @enderror" required>
                                            @error('passenger_first_name.'.$flightId.'.'.$i)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nom</label>
                                            <input type="text" name="passenger_last_name[{{ $flightId }}][{{ $i }}]" class="form-control @error('passenger_last_name.'.$flightId.'.'.$i) is-invalid @enderror" required>
                                            @error('passenger_last_name.'.$flightId.'.'.$i)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Récapitulatif du prix -->
        <div class="row">
            <div class="col-md-7">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        J'accepte les <a href="#" target="_blank">conditions générales</a> et la <a href="#" target="_blank">politique de confidentialité</a>
                    </label>
                </div>
            </div>
            <div class="col-md-5">
                <div class="price-summary">
                    <div class="price-row">
                        <span>Total des vols</span>
                        <span>{{ number_format($total, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="price-row">
                        <span>Taxes et frais</span>
                        <span>Inclus</span>
                    </div>
                    <div class="price-divider"></div>
                    <div class="total-price-row">
                        <span>Total</span>
                        <span>{{ number_format($total, 2, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="btn-actions">
            <a href="{{ route('panier.view') }}" class="btn btn-outline-secondary btn-back">
                <i class="fas fa-arrow-left"></i> Retour au panier
            </a>
            <button type="submit" class="btn-continue">
                Continuer vers le paiement <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </form>
</div>
@endsection