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
                                <td>{{ $details['quantity'] }}</td>
                                <td>{{ number_format($flights[$id]->price, 2) }} €</td>
                                <td>{{ number_format($flights[$id]->price * $details['quantity'], 2) }} €</td>
                                <td>
                                    <form action="{{ route('panier.remove') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right"><strong>Total :</strong></td>
                        <td><strong>{{ number_format($totalPrice, 2) }} €</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('flights.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Continuer mes achats
                    </a>
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('reservation.create') }}" class="btn btn-primary">
                        Passer à la réservation <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <p>Votre panier est vide.</p>
            <a href="{{ route('flights.index') }}" class="btn btn-primary mt-2">Découvrir nos vols</a>
        </div>
    @endif
</div>
@endsection