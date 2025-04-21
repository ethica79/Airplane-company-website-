@extends('layouts.app')

@section('styles')
<style>
    /* Animation d'entrée pour les cartes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translate3d(0, 30px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.4s ease-out forwards;
    }
    
    /* Styles pour les cartes */
    .reservation-card {
        animation: fadeInUp 0.4s ease-out forwards;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .reservation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    /* Style pour les badges */
    .badge {
        display: inline-block;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
    }
    
    .badge-primary {
        color: #fff;
        background-color: #4f46e5;
    }
    
    .badge-info {
        color: #fff;
        background-color: #0ea5e9;
    }

    /* Style pour les étiquettes */
    .detail-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    /* Style pour les valeurs */
    .detail-value {
        font-weight: 500;
        color: #1f2937;
        font-size: 0.95rem;
    }
    
    /* Style pour les étapes */
    .steps-container {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .steps-container::before {
        content: "";
        position: absolute;
        top: 1.5rem;
        height: 2px;
        width: 100%;
        background: #e5e7eb;
        z-index: 0;
    }
    
    .step {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
    }
    
    .step-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #e5e7eb;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    
    .step.active .step-icon {
        border-color: #4f46e5;
        background: #4f46e5;
        color: white;
    }
    
    .step-text {
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .step.active .step-text {
        color: #4f46e5;
        font-weight: 600;
    }
    
    /* Mise en forme du formulaire */
    .input-group {
        margin-bottom: 1rem;
    }
    
    .input-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        color: #374151;
    }
    
    .input-field {
        width: 100%;
        padding: 0.625rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        font-size: 0.875rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .input-field:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.25);
        outline: none;
    }
    
    /* Style pour le récapitulatif */
    .summary-row {
        padding: 0.75rem 0;
        display: flex;
        justify-content: space-between;
    }
    
    .summary-row:not(:last-child) {
        border-bottom: 1px solid #e5e7eb;
    }
    
    .summary-total {
        font-weight: 700;
        color: #1f2937;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
        border-top: 2px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
    }
    
    .summary-total-amount {
        font-size: 1.25rem;
        color: #4f46e5;
    }
    
    /* Personnalisation des boutons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid transparent;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background-color: #4f46e5;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #4338ca;
    }
    
    .btn-outline {
        border-color: #d1d5db;
        background-color: white;
        color: #4b5563;
    }
    
    .btn-outline:hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
    }

    /* Styles pour les effets de survol sur les champs */
    .passenger-info {
        transition: background-color 0.3s ease;
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .passenger-info:hover {
        background-color: #f9fafb;
    }
</style>
@endsection

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <!-- Barre de progression -->
        <div class="steps-container mb-8">
            <div class="step">
                <div class="step-icon">1</div>
                <div class="step-text">Sélection</div>
            </div>
            <div class="step">
                <div class="step-icon">2</div>
                <div class="step-text">Panier</div>
            </div>
            <div class="step active">
                <div class="step-icon">3</div>
                <div class="step-text">Réservation</div>
            </div>
            <div class="step">
                <div class="step-icon">4</div>
                <div class="step-text">Confirmation</div>
            </div>
        </div>
        
        <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Finaliser votre réservation</h1>
        
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md animate-fade-in-up" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        <form method="POST" action="{{ route('reservation.confirm') }}">
            @csrf
            
            <!-- Informations principales du client -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6 reservation-card">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h2 class="ml-3 text-xl font-semibold text-gray-800">Informations du contact principal</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="input-group">
                        <label for="first_name" class="input-label">Prénom</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required
                               class="input-field">
                        @error('first_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="input-group">
                        <label for="last_name" class="input-label">Nom</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                               class="input-field">
                        @error('last_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="input-group md:col-span-2">
                        <label for="email" class="input-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="input-field">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Liste des vols et passagers -->
            @if(isset($cart) && count($cart) > 0)
                @foreach($cart as $flightId => $item)
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6 reservation-card" style="animation-delay: {{ $loop->iteration * 0.1 }}s">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <h2 class="ml-3 text-xl font-semibold text-gray-800">Vol #{{ $flightId }}</h2>
                            </div>
                            <span class="badge badge-primary">{{ $item['quantity'] }} passager(s)</span>
                        </div>
                        
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="detail-label">Départ:</span>
                                        <span class="detail-value ml-1">{{ $item['departure'] }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="detail-label">Arrivée:</span>
                                        <span class="detail-value ml-1">{{ $item['arrival'] }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="detail-label">Date:</span>
                                        <span class="detail-value ml-1">{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="detail-label">Prix par passager:</span>
                                        <span class="detail-value ml-1 text-indigo-600 font-bold">{{ number_format($item['price'], 2) }} €</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex items-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <h3 class="text-lg font-medium text-gray-800">Informations des passagers</h3>
                            </div>
                            
                            <div>
                                <div class="flex items-center my-3">
                                    <input type="checkbox" id="same-as-contact-{{ $flightId }}" class="same-as-contact h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" data-flight="{{ $flightId }}">
                                    <label for="same-as-contact-{{ $flightId }}" class="ml-2 block text-sm text-gray-700">
                                        Le premier passager est la même personne que le contact
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mt-4 space-y-4">
                                @for($i = 0; $i < $item['quantity']; $i++)
                                    <div class="passenger-info border border-gray-100" style="animation-delay: {{ ($loop->iteration * 0.1) + ($i * 0.05) }}s">
                                        <div class="flex justify-between items-center mb-3">
                                            <h4 class="font-medium text-indigo-600">Passager {{ $i + 1 }}</h4>
                                            <span class="badge badge-info">Informations requises</span>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="input-group">
                                                <label class="input-label">Prénom</label>
                                                <input type="text" name="passenger_first_name[{{ $flightId }}][{{ $i }}]" required
                                                       class="input-field">
                                                @error("passenger_first_name.$flightId.$i")
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div class="input-group">
                                                <label class="input-label">Nom</label>
                                                <input type="text" name="passenger_last_name[{{ $flightId }}][{{ $i }}]" required
                                                       class="input-field">
                                                @error("passenger_last_name.$flightId.$i")
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Récapitulatif -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8 reservation-card" style="animation-delay: {{ count($cart) * 0.1 + 0.2 }}s">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full bg-green-100 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold text-gray-800">Récapitulatif de la commande</h2>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                        @php $total = 0; @endphp
                        @foreach($cart as $flightId => $item)
                            @php 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <div class="summary-row">
                                <div>
                                    <span class="font-medium">Vol #{{ $flightId }}</span>
                                    <div class="text-sm text-gray-500">{{ $item['quantity'] }} passager(s) × {{ number_format($item['price'], 2) }} €</div>
                                </div>
                                <span class="font-medium">{{ number_format($subtotal, 2) }} €</span>
                            </div>
                        @endforeach
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span class="summary-total-amount">{{ number_format($total, 2) }} €</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-between items-center">
                    <a href="{{ route('panier.view') }}" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Retour au panier
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <span>Confirmer la réservation</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-8 mb-6 text-center reservation-card">
                    <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Votre panier est vide</h3>
                    <p class="mt-2 text-gray-500">Vous n'avez pas encore ajouté de vols à votre panier.</p>
                    <div class="mt-6">
                        <a href="{{ route('flights.index') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                            </svg>
                            Rechercher des vols
                        </a>
                    </div>
                </div>
            @endif
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Pour chaque case "même que contact"
        document.querySelectorAll('.same-as-contact').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const flightId = this.dataset.flight;
                if (this.checked) {
                    // Remplir le premier passager avec les informations de contact
                    const firstName = document.getElementById('first_name').value;
                    const lastName = document.getElementById('last_name').value;
                    
                    document.querySelector(`input[name="passenger_first_name[${flightId}][0]"]`).value = firstName;
                    document.querySelector(`input[name="passenger_last_name[${flightId}][0]"]`).value = lastName;
                } else {
                    // Vider les champs
                    document.querySelector(`input[name="passenger_first_name[${flightId}][0]"]`).value = '';
                    document.querySelector(`input[name="passenger_last_name[${flightId}][0]"]`).value = '';
                }
            });
        });
        
        // Détecter les changements dans les champs de contact principal
        document.getElementById('first_name').addEventListener('input', updatePassengerFields);
        document.getElementById('last_name').addEventListener('input', updatePassengerFields);
        
        function updatePassengerFields() {
            document.querySelectorAll('.same-as-contact:checked').forEach(function(checkbox) {
                const flightId = checkbox.dataset.flight;
                const firstName = document.getElementById('first_name').value;
                const lastName = document.getElementById('last_name').value;
                
                document.querySelector(`input[name="passenger_first_name[${flightId}][0]"]`).value = firstName;
                document.querySelector(`input[name="passenger_last_name[${flightId}][0]"]`).value = lastName;
            });
        }
    });
</script>
@endsection