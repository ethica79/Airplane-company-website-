@extends('layouts.app')

@section('title', 'Réservation de vol - Gentle Airlines')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h2 class="mb-4">Formulaire de réservation</h2>
                
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                
                <div class="card">
                    <div class="card-header">
                        <h4>Détails de votre réservation</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('reservation.confirm') }}" method="POST">
                            @csrf
                            
                            <h5 class="mb-3">Informations personnelles</h5>
                            <div class="row mb-4">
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
                            
                            <h5 class="mb-3">Récapitulatif du panier</h5>
                            <div class="table-responsive mb-4">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Vol</th>
                                            <th>Départ</th>
                                            <th>Arrivée</th>
                                            <th>Date</th>
                                            <th>Prix</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $flight)
                                        <tr>
                                            <td>{{ $flight->flight_number }}</td>
                                            <td>{{ $flight->departureAirport->code }} - {{ $flight->departureAirport->name }}</td>
                                            <td>{{ $flight->arrivalAirport->code }} - {{ $flight->arrivalAirport->name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($flight->departure_time)->format('d/m/Y H:i') }}</td>
                                            <td>{{ number_format($flight->price, 2) }} €</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-right"><strong>Total</strong></td>
                                            <td><strong>{{ number_format($total, 2) }} €</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <h5 class="mb-3">Paiement</h5>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="card_number" class="form-label">Numéro de carte</label>
                                    <input type="text" class="form-control @error('card_number') is-invalid @enderror" id="card_number" name="card_number" value="{{ old('card_number') }}" required>
                                    @error('card_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="expiry_date" class="form-label">Date d'expiration</label>
                                    <input type="text" class="form-control @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" placeholder="MM/AA" value="{{ old('expiry_date') }}" required>
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control @error('cvv') is-invalid @enderror" id="cvv" name="cvv" value="{{ old('cvv') }}" required>
                                    @error('cvv')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('cart.view') }}" class="btn btn-secondary">Retour au panier</a>
                                <button type="submit" class="btn btn-primary">Confirmer la réservation</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
