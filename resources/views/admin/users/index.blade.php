@extends('layouts.admin')

@section('title', 'Liste des clients')

@section('admin-content')

{{-- En-tête de page --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-semibold" style="color: var(--sidebar-bg, #1e2a38);">
            <i class="bi bi-people me-2"></i>Liste des clients
        </h3>
        <small class="text-muted">
            {{ $users->total() }} utilisateur{{ $users->total() > 1 ? 's' : '' }} enregistré{{ $users->total() > 1 ? 's' : '' }}
        </small>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvel utilisateur
    </a>
</div>

{{-- Carte tableau --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">

        @if($users->isEmpty())
            {{-- État vide --}}
            <div class="text-center text-muted py-5">
                <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                <p class="mb-2">Aucun utilisateur enregistré.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-plus-lg me-1"></i>Créer le premier utilisateur
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr style="background:#f8f9fb; border-bottom:1px solid #e0e0e0;">
                            <th class="ps-4 py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Nom complet
                            </th>
                            <th class="py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Email
                            </th>
                            <th class="py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Téléphone
                            </th>
                            <th class="py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Rôle
                            </th>
                            <th class="py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Statut
                            </th>
                            <th class="pe-4 py-3 text-end" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            @php
                                $displayName = trim(($user->nom ?? '') . ' ' . ($user->prenoms ?? ''));
                                $isActif     = $user->statut === 'actif';
                                $isSelf      = $user->id === auth()->id();
                            @endphp
                            <tr style="border-bottom:1px solid #f0f0f0;">
                                {{-- Nom + avatar --}}
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-semibold"
                                             style="width:36px; height:36px; background:rgba(30,42,56,.08); color:#1e2a38; font-size:.85rem;">
                                            {{ strtoupper(substr($user->nom ?? $user->prenoms ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color:#1e2a38;">
                                                {{ $displayName ?: '—' }}
                                            </div>
                                            @if($isSelf)
                                                <span class="d-inline-flex align-items-center gap-1"
                                                      style="font-size:.7rem; color:#6c757d;">
                                                    <i class="bi bi-person-check-fill" style="font-size:.65rem;"></i>vous
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td class="py-3">
                                    <a href="mailto:{{ $user->email }}"
                                       class="text-decoration-none"
                                       style="color:#495057; font-size:.9rem;">
                                        {{ $user->email }}
                                    </a>
                                </td>

                                {{-- Téléphone --}}
                                <td class="py-3" style="color:#495057; font-size:.9rem;">
                                    @if($user->telephone)
                                        <a href="tel:{{ $user->telephone }}"
                                           class="text-decoration-none"
                                           style="color:#495057;">
                                            {{ $user->telephone }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Rôle --}}
                                <td class="py-3">
                                    @php $roles = $user->getRoleNames(); @endphp
                                    @if($roles->isEmpty())
                                        <span class="text-muted">—</span>
                                    @else
                                        @foreach($roles as $roleName)
                                            <span class="badge rounded-pill me-1"
                                                  style="background:rgba(30,42,56,.08); color:#1e2a38; font-weight:600; padding:.4em .75em;">
                                                <i class="bi bi-shield me-1" style="font-size:.65rem;"></i>{{ $roleName }}
                                            </span>
                                        @endforeach
                                    @endif
                                </td>

                                {{-- Statut --}}
                                <td class="py-3">
                                    @if($isActif)
                                        <span class="badge rounded-pill"
                                              style="background:rgba(30,142,90,.12); color:#1e8e5a; font-weight:600; padding:.4em .75em;">
                                            <i class="bi bi-check-circle-fill me-1" style="font-size:.65rem;"></i>Actif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill"
                                              style="background:rgba(108,117,125,.12); color:#6c757d; font-weight:600; padding:.4em .75em;">
                                            <i class="bi bi-slash-circle me-1" style="font-size:.65rem;"></i>{{ ucfirst($user->statut ?? 'inactif') }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-inline-flex gap-1">
                                        {{-- Éditer --}}
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Éditer">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Activer / Désactiver --}}
                                        @unless($isSelf)
                                            <form action="{{ route('admin.users.toggle-status', $user) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm {{ $isActif ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                                        title="{{ $isActif ? 'Désactiver' : 'Activer' }}">
                                                    <i class="bi bi-{{ $isActif ? 'toggle-on' : 'toggle-off' }}"></i>
                                                </button>
                                            </form>
                                        @endunless

                                        {{-- Supprimer --}}
                                        @unless($isSelf)
                                            <form action="{{ route('admin.users.destroy', $user) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Supprimer l\'utilisateur « {{ $displayName }} » ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Pagination --}}
@if($users->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection