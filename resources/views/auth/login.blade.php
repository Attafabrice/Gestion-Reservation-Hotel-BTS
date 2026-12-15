@extends('layouts.auth')

@section('title', 'Connexion')

@push('styles')
<style>
    /* Titre de page auth */
    .auth-title {
        color: var(--header-bg, #436e62);
        font-weight: 600;
        text-align: center;
    }

    /* Bouton charte (remplace btn-primary) */
    .btn-grandoria {
        background-color: var(--header-bg, #436e62);
        border-color: var(--header-bg, #436e62);
        color: #fff;
        font-weight: 500;
        padding: 10px;
        border-radius: 6px;
        transition: 0.3s;
    }
    .btn-grandoria:hover,
    .btn-grandoria:focus {
        background-color: var(--nav-mobile-bg, #345b50);
        border-color: var(--nav-mobile-bg, #345b50);
        color: #fff;
    }

    /* Liens charte */
    .link-grandoria {
        color: var(--header-bg, #436e62);
        text-decoration: none;
        transition: 0.3s;
    }
    .link-grandoria:hover {
        color: var(--nav-mobile-bg, #345b50);
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h1 class="auth-title mb-4">Connexion</h1>

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="vous@exemple.com"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- REMEMBER --}}
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Se souvenir de moi
                        </label>
                    </div>

                    {{-- RECAPTCHA --}}
                    <div class="mb-3">
                        <x-recaptcha />
                    </div>

                    {{-- BUTTON --}}
                    <button type="submit" class="btn btn-grandoria w-100">
                        Se connecter
                    </button>
                </form>

                {{-- LINKS (désactivés tant que les routes n'existent pas) --}}
                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('password.request') }}" class="small link-grandoria">Mot de passe oublié ?</a>
                    <a href="{{ route('register') }}" class="small link-grandoria">Créer un compte</a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection