@extends('layouts.app')

@section('title', 'Liste des vols')

@section('content')
    <div class="container py-4">
        <h1 class="h3 mb-4">Vols disponibles</h1>
        <form method="GET" action="{{ route('flights.index') }}" class="mb-4">
            
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="departure_date">Date de départ</label>
                    <input type="date" name="departure_date" id="departure_date" class="form-control" value="{{ request('departure_date') }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="departure_airport">Aéroport de départ</label>
                    <select name="departure_airport" id="departure_airport" class="form-control">
                        <option value="">Tous les aéroports</option>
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
                        <option value="">Tous les aéroports</option>
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ request('arrival_airport') == $airport->id ? 'selected' : '' }}>
                                {{ $airport->name }} ({{ $airport->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3 align-self-end">
                    <button type="submit" class="btn " style="background-color: #0f172a; color:white">
                        <i class="fas fa-search mr-1"></i> Filtrer
                    </button>
                </div>
            </div>
        </form>

        @if($flights->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i> Aucun vol ne correspond à vos critères de recherche.
            </div>
        @else
            <div class="row">
                @foreach($flights as $flight)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Vol #{{ $flight->id }}</h5>
                                <p class="card-text">
                                    <strong>Départ :</strong> {{ $flight->departAirport ? $flight->departAirport->name : 'N/A' }} 
                                    <br>
                                    <strong>Date :</strong> {{ \Carbon\Carbon::parse($flight->departure_time)->format('d/m/Y H:i') }}
                                    <br>
                                    <strong>Arrivée :</strong> {{ $flight->arrivalAirport ? $flight->arrivalAirport->name : 'N/A' }} 
                                    <br>
                                    <strong>Date :</strong> {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d/m/Y H:i') }}
                                    <br>
                                    <strong>Prix :</strong> <span class="text-primary font-weight-bold">{{ number_format($flight->price, 2, ',', ' ') }} €</span>
                                </p>
                            </div>
                            <div class="card-footer bg-white">
                                <form action="{{ route('panier.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                                    <div class="form-group mb-2">
                                        <label for="quantity">Passagers:</label>
                                        <input type="number" name="quantity" id="quantity" class="form-control form-control-sm" value="1" min="1" max="{{ $flight->available_seats }}">
                                    </div>
                                    <button type="submit" class="btn btn-success btn-block">
                                        <i class="fas fa-cart-plus mr-1"></i> Ajouter au panier
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
