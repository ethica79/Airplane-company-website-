@extends('layouts.app')

@section('title', 'Bienvenue chez Gentle Airlines')

@section('styles')
    <style>
        /* Styles pour le header avec image de fond */
        .hero-section {
            background-image: url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-top: -1.5rem;
            position: relative;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        /* Animation pour le titre */
        .animated-title {
            animation: fadeInUp 1s;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
    </style>
@endsection

@section('content')
    <!-- Hero Section avec slogan -->
    <div class="hero-section">
        <div class="container">
            <div class="row hero-content">
                <div class="col-md-8">
                    <h1 class="display-4 animated-title">Découvrez le monde avec Gentle Airlines</h1>
                    <p class="lead">Voyager n'a jamais été aussi simple et confortable.</p>
                    <a href="{{ route('flights.index') }}" class="btn btn-primary btn-lg mt-3">
                        <i class="fas fa-search mr-2"></i> Rechercher un vol
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <!-- Barre de recherche rapide -->
        <div class="search-flights">
            <h2 class="text-center mb-4">Trouvez votre vol idéal</h2>
            <form action="{{ route('flights.index') }}" method="GET" class="row">
                <div class="form-group col-md-4">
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
                <div class="form-group col-md-4">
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
                <div class="form-group col-md-4">
                    <label for="departure_date"><i class="fas fa-calendar-alt mr-2"></i>Date de départ</label>
                    <input type="date" id="departure_date" name="departure_date" class="form-control" min="{{ date('Y-m-d') }}">
                </div>
                <div class="col-12 text-center mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search mr-2"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>

        <!-- Animation Three.js -->
        <div id="threeContainer" class="shadow"></div>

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
                        <img src="https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="New York">
                        <div class="destination-overlay">
                            <h4>New York</h4>
                            <p>À partir de 399€</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Tokyo">
                        <div class="destination-overlay">
                            <h4>Tokyo</h4>
                            <p>À partir de 599€</p>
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

@section('scripts')
    <!-- Importez Three.js via CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        // Animation Three.js avec un avion au lieu d'un cube
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('threeContainer');
            const scene = new THREE.Scene();
            scene.background = new THREE.Color(0x87CEEB); // Couleur de ciel
            
            const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
            const renderer = new THREE.WebGLRenderer({ antialias: true });
            renderer.setSize(container.clientWidth, container.clientHeight);
            container.appendChild(renderer.domElement);

            // Fonction pour créer un avion simplifié
            function createPlane() {
                const planeGroup = new THREE.Group();
                
                // Corps de l'avion
                const bodyGeometry = new THREE.CylinderGeometry(0.2, 0.2, 2, 8);
                const bodyMaterial = new THREE.MeshBasicMaterial({ color: 0x0066cc });
                const body = new THREE.Mesh(bodyGeometry, bodyMaterial);
                body.rotation.z = Math.PI / 2;
                planeGroup.add(body);
                
                // Ailes
                const wingGeometry = new THREE.BoxGeometry(1.5, 0.05, 0.5);
                const wingMaterial = new THREE.MeshBasicMaterial({ color: 0x0066cc });
                const wing = new THREE.Mesh(wingGeometry, wingMaterial);
                planeGroup.add(wing);
                
                // Queue verticale
                const tailGeometry = new THREE.BoxGeometry(0.05, 0.4, 0.2);
                const tailMaterial = new THREE.MeshBasicMaterial({ color: 0x0066cc });
                const tail = new THREE.Mesh(tailGeometry, tailMaterial);
                tail.position.set(-0.8, 0.2, 0);
                planeGroup.add(tail);
                
                // Queue horizontale
                const hTailGeometry = new THREE.BoxGeometry(0.3, 0.05, 0.8);
                const hTail = new THREE.Mesh(hTailGeometry, tailMaterial);
                hTail.position.set(-0.8, 0, 0);
                planeGroup.add(hTail);
                
                return planeGroup;
            }
            
            // Créer des nuages
            function createCloud() {
                const cloudGroup = new THREE.Group();
                const geometries = [
                    new THREE.SphereGeometry(0.3, 7, 7),
                    new THREE.SphereGeometry(0.25, 7, 7),
                    new THREE.SphereGeometry(0.2, 7, 7)
                ];
                const material = new THREE.MeshBasicMaterial({ color: 0xFFFFFF });
                
                const positions = [
                    [0, 0, 0],
                    [0.3, 0, 0],
                    [-0.3, 0, 0],
                    [0, 0.2, 0],
                    [0, -0.2, 0]
                ];
                
                positions.forEach((pos, i) => {
                    const geomIndex = Math.min(i, geometries.length - 1);
                    const cloudPiece = new THREE.Mesh(geometries[geomIndex], material);
                    cloudPiece.position.set(pos[0], pos[1], pos[2]);
                    cloudGroup.add(cloudPiece);
                });
                
                return cloudGroup;
            }
            
            // Créer l'avion et les nuages
            const plane = createPlane();
            scene.add(plane);
            
            // Ajouter des nuages aléatoires
            const clouds = [];
            for (let i = 0; i < 5; i++) {
                const cloud = createCloud();
                cloud.position.set(
                    Math.random() * 10 - 5,  // X entre -5 et 5
                    Math.random() * 3 - 1.5,  // Y entre -1.5 et 1.5
                    Math.random() * 5 - 10   // Z entre -10 et -5 (derrière pour apparaître)
                );
                scene.add(cloud);
                clouds.push({
                    mesh: cloud,
                    speed: 0.02 + Math.random() * 0.01
                });
            }
            
            camera.position.z = 5;
            
            // Animation
            function animate() {
                requestAnimationFrame(animate);
                
                // Animer l'avion
                plane.rotation.z += 0.005;
                plane.position.x = Math.sin(Date.now() * 0.001) * 2;
                plane.position.y = Math.sin(Date.now() * 0.0015) * 0.5;
                
                // Animer les nuages
                clouds.forEach(cloud => {
                    cloud.mesh.position.z += cloud.speed;
                    
                    // Si le nuage sort de la vue, le repositionner
                    if (cloud.mesh.position.z > 10) {
                        cloud.mesh.position.z = -10;
                        cloud.mesh.position.x = Math.random() * 10 - 5;
                        cloud.mesh.position.y = Math.random() * 3 - 1.5;
                    }
                });
                
                renderer.render(scene, camera);
            }
            
            animate();
            
            // Gestion du redimensionnement
            window.addEventListener('resize', function() {
                camera.aspect = container.clientWidth / container.clientHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(container.clientWidth, container.clientHeight);
            });
        });
    </script>
@endsection
