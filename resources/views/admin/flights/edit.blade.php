<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier un vol') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('admin.flights.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Retour à la liste des vols
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.flights.update', $flight->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Numéro de vol -->
                            <div>
                                <x-input-label for="flight_number" :value="__('Numéro de vol')" />
                                <x-text-input id="flight_number" class="block mt-1 w-full" type="text" name="flight_number" :value="old('flight_number', $flight->flight_number)" required autofocus />
                                <x-input-error :messages="$errors->get('flight_number')" class="mt-2" />
                            </div>

                            <!-- Aéroport de départ -->
                            <div>
                                <x-input-label for="departure_airport_id" :value="__('Aéroport de départ')" />
                                <select id="departure_airport_id" name="departure_airport_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Sélectionnez un aéroport</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}" {{ (old('departure_airport_id', $flight->departure_airport_id) == $airport->id) ? 'selected' : '' }}>
                                            {{ $airport->name }} ({{ $airport->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('departure_airport_id')" class="mt-2" />
                            </div>

                            <!-- Aéroport d'arrivée -->
                            <div>
                                <x-input-label for="arrival_airport_id" :value="__('Aéroport d\'arrivée')" />
                                <select id="arrival_airport_id" name="arrival_airport_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Sélectionnez un aéroport</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}" {{ (old('arrival_airport_id', $flight->arrival_airport_id) == $airport->id) ? 'selected' : '' }}>
                                            {{ $airport->name }} ({{ $airport->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('arrival_airport_id')" class="mt-2" />
                            </div>

                            <!-- Heure de départ -->
                            <div>
                                <x-input-label for="departure_time" :value="__('Heure de départ')" />
                                <x-text-input id="departure_time" class="block mt-1 w-full" type="datetime-local" name="departure_time" :value="old('departure_time', date('Y-m-d\TH:i', strtotime($flight->departure_time)))" required />
                                <x-input-error :messages="$errors->get('departure_time')" class="mt-2" />
                            </div>

                            <!-- Heure d'arrivée -->
                            <div>
                                <x-input-label for="arrival_time" :value="__('Heure d\'arrivée')" />
                                <x-text-input id="arrival_time" class="block mt-1 w-full" type="datetime-local" name="arrival_time" :value="old('arrival_time', date('Y-m-d\TH:i', strtotime($flight->arrival_time)))" required />
                                <x-input-error :messages="$errors->get('arrival_time')" class="mt-2" />
                            </div>

                            <!-- Prix -->
                            <div>
                                <x-input-label for="price" :value="__('Prix (€)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price', $flight->price)" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Places disponibles -->
                            <div>
                                <x-input-label for="available_seats" :value="__('Places disponibles')" />
                                <x-text-input id="available_seats" class="block mt-1 w-full" type="number" min="1" name="available_seats" :value="old('available_seats', $flight->available_seats)" required />
                                <x-input-error :messages="$errors->get('available_seats')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Mettre à jour le vol') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>