@extends('layouts.admin')
@section('title', 'Créer un rôle')

@section('admin-content')

{{-- En-tête de page --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-semibold" style="color: var(--sidebar-bg, #1e2a38);">
            <i class="bi bi-shield-plus me-2"></i>Créer un rôle
        </h3>
        <small class="text-muted">Définissez un nom et les permissions associées</small>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

{{-- Carte formulaire --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf

            {{-- Nom du rôle --}}
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">
                    Nom du rôle <span class="text-danger">*</span>
                </label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Ex : Manager, Réceptionniste..."
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Permissions --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Permissions</label>
                <div class="border rounded-3 p-3" style="border-color:#e0e0e0; background:#fafbfc;">
                    @include('admin.roles._permissions', [
                        'selected' => old('permissions', []),
                        'locked'   => false,
                    ])
                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-2 pt-3 border-top">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Créer
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection