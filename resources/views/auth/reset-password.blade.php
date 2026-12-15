@extends('layouts.auth')

@section('title', 'Réinitialiser mot de passe')

@push('styles')
<style>
    /* Titre de page auth */
    .auth-title {
        color: var(--header-bg, #436e62);
        font-weight: 600;
        text-align: center;
    }

    /* Bouton charte (remplace btn-primary / btn-success) */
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
        <h1 class="auth-title mb-4">Réinitialiser le mot de passe</h1>

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="vous@exemple.com"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Nouveau mot de passe</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    {{-- RECAPTCHA --}}
                    <div class="mb-3">
                        <x-recaptcha />
                    </div>

                    {{-- SUBMIT --}}
                    <button type="submit" class="btn btn-grandoria w-100">
                        Réinitialiser
                    </button>

                <div class="mt-3 text-center">
                    <a href="{{ route('login') }}" class="small link-grandoria">Retour connexion</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection