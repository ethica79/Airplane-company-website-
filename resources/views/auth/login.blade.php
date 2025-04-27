@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header text-white" style="background-color: #0f172a;">
                    <h3 class="mb-0">{{ __('Connection') }}</h3>
                </div>
                <div class="card-body">

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">{{ __('Adresse email') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">{{ __('Mot de passe') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                
                            </div>
                            
                        </div>

                        <div class="row mb-0">
                            
                            <div class="col-md-4 text-end">
                                <button type="submit" class="btn text-dark" style="background-color: #ffab2e;">
                                    <i class="fas fa-user me-2"> </i>{{ __(' Se connecter') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer" style="background-color: #f8f9fa;">
                    <div class="text-center">
                        {{ __('Pas encore inscrit ?') }} <a href="{{ route('register') }}" style="color: #ffab2e;">{{ __('inscrivez-vous') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
