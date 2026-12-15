@extends('layouts.auth')

@section('title', 'Mot de passe oublié')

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
        <h1 class="auth-title mb-4">Mot de passe oublié</h1>

        <div class="card">
            <div class="card-body">

                <p class="text-muted text-center">
                    Entrez votre email pour recevoir un lien de réinitialisation.
                </p>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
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

                    {{-- RECAPTCHA --}}
                    <div class="mb-3">
                        <x-recaptcha />
                    </div>

                    {{-- SUBMIT --}}
                    <button type="submit" class="btn btn-grandoria w-100">
                        Envoyer le lien
                    </button>
                </form>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('login') }}" class="small link-grandoria">Connexion</a>
                    <a href="{{ route('register') }}" class="small link-grandoria">Créer un compte</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection