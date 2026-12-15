@extends('layouts.auth')

@section('title', 'Changer le mot de passe')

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
        <div class="col-md-7 col-lg-6">
            <h1 class="auth-title mb-4">Changer le mot de passe</h1>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('password.change') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                placeholder="••••••••"
                                required
                            >
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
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
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirmer</label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    class="form-control"
                                    placeholder="••••••••"
                                    required
                                >
                            </div>
                        </div>

                        {{-- RECAPTCHA --}}
                        <div class="mb-3 mt-4">
                            <x-recaptcha />
                        </div>

                        {{-- SUBMIT --}}
                        <button type="submit" class="btn btn-grandoria w-100">
                            Mettre à jour
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('client.accueil') }}" class="small link-grandoria">
                            Retour à la page d'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection