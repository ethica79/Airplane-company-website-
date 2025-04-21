<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-plane-departure mr-2"></i> Gentle Airlines
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMain" 
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item {{ Request::routeIs('home') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item {{ Request::routeIs('flights.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('flights.index') }}">Nos vols</a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <!-- Lien vers le panier -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('panier.view') }}">
                        <i class="fas fa-shopping-cart"></i> Panier
                        @if(session()->has('cart') && count(session()->get('cart')) > 0)
                            <span class="badge badge-pill badge-danger">{{ count(session()->get('cart')) }}</span>
                        @endif
                    </a>
                </li>

                <!-- Liens d'authentification -->
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" 
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->name }} <span class="caret"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <!-- Lien pour le dashboard admin si l'utilisateur est un gestionnaire -->
                            @if(Auth::user()->role === 'gestionnaire')
                                <a class="dropdown-item" href="{{ route('gestion.flights.index') }}">
                                    <i class="fas fa-cogs mr-2"></i> Gestion des vols
                                </a>
                                <a class="dropdown-item" href="{{ route('gestion.reservations.index') }}">
                                    <i class="fas fa-clipboard-list mr-2"></i> Réservations
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif

                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                            </a>
                            
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user mr-2"></i> Mon profil
                            </a>
                            
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- Ajout des icônes FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Affichage des messages flash/d'alerte -->
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
</div>