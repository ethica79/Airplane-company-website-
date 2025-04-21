@extends('layouts.app')

@section('title', 'Formulaire de réservation')

@section('content')
    <div class="container">
        <h1>Formulaire de réservation</h1>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Récapitulatif de votre panier</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Vol</th>
                            <th>Trajet</th>
                            <th>Date</th>
                            <th>Prix</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>Vol #{{ $item['flight']->id }}</td>
                                <td>{{ $item['flight']->departureAirport->code }} → {{ $item['flight']->arrivalAirport->code }}</td>
                                <td>{{ $item['flight']->departure_time }}</td>
                                <td>{{ $item['flight']->price }} €</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total</strong></td>
                            <td><strong>{{ $total }} €</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <form action="{{ route('reservation.confirm') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5>Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="first_name">Prénom</label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', auth()->check() ? auth()->user()->name : '') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Nom</label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Paiement</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="card_number">Numéro de carte</label>
                        <input type="text" class="form-control @error('card_number') is-invalid @enderror" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                        @error('card_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="expiration">Date d'expiration</label>
                            <input type="text" class="form-control @error('expiration') is-invalid @enderror" id="expiration" name="expiration" placeholder="MM/AA" required>
                            @error('expiration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="cvv">CVV</label>
                            <input type="text" class="form-control @error('cvv') is-invalid @enderror" id="cvv" name="cvv" placeholder="123" required>
                            @error('cvv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('cart.view') }}" class="btn btn-secondary">Retour au panier</a>
                <button type="submit" class="btn btn-success">Confirmer la réservation</button>
            </div>
        </form>
    </div>
@endsection
