@extends('layouts.admin')

@section('title', 'Éditer un utilisateur')

@section('admin-content')

@php
    $displayName = trim(($user->prenoms ?? '') . ' ' . ($user->nom ?? ''));
    $isSelf      = $user->id === auth()->id();
@endphp

{{-- En-tête de page --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-semibold" style="color: var(--sidebar-bg, #1e2a38);">
            <i class="bi bi-pencil-square me-2"></i>Éditer un client
            @if($isSelf)
                <span class="badge rounded-pill ms-2 align-middle"
                      style="background:rgba(30,42,56,.1); color:#1e2a38; font-size:.65rem; font-weight:600;">
                    <i class="bi bi-person-check-fill me-1"></i>vous
                </span>
            @endif
        </h3>
        <small class="text-muted">
            Compte : <strong style="color:#1e2a38;">{{ $displayName ?: '—' }}</strong>
            · <span>{{ $user->email }}</span>
        </small>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

{{-- Erreurs de validation --}}
@if ($errors->any())
    <div class="alert d-flex align-items-start gap-2 border-0 mb-4"
         style="background:#fdf0f0; color:#b32d2e; border-left:4px solid #b32d2e !important; border-radius:8px;">
        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
        <div>
            <strong>Veuillez corriger {{ $errors->count() }} erreur{{ $errors->count() > 1 ? 's' : '' }} :</strong>
            <ul class="mb-0 mt-1 ps-3" style="font-size:.875rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Carte formulaire --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Identité --}}
            <p class="text-uppercase fw-semibold mb-3"
               style="font-size:.7rem; letter-spacing:.5px; color:#6c757d;">
                <i class="bi bi-person me-1"></i>Identité
            </p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="nom" class="form-label fw-semibold">
                        Nom <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="nom" name="nom"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $user->nom) }}"
                           placeholder="Ex : Kouadio"
                           required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="prenoms" class="form-label fw-semibold">
                        Prénoms <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="prenoms" name="prenoms"
                           class="form-control @error('prenoms') is-invalid @enderror"
                           value="{{ old('prenoms', $user->prenoms) }}"
                           placeholder="Ex : Jean Marc"
                           required>
                    @error('prenoms')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Contact --}}
            <p class="text-uppercase fw-semibold mb-3"
               style="font-size:.7rem; letter-spacing:.5px; color:#6c757d;">
                <i class="bi bi-envelope me-1"></i>Contact
            </p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}"
                           placeholder="exemple@domaine.com"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="telephone" class="form-label fw-semibold">
                        Téléphone <span class="text-danger">*</span>
                    </label>
                    <input type="tel" id="telephone" name="telephone"
                           class="form-control @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone', $user->telephone) }}"
                           placeholder="Ex : 07 00 00 00 00"
                           required>
                    @error('telephone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Accès --}}
            <p class="text-uppercase fw-semibold mb-3"
               style="font-size:.7rem; letter-spacing:.5px; color:#6c757d;">
                <i class="bi bi-shield me-1"></i>Accès
            </p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="role" class="form-label fw-semibold">
                        Rôle <span class="text-danger">*</span>
                    </label>
                    <select id="role" name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required>
                        <option value="">— Sélectionner un rôle —</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}"
                                    @selected(old('role', $user->roles->first()?->name) === $role->name)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Info mot de passe --}}
            <div class="d-flex align-items-start gap-2 mb-4 p-3"
                 style="background:#eef4fb; color:#1e2a38; border-radius:8px; font-size:.85rem;">
                <i class="bi bi-info-circle-fill mt-1"></i>
                <div>
                    Le mot de passe n'est pas modifiable depuis cette page.
                    L'utilisateur peut le changer lui-même depuis son espace personnel.
                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-2 pt-3 border-top">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Mettre à jour
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection