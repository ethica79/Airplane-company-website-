@extends('layouts.app')

@section('title', 'Panier')

@section('content')
    <div class="container">
        <h1>Votre panier</h1>
        
        @if(isset($cartItems) && count($cartItems) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Vol #</th>
                        <th>Départ</th>
                        <th>Arrivée</th>
                        <th>Date et heure</th>
                        <th>Prix</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>{{ $item['flight']->id }}</td>
                            <td>{{ $item['flight']->departureAirport->name }} ({{ $item['flight']->departureAirport->code }})</td>
                            <td>{{ $item['flight']->arrivalAirport->name }} ({{ $item['flight']->arrivalAirport->code }})</td>
                            <td>{{ $item['flight']->departure_time }}</td>
                            <td>{{ $item['flight']->price }} €</td>
                            <td>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="flight_id" value="{{ $item['flight']->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right"><strong>Total</strong></td>
                        <td><strong>{{ $total }} €</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="text-center">
                <a href="{{ route('flights.index') }}" class="btn btn-secondary">Continuer mes achats</a>
                <a href="{{ route('reservation.form') }}" class="btn btn-primary">Procéder à la réservation</a>
            </div>
        @else
            <div class="alert alert-info">
                <p>Votre panier est vide.</p>
                <a href="{{ route('flights.index') }}" class="btn btn-primary">Découvrir nos vols</a>
            </div>
        @endif
    </div>
@endsection
