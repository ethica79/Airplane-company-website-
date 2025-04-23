<footer class="bg-airline-dark-900 text-white mt-5 pt-5">
    <div class="container">
        <div class="row">
            <!-- Logo et slogan -->
            <div class="col-lg-4 mb-4">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <i class="fas fa-plane-departure fa-2x text-airline-accent-500"></i>
                    <span class="h3 ml-2 font-weight-bold">Gentle Airlines</span>
                </a>
                <p class="text-airline-light-100">Votre voyage commence avec nous. Découvrez le monde avec confort et sécurité.</p>
                <div class="mt-3">
                    <a href="#" class="text-white mr-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white mr-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white mr-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Liens destinations populaires -->
            <div class="col-lg-2 col-md-4 mb-4">
                <h5 class="text-airline-accent-400 mb-3">Destinations</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white">Paris</a></li>
                    <li class="mb-2"><a href="#" class="text-white">New York</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Tokyo</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Sydney</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Dubai</a></li>
                </ul>
            </div>

            <!-- Liens services -->
            <div class="col-lg-2 col-md-4 mb-4">
                <h5 class="text-airline-accent-400 mb-3">Services</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white">Réservation</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Enregistrement</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Bagages</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Assistance spéciale</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Repas à bord</a></li>
                </ul>
            </div>

            <!-- Liens entreprise -->
            <div class="col-lg-2 col-md-4 mb-4">
                <h5 class="text-airline-accent-400 mb-3">À propos</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white">Notre compagnie</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Notre flotte</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Nos partenaires</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Recrutement</a></li>
                    <li class="mb-2"><a href="#" class="text-white">Presse</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-2 col-md-4 mb-4">
                <h5 class="text-airline-accent-400 mb-3">Contact</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-envelope mr-2"></i> <a href="mailto:contact@gentleairlines.com" class="text-white">contact@gentleairlines.com</a></li>
                    <li class="mb-2"><i class="fas fa-phone mr-2"></i> <a href="tel:+33123456789" class="text-white">+33 1 23 45 67 89</a></li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i> <span class="text-white">Paris, France</span></li>
                </ul>
            </div>
        </div>

        

        <!-- Copyright + Liens légaux -->
        <div class="row border-top border-secondary py-4 mt-2">
            <div class="col-md-6 mb-3 mb-md-0">
                <p class="mb-0 text-airline-light-100">&copy; {{ date('Y') }} Gentle Airlines. Tous droits réservés.</p>
            </div>
            <div class="col-md-6">
                <ul class="list-inline mb-0 text-md-right">
                    <li class="list-inline-item"><a href="#" class="text-white">Plan du site</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Mentions légales</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Politique de confidentialité</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Accessibilité</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Cookies</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Ajout de quelques styles pour les couleurs d'airlines définies dans tailwind.config.js -->
<style>
    .bg-airline-dark-900 {
        background-color: #0f172a;
    }
    .text-airline-light-100 {
        color: #f1f5f9;
    }
    .text-airline-accent-400 {
        color: #ffc05c;
    }
    .text-airline-accent-500 {
        color: #ffab2e;
    }
</style>