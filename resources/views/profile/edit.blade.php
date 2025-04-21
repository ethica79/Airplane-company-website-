@extends('layouts.app')

@section('title', 'Gérer mon profil')

@section('styles')
<style>
    .profile-section {
        transition: all 0.3s ease;
    }
    .profile-section:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .form-group.required label:after {
        content: " *";
        color: red;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Gérer mon profil</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
        </a>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            Les informations de votre profil ont été mises à jour avec succès.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            Votre mot de passe a été changé avec succès.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Informations personnelles -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm profile-section">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit mr-2 text-primary"></i> Informations personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')
                        
                        <div class="form-group required">
                            <label for="name">Nom complet</label>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                value="{{ old('name', $user->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group required">
                            <label for="email">Adresse email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                <div class="alert alert-warning mt-2 p-2">
                                    <small>
                                        Votre adresse email n'est pas vérifiée.
                                        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline">
                                                Cliquez ici pour renvoyer l'email de vérification.
                                            </button>
                                        </form>
                                    </small>
                                </div>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Numéro de téléphone</label>
                            <input id="phone" name="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modification du mot de passe -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm profile-section">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-lock mr-2 text-primary"></i> Changer le mot de passe
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        
                        <div class="form-group required">
                            <label for="current_password">Mot de passe actuel</label>
                            <input id="current_password" name="current_password" type="password" 
                                class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group required">
                            <label for="password">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" 
                                class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group required">
                            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" 
                                class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key mr-1"></i> Modifier le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Suppression du compte -->
        <div class="col-12">
            <div class="card shadow-sm profile-section border-danger">
                <div class="card-header bg-white text-danger">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Zone dangereuse
                    </h5>
                </div>
                <div class="card-body">
                    <h6>Supprimer votre compte</h6>
                    <p class="text-muted mb-3">
                        Une fois votre compte supprimé, toutes vos ressources et données seront définitivement effacées.
                        Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.
                    </p>
                    
                    <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#deleteAccountModal">
                        <i class="fas fa-trash-alt mr-1"></i> Supprimer le compte
                    </button>
                    
                    <!-- Modal de confirmation -->
                    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteAccountModalLabel">Confirmer la suppression</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.</p>
                                    <form method="post" action="{{ route('profile.destroy') }}" id="delete-account-form">
                                        @csrf
                                        @method('delete')
                                        
                                        <div class="form-group">
                                            <label for="delete-account-password">Mot de passe</label>
                                            <input id="delete-account-password" name="password" type="password" 
                                                class="form-control" placeholder="Entrez votre mot de passe pour confirmer" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                    <button type="submit" form="delete-account-form" class="btn btn-danger">
                                        <i class="fas fa-trash-alt mr-1"></i> Supprimer définitivement
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
