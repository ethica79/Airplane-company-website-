@extends('layouts.app')

@section('title', 'Finalisation de votre réservation - Gentle Airlines')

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
    
    /* Conteneur principal et animations */
    .reservation-form-container {
        max-width: 1000px;
        margin: 0 auto 4rem;
        animation: fadeIn 0.6s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    /* Indicateur d'étapes */
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        position: relative;
        padding: 0 1rem;
    }
    
    .step-indicator::before {
        content: '';
        position: absolute;
        top: 1.25rem;
        left: 0;
        right: 0;
        height: 2px;
        background-color: var(--border-color);
        z-index: 0;
    }
    
    .step {
        flex: 1;
        text-align: center;
        position: relative;
        z-index: 1;
    }
    
    .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background-color: white;
        border: 2px solid var(--border-color);
        color: var(--text-muted);
        font-weight: 600;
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
        transition: all 0.3s ease;
    }
    
    .step.active .step-title {
        color: var(--primary);
        font-weight: 600;
    }
    
    .step.completed .step-title {
        color: var(--success);
    }
    
    /* Sections du formulaire */
    .form-section {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.04);
        margin-bottom: 1.75rem;
        overflow: hidden;
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-out;
        animation-fill-mode: both;
    }
    
    .form-section:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }
    
    .form-section-header {
        background-color: var(--light-gray);
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
    }
    
    .form-section-body {
        padding: 1.5rem;
    }
    
    /* Animation de délai pour les sections */
    .form-section:nth-child(1) { animation-delay: 0.1s; }
    .form-section:nth-child(2) { animation-delay: 0.2s; }
    .form-section:nth-child(3) { animation-delay: 0.3s; }
    .form-section:nth-child(4) { animation-delay: 0.4s; }
    
    /* En-tête de section */
    .section-title {
        display: flex;
        align-items: center;
        margin-bottom: 0;
        font-size: 1.1rem;
        color: var(--text-dark);
    }
    
    .section-title i {
        margin-right: 0.75rem;
        color: var(--primary);
        font-size: 1.2rem;
    }
    
    /* Cartes de vol */
    .flight-card {
        border: none;
        border-left: 3px solid var(--primary);
        transition: all 0.3s ease;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-bottom: 1rem;
    }
    
    .flight-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .flight-icon {
        color: var(--primary);
        background-color: var(--primary-light);
        height: 2.5rem;
        width: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    
    .flight-route {
        position: relative;
        padding: 0 15px;
    }
    
    .flight-line {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2px;
        background: #e5e7eb;
        z-index: 1;
    }
    
    .flight-icon-small {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        background: white;
        border-radius: 50%;
        padding: 3px;
    }
    
    /* Méthodes de paiement */
    .payment-options {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .payment-card {
        flex: 1 1 200px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }
    
    .payment-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
    }
    
    .payment-card.selected {
        border-color: var(--primary);
        background-color: var(--primary-light);
    }
    
    .payment-card-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        color: var(--text-muted);
    }
    
    .payment-card.selected .payment-card-icon {
        color: var(--primary);
    }
    
    .payment-card-title {
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    /* Formulaire de carte de crédit */
    .credit-card-form {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 1rem;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    
    /* Récapitulatif et total */
    .total-section {
        background-color: var(--light-gray);
        border-radius: 10px;
        padding: 1.5rem;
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
        margin-top: 0.5rem;
    }
    
    /* Boutons d'action */
    .btn-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
    }
    
    .btn-back {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-continue {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 8px;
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
    
    /* Adaptations pour mobile */
    @media (max-width: 768px) {
        .step-indicator {
            margin-bottom: 2rem;
        }
        
        .step-title {
            font-size: 0.75rem;
        }
        
        .section-title {
            font-size: 1rem;
        }
        
        .payment-card {
            flex: 1 1 100%;
        }
    }
</style>
@endsection

@section('content')
    <div class="container reservation-form-container">
        <!-- Indicateur d'étape -->
        <div class="step-indicator">
            <div class="step completed">
                <div class="step-number">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-title">Panier</div>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <div class="step-title">Informations</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-title">Confirmation</div>
            </div>
        </div>
        
        <h2 class="mb-4 text-center">Finaliser votre réservation</h2>
        
        @if(session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('reservation.confirm') }}" method="POST">
            @csrf
            
            <!-- Informations personnelles -->
            <div class="form-section">
                <div class="form-section-header">
                    <h4 class="section-title"><i class="fas fa-user-circle"></i> Informations personnelles</h4>
                </div>
                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">Prénom</label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Nom</label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Récapitulatif du panier -->
            <div class="form-section">
                <div class="form-section-header">
                    <h4 class="section-title"><i class="fas fa-plane"></i> Détails des vols</h4>
                </div>
                <div class="form-section-body">
                    @foreach($cartItems as $flight)
                        <div class="flight-card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-1 col-md-2 mb-3 mb-md-0 text-center">
                                        <div class="flight-icon">
                                            <i class="fas fa-plane-departure"></i>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 mb-3 mb-md-0">
                                        <h5 class="mb-0">{{ $flight->flight_number }}</h5>
                                        <p class="text-muted mb-1">{{ \Carbon\Carbon::parse($flight->departure_time)->format('d/m/Y') }}</p>
                                        <span class="badge bg-primary">{{ \Carbon\Carbon::parse($flight->departure_time)->diffForHumans() }}</span>
                                    </div>
                                    <div class="col-lg-5 col-md-6 mb-3 mb-md-0">
                                        <div class="d-flex align-items-center flight-route">
                                            <div class="text-center">
                                                <div class="fw-bold">{{ $flight->departureAirport->code }}</div>
                                                <div class="small text-muted">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</div>
                                            </div>
                                            <div class="flex-grow-1 mx-3 position-relative">
                                                <div class="flight-line"></div>
                                                <div class="flight-icon-small">
                                                    <i class="fas fa-plane text-primary" style="font-size: 0.75rem;"></i>
                                                </div>
                                                <div class="text-center small text-muted mt-1">{{ \Carbon\Carbon::parse($flight->departure_time)->diff(\Carbon\Carbon::parse($flight->arrival_time))->format('%h:%I') }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="fw-bold">{{ $flight->arrivalAirport->code }}</div>
                                                <div class="small text-muted">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12 text-lg-end text-center">
                                        <div class="fw-bold text-primary fs-5">{{ number_format($flight->price, 2) }} €</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Méthode de paiement -->
            <div class="form-section">
                <div class="form-section-header">
                    <h4 class="section-title"><i class="fas fa-credit-card"></i> Méthode de paiement</h4>
                </div>
                <div class="form-section-body">
                    <div class="payment-options">
                        <div class="payment-card selected">
                            <input type="radio" name="payment_method" id="card" value="card" class="d-none" checked>
                            <div class="payment-card-icon">
                                <i class="far fa-credit-card"></i>
                            </div>
                            <div class="payment-card-title">Carte bancaire</div>
                            <div class="payment-card-brands">
                                <i class="fab fa-cc-visa me-1"></i>
                                <i class="fab fa-cc-mastercard me-1"></i>
                                <i class="fab fa-cc-amex"></i>
                            </div>
                        </div>
                        
                        <div class="payment-card">
                            <input type="radio" name="payment_method" id="paypal" value="paypal" class="d-none">
                            <div class="payment-card-icon">
                                <i class="fab fa-paypal"></i>
                            </div>
                            <div class="payment-card-title">PayPal</div>
                            <div class="payment-card-description text-muted small">
                                Paiement rapide et sécurisé
                            </div>
                        </div>
                    </div>
                    
                    <div id="card-details" class="credit-card-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="card_number" class="form-label">Numéro de carte</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456">
                                    <span class="input-group-text text-muted"><i class="fas fa-lock"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="card_name" class="form-label">Nom sur la carte</label>
                                <input type="text" class="form-control" id="card_name">
                            </div>
                            <div class="col-md-4">
                                <label for="card_expiry" class="form-label">Date d'expiration</label>
                                <input type="text" class="form-control" id="card_expiry" placeholder="MM/AA">
                            </div>
                            <div class="col-md-4">
                                <label for="card_cvv" class="form-label">CVV</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="card_cvv" placeholder="123">
                                    <span class="input-group-text" data-bs-toggle="tooltip" data-bs-placement="top" title="Les 3 chiffres au dos de votre carte">
                                        <i class="fas fa-question-circle"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Récapitulatif et total -->
            <div class="form-section">
                <div class="form-section-header">
                    <h4 class="section-title"><i class="fas fa-receipt"></i> Récapitulatif</h4>
                </div>
                <div class="form-section-body">
                    <div class="total-section">
                        <div class="price-row">
                            <span>Sous-total</span>
                            <span>{{ number_format($total, 2) }} €</span>
                        </div>
                        <div class="price-row">
                            <span>Taxes et frais</span>
                            <span>0.00 €</span>
                        </div>
                        <div class="price-divider"></div>
                        <div class="total-price-row">
                            <span>Total</span>
                            <span>{{ number_format($total, 2) }} €</span>
                        </div>
                        
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" target="_blank">conditions générales</a> et la <a href="#" target="_blank">politique de confidentialité</a>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="btn-actions">
                <a href="{{ route('cart.view') }}" class="btn btn-outline-secondary btn-back">
                    <i class="fas fa-arrow-left"></i> Retour au panier
                </a>
                <button type="submit" class="btn btn-continue">
                    Confirmer et payer <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Animation des sections au chargement
        $('.form-section').each(function(index) {
            $(this).css('animation-delay', (index * 0.1) + 's');
        });
        
        // Gestion des méthodes de paiement
        $('.payment-card').on('click', function() {
            $('.payment-card').removeClass('selected');
            $(this).addClass('selected');
            $(this).find('input[type="radio"]').prop('checked', true);
            
            if($(this).find('input').val() === 'card') {
                $('#card-details').slideDown(300);
            } else {
                $('#card-details').slideUp(300);
            }
        });
        
        // Formatage du numéro de carte
        $('#card_number').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            let formatted = '';
            
            for(let i = 0; i < value.length; i++) {
                if(i > 0 && i % 4 === 0) {
                    formatted += ' ';
                }
                formatted += value[i];
            }
            
            $(this).val(formatted);
        });
        
        // Formatage de la date d'expiration
        $('#card_expiry').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            
            if(value.length > 2) {
                $(this).val(value.substring(0, 2) + '/' + value.substring(2, 4));
            }
        });
        
        // Limiter les caractères du CVV
        $('#card_cvv').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            $(this).val(value.substring(0, 3));
        });
        
        // Initialisation des tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection
