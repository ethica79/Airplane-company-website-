@extends('layouts.app')

@section('title', 'Bienvenue chez Gentle Airlines')

@section('styles')
    <style>
        /* Styles pour le header avec image de fond */
        .hero-section {
            background-image: url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center 35%;
            background-attachment: fixed;
            color: white;
            padding: 180px 0 120px;
            margin-top: -1.5rem;
            position: relative;
            height: 80vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.7) 30%, rgba(0, 0, 0, 0.4));
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            max-width: 700px;
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 2rem;
            max-width: 600px;
        }
        
        .hero-btn {
            font-size: 1.1rem;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            background-color: #ffab2e;
            border-color: #ffab2e;
            color: #0f172a;
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            background-color: #ffc05c;
            border-color: #ffc05c;
            color: #0f172a;
        }
        
        /* Animation pour le titre */
        .animated-title {
            animation: fadeInUp 1s;
        }
        
        .animated-subtitle {
            animation: fadeInUp 1s 0.2s forwards;
            opacity: 0;
        }
        
        .animated-btn {
            animation: fadeInUp 1s 0.4s forwards;
            opacity: 0;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Section hero pleine largeur */
        .full-width-section {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
        }
        
        /* Styles pour les cartes des services */
        .service-card {
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #007bff;
        }
        
        /* Style pour le conteneur Three.js */
        #threeContainer {
            width: 100%;
            height: 300px;
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            margin: 30px 0;
        }
        
        /* Styles pour la section de recherche de vols */
        .search-flights {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
            margin: 30px 0;
        }
        
        /* Style pour la section des destinations populaires */
        .destination-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 20px;
            height: 200px;
        }
        
        .destination-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .destination-card:hover img {
            transform: scale(1.1);
        }
        
        .destination-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
        }
        
        /* Style du formulaire de recherche quick */
        .search-quick {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }
        
        .search-quick .form-control {
            height: 50px;
            border-radius: 8px;
        }
        
        .search-quick .btn-search {
            height: 50px;
            border-radius: 8px;
            background-color: #ffab2e;
            border-color: #ffab2e;
            color: #0f172a;
            font-weight: 600;
        }
        
        .search-quick .btn-search:hover {
            background-color: #ffc05c;
            border-color: #ffc05c;
        }
    </style>
@endsection

@section('content')
    <!-- Hero Section avec slogan - version pleine largeur -->
    <div class="hero-section full-width-section">
        <div class="container">
            <div class="row hero-content">
                <div class="col-lg-8 col-md-10">
                    <h1 class="hero-title animated-title">Découvrez le monde avec Gentle Airlines</h1>
                    <p class="hero-subtitle animated-subtitle">Voyager n'a jamais été aussi simple et confortable. Profitez d'une expérience exceptionnelle à bord de nos avions modernes.</p>
                    <a href="{{ route('flights.index') }}" class="btn hero-btn animated-btn">
                        <i class="fas fa-search mr-2"></i> Rechercher un vol
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de recherche rapide superposé -->
    <div class="container">
        <div class="search-quick">
            <h2 class="h4 mb-4 text-center">Trouvez votre vol idéal</h2>
            <form action="{{ route('flights.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="form-group mb-0">
                            <label for="departure_airport"><i class="fas fa-plane-departure mr-2"></i>Départ</label>
                            <select name="departure_airport" id="departure_airport" class="form-control">
                                <option value="">Sélectionnez un aéroport</option>
                                @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ request('departure_airport') == $airport->id ? 'selected' : '' }}>
                                    {{ $airport->name }} ({{ $airport->code }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group mb-0">
                            <label for="arrival_airport"><i class="fas fa-plane-arrival mr-2"></i>Arrivée</label>
                            <select name="arrival_airport" id="arrival_airport" class="form-control">
                                <option value="">Sélectionnez un aéroport</option>
                                @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ request('departure_airport') == $airport->id ? 'selected' : '' }}>
                                    {{ $airport->name }} ({{ $airport->code }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group mb-0">
                            <label for="departure_date"><i class="fas fa-calendar-alt mr-2"></i>Date de départ</label>
                            <div class="d-flex">
                                <input type="date" id="departure_date" name="departure_date" class="form-control" min="{{ date('Y-m-d') }}">
                                <button type="submit" class="btn btn-search ml-2 px-4">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container mt-5">

        <!-- Nos services -->
        <section class="mt-5">
            <h2 class="text-center mb-4">Pourquoi choisir Gentle Airlines ?</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card service-card">
                        <div class="card-body text-center">
                            <div class="service-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="card-title">Sécurité</h3>
                            <p class="card-text">Votre sécurité est notre priorité. Nos avions sont régulièrement entretenus et notre équipage est hautement qualifié.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card">
                        <div class="card-body text-center">
                            <div class="service-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h3 class="card-title">Confort</h3>
                            <p class="card-text">Profitez de sièges confortables et d'un service de restauration de qualité pour rendre votre voyage agréable.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card">
                        <div class="card-body text-center">
                            <div class="service-icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <h3 class="card-title">Prix avantageux</h3>
                            <p class="card-text">Des tarifs compétitifs et des offres spéciales tout au long de l'année pour vous faire économiser sur vos voyages.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Destinations populaires -->
        <section class="mt-5">
            <h2 class="text-center mb-4">Destinations populaires</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Paris">
                        <div class="destination-overlay">
                            <h4>Paris</h4>
                            <p>À partir de 99€</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1483729558449-99ef09a8c325?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="São Paulo">
                        <div class="destination-overlay">
                            <h4>São Paulo</h4>
                            <p>À partir de 499€</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1444723121867-7a241cacace9?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Los Angeles">
                        <div class="destination-overlay">
                            <h4>Los Angeles</h4>
                            <p>À partir de 549€</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Témoignages -->
        <section class="mt-5 mb-5">
            <h2 class="text-center mb-4">Ce que disent nos voyageurs</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text">"Un service exceptionnel. L'équipage était attentionné et le vol confortable. Je reviendrai !"</p>
                            <footer class="blockquote-footer">Marie D.</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star-half text-warning"></i>
                            </div>
                            <p class="card-text">"Le rapport qualité-prix est imbattable. J'ai pu voyager confortablement sans me ruiner."</p>
                            <footer class="blockquote-footer">Thomas M.</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text">"Le processus de réservation était simple et la politique de bagages très généreuse. Je recommande."</p>
                            <footer class="blockquote-footer">Sophie L.</footer>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

