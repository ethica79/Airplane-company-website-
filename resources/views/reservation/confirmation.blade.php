@extends('layouts.app')

@section('title', 'Confirmation de réservation')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-check-circle mr-2"></i> Réservation confirmée</h4>
                    </div>
                    <div class="card-body">
                        @if(session('reservation'))
                            <div class="alert alert-success">
                                <p><strong>Merci pour votre réservation!</strong></p>
                                <p>Votre numéro de réservation est: <strong>{{ session('reservation')->id }}</strong></p>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <h5>Détails du voyageur</h5>
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Nom:</th>
                                            <td>{{ session('reservation')->first_name }} {{ session('reservation')->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ session('reservation')->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Téléphone:</th>
                                            <td>{{ session('reservation')->phone }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Détails de la réservation</h5>
                                    <p><strong>Date de réservation:</strong> {{ \Carbon\Carbon::parse(session('reservation')->reserved_at)->format('d/m/Y H:i') }}</p>
                                    <p><strong>Nombre de billets:</strong> {{ count(session('tickets', [])) }}</p>
                                    <p><strong>Total payé:</strong> {{ number_format(session('total', 0), 2, ',', ' ') }} €</p>
                                </div>
                            </div>

                            <h5 class="mt-4">Vos billets</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>N° de vol</th>
                                            <th>De</th>
                                            <th>À</th>
                                            <th>Départ</th>
                                            <th>Arrivée</th>
                                            <th>Siège</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(session('tickets', []) as $ticket)
                                            <tr>
                                                <td>{{ $ticket->flight->flight_number }}</td>
                                                <td>{{ $ticket->flight->departureAirport->name }} ({{ $ticket->flight->departureAirport->code }})</td>
                                                <td>{{ $ticket->flight->arrivalAirport->name }} ({{ $ticket->flight->arrivalAirport->code }})</td>
                                                <td>{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d/m/Y H:i') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('d/m/Y H:i') }}</td>
                                                <td>{{ $ticket->seat_number ?? 'Non assigné' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <p>Aucune information de réservation disponible. Veuillez retourner à la page d'accueil.</p>
                            </div>
                        @endif
                            
                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="btn btn-primary">Retour à l'accueil</a>
                            @if(session('reservation'))
                                <a href="#" onclick="window.print();" class="btn btn-secondary ml-2">Imprimer la confirmation</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Ajout d'un petit effet d'animation pour la confirmation
    $(document).ready(function() {
        $('.card').hide().fadeIn(1000);
    });
</script>
@endsection
