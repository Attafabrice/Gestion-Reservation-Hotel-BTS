@extends('layouts.admin')
@section('title', 'Modifier un rôle')

@section('admin-content')

{{-- En-tête de page --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-semibold" style="color: var(--sidebar-bg, #1e2a38);">
            <i class="bi bi-pencil-square me-2"></i>Modifier le rôle
            @if($protege)
                <span class="badge rounded-pill ms-2 align-middle"
                      style="background:rgba(30,42,56,.1); color:#1e2a38; font-size:.65rem; font-weight:600;">
                    <i class="bi bi-lock-fill me-1"></i>Protégé
                </span>
            @endif
        </h3>
        <small class="text-muted">
            Rôle : <strong style="color:#1e2a38;">{{ $role->name }}</strong>
        </small>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

{{-- Bandeau d'avertissement rôle protégé --}}
@if($protege)
    <div class="alert d-flex align-items-start gap-2 border-0 mb-4"
         style="background:#fff8e1; color:#8a6d3b; border-left:4px solid #f0ad4e !important; border-radius:8px;">
        <i class="bi bi-info-circle-fill mt-1"></i>
        <div>
            <strong>Rôle protégé.</strong>
            Le nom de ce rôle ne peut pas être modifié, mais ses permissions restent ajustables.
        </div>
    </div>
@endif

{{-- Carte formulaire --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nom du rôle --}}
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">
                    Nom du rôle <span class="text-danger">*</span>
                    @if($protege)
                        <i class="bi bi-lock-fill ms-1 text-muted" style="font-size:.8rem;"></i>
                    @endif
                </label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $role->name) }}"
                       @readonly($protege)
                       required>
                @if($protege)
                    <div class="form-text">
                        <i class="bi bi-shield-lock me-1"></i>
                        Le nom d'un rôle protégé ne peut pas être modifié.
                    </div>
                @endif
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Permissions --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Permissions</label>
                <div class="border rounded-3 p-3" style="border-color:#e0e0e0; background:#fafbfc;">
                    @include('admin.roles._permissions', [
                        'selected' => $selected,
                        'locked'   => $locked,
                    ])
                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-2 pt-3 border-top">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle me-1"></i>Mettre à jour
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection