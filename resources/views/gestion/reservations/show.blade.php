@extends('gestion.layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Détails de la réservation #{{ $reservation->id }}</h1>
        <a href="{{ route('gestion.reservations.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Retour à la liste
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-4 py-5 sm:px-6 bg-gray-50">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
                Informations client
            </h3>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">
                        Nom complet
                    </dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $reservation->first_name }} {{ $reservation->last_name }}
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">
                        Email
                    </dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $reservation->email }}
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">
                        Utilisateur lié
                    </dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        @if($reservation->user)
                            {{ $reservation->user->name }} ({{ $reservation->user->email }})
                        @else
                            <span class="text-gray-500 italic">Aucun compte utilisateur lié</span>
                        @endif
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">
                        Date de réservation
                    </dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ \Carbon\Carbon::parse($reservation->reserved_at)->format('d/m/Y H:i') }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
                Billets ({{ $reservation->tickets->count() }})
            </h3>
        </div>
        <div class="border-t border-gray-200">
            @foreach($reservation->tickets as $ticket)
                <div class="bg-white px-4 py-5 border-b border-gray-200">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                        <div class="mb-4 md:mb-0">
                            <h4 class="text-lg font-medium text-indigo-600">
                                Vol {{ $ticket->flight->flight_number }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-600">
                                <span class="font-semibold">{{ $ticket->flight->departAirport->code }}</span>
                                ({{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d/m/Y H:i') }})
                                →
                                <span class="font-semibold">{{ $ticket->flight->arrivalAirport->code }}</span>
                                ({{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('d/m/Y H:i') }})
                            </p>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">Passager:</span>
                                {{ $ticket->passager_first_name }} {{ $ticket->passager_last_name }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">Email:</span>
                                {{ $ticket->passager_email }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-6 flex justify-between">
        <form action="{{ route('gestion.reservations.destroy', $reservation->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                Annuler la réservation
            </button>
        </form>
    </div>
@endsection