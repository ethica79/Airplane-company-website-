@extends('layouts.app')

@section('title', 'Finalisation de votre réservation - Paiement')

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

    /* Animations et effets */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slide-in {
        animation: slideInUp 0.4s ease-out forwards;
    }
    
    .payment-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .payment-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border-left-color: var(--primary);
    }
    
    .payment-card:nth-child(1) { animation-delay: 0.1s; }
    .payment-card:nth-child(2) { animation-delay: 0.2s; }
    .payment-card:nth-child(3) { animation-delay: 0.3s; }
    
    /* Styles des composants */
    .payment-container {
        max-width: 1000px;
        margin: 0 auto 3rem;
    }
    
    .flight-summary {
        background-color: var(--primary-light);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .payment-method-card {
        border: 2px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .payment-method-card.selected {
        border-color: var(--primary);
        background-color: var(--primary-light);
    }
    
    .payment-method-card:hover:not(.selected) {
        border-color: #cbd5e1;
        background-color: #f8fafc;
    }
    
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
    }
    
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
    }
    
    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 2px;
        background-color: var(--border-color);
        top: 1rem;
        left: 50%;
        z-index: 0;
    }
    
    .step-number {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background-color: #fff;
        border: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
        z-index: 1;
        margin-bottom: 0.5rem;
    }
    
    .step.active .step-number {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    
    .step.completed .step-number {
        background-color: var(--success);
        border-color: var(--success);
        color: #fff;
    }
    
    .step-label {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    
    .step.active .step-label {
        color: var(--primary);
        font-weight: 600;
    }
    
    .passenger-card {
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    
    .passenger-header {
        background-color: var(--light-gray);
        padding: 0.75rem 1rem;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .passenger-body {
        padding: 1rem;
    }
    
    .ticket-detail {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }
    
    .flight-info {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .price-summary {
        background-color: var(--light-gray);
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .price-total {
        font-weight: 700;
        color: var(--text-dark);
        border-top: 1px solid var(--border-color);
        padding-top: 0.5rem;
        margin-top: 0.5rem;
        font-size: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="payment-container">
        <!-- En-tête et étapes du processus -->
        <h1 class="mb-4 text-2xl font-semibold">Finalisation de votre réservation</h1>
        
        <div class="step-indicator mb-5">
            <div class="step completed">
                <div class="step-number">1</div>
                <div class="step-label">Choix du vol</div>
            </div>
            <div class="step completed">
                <div class="step-number">2</div>
                <div class="step-label">Informations passagers</div>
            </div>
            <div class="step active">
                <div class="step-number">3</div>
                <div class="step-label">Paiement</div>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-label">Confirmation</div>
            </div>
        </div>
        
        <!-- Résumé de la réservation -->
        <div class="row mb-4">
            <div class="col-md-8">
                <!-- Récapitulatif des vols -->
                <div class="card shadow-sm mb-4 animate-slide-in payment-card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Récapitulatif de votre réservation</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $totalAmount = 0;
                        @endphp
                        
                        @foreach($cart as $flightId => $item)
                            @php
                                $flight = App\Models\Flight::find($flightId);
                                $totalAmount += $flight->price * $item['quantity'];
                            @endphp
                            <div class="flight-summary mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="text-primary mb-0">
                                        <i class="fas fa-plane-departure mr-1"></i> Vol {{ $flight->flight_number }}
                                    </h6>
                                    <span class="badge badge-primary">{{ $item['quantity'] }} passager(s)</span>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="ticket-detail">Départ</div>
                                        <div class="flight-info">
                                            {{ $flight->departAirport->city }} ({{ $flight->departAirport->code }})
                                        </div>
                                        <div class="ticket-detail">
                                            {{ \Carbon\Carbon::parse($flight->departure_time)->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2 text-center">
                                        <div class="d-none d-md-block">
                                            <i class="fas fa-arrow-right text-muted"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-5">
                                        <div class="ticket-detail">Arrivée</div>
                                        <div class="flight-info">
                                            {{ $flight->arrivalAirport->city }} ({{ $flight->arrivalAirport->code }})
                                        </div>
                                        <div class="ticket-detail">
                                            {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Informations de paiement -->
                <div class="card shadow-sm animate-slide-in payment-card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Méthode de paiement</h5>
                    </div>
                    <div class="card-body">
                        <form id="payment-form" method="POST" action="{{ route('reservation.process-payment') }}">
                            @csrf
                            
                            <!-- Méthodes de paiement -->
                            <div class="mb-4">
                                <div class="payment-method-card selected mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked>
                                        <label class="form-check-label d-flex justify-content-between align-items-center" for="card">
                                            <span>Carte bancaire</span>
                                            <div>
                                                <i class="fab fa-cc-visa fa-lg mr-1 text-primary"></i>
                                                <i class="fab fa-cc-mastercard fa-lg mr-1 text-danger"></i>
                                                <i class="fab fa-cc-amex fa-lg text-info"></i>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="payment-method-card mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                        <label class="form-check-label d-flex justify-content-between align-items-center" for="paypal">
                                            <span>PayPal</span>
                                            <i class="fab fa-paypal fa-lg text-primary"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Formulaire carte de crédit -->
                            <div id="credit-card-form">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="card_number">Numéro de carte</label>
                                        <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="expiry_date">Date d'expiration</label>
                                        <input type="text" class="form-control" id="expiry_date" placeholder="MM/AA" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="cvv">Code de sécurité (CVV)</label>
                                        <input type="text" class="form-control" id="cvv" placeholder="123" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="card_holder">Nom sur la carte</label>
                                        <input type="text" class="form-control" id="card_holder" placeholder="John Doe" required>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Résumé du prix -->
                <div class="card shadow-sm animate-slide-in payment-card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Résumé du prix</h5>
                    </div>
                    <div class="card-body">
                        <div class="price-summary">
                            @foreach($cart as $flightId => $item)
                                @php
                                    $flight = App\Models\Flight::find($flightId);
                                    $subtotal = $flight->price * $item['quantity'];
                                @endphp
                                <div class="price-row">
                                    <span>Vol {{ $flight->flight_number }} ({{ $item['quantity'] }} x {{ number_format($flight->price, 2, ',', ' ') }} €)</span>
                                    <span>{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                                </div>
                            @endforeach
                            
                            <div class="price-row">
                                <span>Taxes et frais</span>
                                <span>Inclus</span>
                            </div>
                            
                            <div class="price-row price-total">
                                <span>Total</span>
                                <span>{{ number_format($totalAmount, 2, ',', ' ') }} €</span>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" form="payment-form" class="btn btn-primary btn-block py-2">
                                <i class="fas fa-lock mr-2"></i>Payer maintenant
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt mr-1"></i> Paiement sécurisé
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Conditions et aide -->
                <div class="card mt-3 animate-slide-in">
                    <div class="card-body">
                        <h6 class="mb-2"><i class="fas fa-info-circle mr-1"></i> Informations</h6>
                        <ul class="pl-4 mb-0 text-muted" style="font-size: 0.85rem;">
                            <li>Le paiement est sécurisé</li>
                            <li>Les billets sont envoyés par email</li>
                            <li><a href="#">Conditions générales de vente</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Gestion de la sélection des méthodes de paiement
        $('.payment-method-card').click(function() {
            $('.payment-method-card').removeClass('selected');
            $(this).addClass('selected');
            $(this).find('input[type="radio"]').prop('checked', true);
            
            // Affiche/masque le formulaire de carte de crédit selon la méthode
            if ($(this).find('input[type="radio"]').val() === 'card') {
                $('#credit-card-form').show();
            } else {
                $('#credit-card-form').hide();
            }
        });
        
        // Formatage du numéro de carte
        $('#card_number').on('input', function() {
            var value = $(this).val().replace(/\D/g, '');
            var formattedValue = '';
            
            for (var i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formattedValue += ' ';
                }
                formattedValue += value.charAt(i);
            }
            
            $(this).val(formattedValue);
        });
        
        // Formatage de la date d'expiration
        $('#expiry_date').on('input', function() {
            var value = $(this).val().replace(/\D/g, '');
            
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            
            $(this).val(value);
        });
        
        // Limite du CVV à 3 ou 4 chiffres
        $('#cvv').on('input', function() {
            var value = $(this).val().replace(/\D/g, '');
            $(this).val(value.substring(0, 4));
        });
    });
</script>
@endsection