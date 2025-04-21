@extends('layouts.app')

@section('title', 'Liste des vols')

@section('content')
    <h1>Vols disponibles</h1>
    <form method="GET" action="{{ route('flights.index') }}" class="mb-4">
        <!-- Champs de filtre -->
        <div class="form-row">
            <div class="form-group col-md-3">
                <label for="departure_date">Date de départ</label>
                <input type="date" name="departure_date" id="departure_date" class="form-control" value="{{ request('departure_date') }}">
            </div>
            <div class="form-group col-md-3">
                <label for="departure_airport">Aéroport de départ</label>
                <select name="departure_airport" id="departure_airport" class="form-control">
                    <!-- Parcourez les aéroports depuis le contrôleur -->
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}" {{ request('departure_airport') == $airport->id ? 'selected' : '' }}>
                            {{ $airport->name }} ({{ $airport->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="arrival_airport">Aéroport d'arrivée</label>
                <select name="arrival_airport" id="arrival_airport" class="form-control">
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}" {{ request('arrival_airport') == $airport->id ? 'selected' : '' }}>
                            {{ $airport->name }} ({{ $airport->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </div>
    </form>

    <div class="row">
        @foreach($flights as $flight)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Vol #{{ $flight->id }}</h5>
                        <p class="card-text">
                            Départ : {{ $flight->departureAirport->name }} à {{ $flight->departure_time }}<br>
                            Arrivée : {{ $flight->arrivalAirport->name }} à {{ $flight->arrival_time }}<br>
                            Prix : {{ $flight->price }} €
                        </p>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                            <button type="submit" class="btn btn-success">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
