@extends('layouts.app')

@section('content')
<div class="container py-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Finaliser votre réservation</h1>
        
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif
        
        <form method="POST" action="{{ route('reservation.confirm') }}">
            @csrf
            
            <!-- Informations principales du client -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Informations du contact principal</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('first_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('last_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Liste des vols et passagers -->
            @if(isset($cart) && count($cart) > 0)
                @foreach($cart as $flightId => $item)
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h2 class="text-xl font-semibold mb-4">Vol #{{ $flightId }} - {{ $item['passengers'] }} passager(s)</h2>
                        
                        <div class="mb-4 p-4 bg-gray-50 rounded">
                            <p><strong>De:</strong> {{ $item['departure'] }}</p>
                            <p><strong>À:</strong> {{ $item['arrival'] }}</p>
                            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y H:i') }}</p>
                            <p><strong>Prix par passager:</strong> {{ number_format($item['price'], 2) }} €</p>
                        </div>
                        
                        <div class="passengers-container" id="passengers-{{ $flightId }}">
                            <h3 class="text-lg font-medium mb-3">Informations des passagers</h3>
                            
                            @for($i = 0; $i < $item['passengers']; $i++)
                                <div class="passenger-info border-t border-gray-200 pt-4 mt-4 first:border-0 first:pt-0 first:mt-0">
                                    <h4 class="text-md font-medium mb-2">Passager {{ $i + 1 }}</h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Prénom</label>
                                            <input type="text" name="passenger_first_name[{{ $flightId }}][{{ $i }}]" required
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            @error("passenger_first_name.$flightId.$i")
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                                            <input type="text" name="passenger_last_name[{{ $flightId }}][{{ $i }}]" required
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            @error("passenger_last_name.$flightId.$i")
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        
                        <div class="mt-4">
                            <div class="flex items-center">
                                <input type="checkbox" id="same-as-contact-{{ $flightId }}" class="same-as-contact" data-flight="{{ $flightId }}" 
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="same-as-contact-{{ $flightId }}" class="ml-2 block text-sm text-gray-900">
                                    Le premier passager est la même personne que le contact
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Récapitulatif -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Récapitulatif</h2>
                    
                    <div class="space-y-2">
                        @php $total = 0; @endphp
                        @foreach($cart as $flightId => $item)
                            @php 
                                $subtotal = $item['price'] * $item['passengers'];
                                $total += $subtotal;
                            @endphp
                            <div class="flex justify-between items-center">
                                <span>Vol #{{ $flightId }} ({{ $item['passengers'] }} passager(s))</span>
                                <span>{{ number_format($subtotal, 2) }} €</span>
                            </div>
                        @endforeach
                        
                        <div class="border-t border-gray-200 pt-2 mt-2 flex justify-between items-center font-bold">
                            <span>Total</span>
                            <span>{{ number_format($total, 2) }} €</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('cart.view') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Retour au panier
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        Confirmer la réservation
                    </button>
                </div>
            @else
                <div class="text-center">
                    <p class="mt-2">Votre panier est vide.</p>
                    <a href="{{ route('flights.index') }}" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        Rechercher des vols
                    </a>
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