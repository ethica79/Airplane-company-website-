@extends('layouts.app')

@section('title', 'Confirmation de réservation')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Réservation confirmée</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="fa fa-check-circle text-success" style="font-size: 64px;"></i>
                        </div>
                        
                        <h5>Merci pour votre réservation !</h5>
                        <p>Votre numéro de réservation est : <strong>{{ $reservation->reference_number }}</strong></p>
                        <p>Une confirmation a été envoyée à l'adresse : <strong>{{ $reservation->email }}</strong></p>
                        
                        <hr>
                        
                        <h6>Détails de la réservation</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Vol</th>
                                    <th>Trajet</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservation->tickets as $ticket)
                                    <tr>
                                        <td>Vol #{{ $ticket->flight->id }}</td>
                                        <td>{{ $ticket->flight->departureAirport->code }} → {{ $ticket->flight->arrivalAirport->code }}</td>
                                        <td>{{ $ticket->flight->departure_time }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <div class="alert alert-info mt-4">
                            <p class="mb-0">Veuillez vous présenter à l'aéroport au moins 2 heures avant le départ de votre vol.</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="text-center">
                            <a href="{{ route('home') }}" class="btn btn-primary">Retour à l'accueil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
