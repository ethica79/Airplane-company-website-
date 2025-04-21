@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Votre Panier</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    @if(count($cart) > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Vol</th>
                        <th>Date de départ</th>
                        <th>De</th>
                        <th>À</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $details)
                        @if(isset($flights[$id]))
                            <tr>
                                <td>{{ $flights[$id]->flight_number }}</td>
                                <td>{{ $flights[$id]->departure_time }}</td>
                                <td>{{ $flights[$id]->departureAirport->name ?? 'N/A' }}</td>
                                <td>{{ $flights[$id]->arrivalAirport->name ?? 'N/A' }}</td>
                                <td>
                                    <form action="{{ route('panier.update', $id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" max="{{ $flights[$id]->available_seats }}" class="form-control quantity">
                                        <button type="submit" class="btn btn-sm btn-info mt-2">Mettre à jour</button>
                                    </form>
                                </td>
                                <td>{{ number_format($flights[$id]->price, 2) }} €</td>
                                <td>{{ number_format($flights[$id]->price * $details['quantity'], 2) }} €</td>
                                <td>
                                    <form action="{{ route('panier.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($total, 2) }} €</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('flights.index') }}" class="btn btn-primary">Continuer mes achats</a>
            <a href="{{ route('reservation.index') }}" class="btn btn-success">Procéder au paiement</a>
        </div>
    @else
        <div class="alert alert-info">
            Votre panier est vide. <a href="{{ route('flights.index') }}">Parcourir les vols disponibles</a>
        </div>
    @endif
</div>
@endsection