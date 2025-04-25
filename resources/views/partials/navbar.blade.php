
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    
    .airline-navbar {
        background-color: #0f172a; 
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
        position: sticky;
        top: 0;
        width: 100%;
        z-index: 1000; 
        transition: all 0.3s ease; 
    }
    
    
    .navbar-scrolled {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    
    .navbar-brand {
        font-weight: 700;
        font-size: 1.4rem;
        color: white !important;
        display: flex;
        align-items: center;
    }
    
    .logo-icon {
        color: #ffab2e;
        margin-right: 8px;
        font-size: 1.6rem;
    }
    
    
    .navbar-main .nav-link {
        color: white !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
        margin: 0 5px;
    }
    
    .navbar-main .nav-link:hover,
    .navbar-main .nav-link.active {
        color: white !important;
        border-bottom-color: #ffab2e;
    }
    
    
    .btn-airline {
        background-color: #ffab2e;
        color: #0f172a !important;
        font-weight: 600;
        border: none;
        border-radius: 4px;
        padding: 0.5rem 1rem;
        transition: all 0.3s;
    }
    
    .btn-airline:hover {
        background-color: #ffc05c;
        transform: translateY(-2px);
    }
    
    
    .cart-link {
        position: relative;
    }
    
    .cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #ff4757;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    
    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #ffab2e;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 8px;
    }
    
    
    .navbar .dropdown-menu {
        border: none;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 0.5rem;
    }
    
    .navbar .dropdown-item {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        transition: all 0.2s;
    }
    
    .navbar .dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .navbar .dropdown-divider {
        margin: 0.5rem 0;
    }
</style>

<header class="sticky-top">
    
    <nav class="navbar navbar-expand-lg airline-navbar navbar-main" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-plane-departure logo-icon"></i>
                <span>Gentle Airlines</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMain" 
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('flights.index') ? 'active' : '' }}" href="{{ route('flights.index') }}">
                            Nos vols
                        </a>
                    </li>
                    
                    
                    <li class="nav-item ml-2">
                        <a class="nav-link cart-link" href="{{ route('panier.view') }}">
                            <i class="fas fa-shopping-cart"></i>
                            @if(session()->has('cart') && count(session()->get('cart')) > 0)
                                <span class="cart-badge">{{ count(session()->get('cart')) }}</span>
                            @endif
                        </a>
                    </li>

                    @guest
                        <li class="nav-item ml-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                                Connexion
                            </a>
                        </li>
                        <li class="nav-item ml-2">
                            <a href="{{ route('register') }}" class="btn btn-airline btn-sm">
                                Inscription
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown ml-2">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" 
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <div class="user-avatar">
                                   {{ substr(Auth::user()->name, 0, 1) }}
                               </div>
                               <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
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
                                
                                <div class="dropdown-divider"></div>
                                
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
</header>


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

<script>
    
    document.addEventListener('DOMContentLoaded', function() {
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    });
</script>