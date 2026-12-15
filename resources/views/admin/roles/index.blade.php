@extends('layouts.admin')
@section('title', 'Gestion des rôles')

@section('admin-content')

{{-- En-tête de page --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-semibold" style="color: var(--sidebar-bg, #1e2a38);">
            <i class="bi bi-shield-lock me-2"></i>Liste des rôles
        </h3>
        <small class="text-muted">
            {{ $roles->total() }} rôle{{ $roles->total() > 1 ? 's' : '' }} · {{ $total }} permission{{ $total > 1 ? 's' : '' }} disponibles
        </small>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Ajouter un rôle
    </a>
</div>

{{-- Carte tableau --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">

        @if($roles->isEmpty())
            {{-- État vide --}}
            <div class="text-center text-muted py-5">
                <i class="bi bi-shield-slash fs-1 d-block mb-2 opacity-50"></i>
                <p class="mb-2">Aucun rôle enregistré.</p>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-plus-lg me-1"></i>Créer le premier rôle
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr style="background:#f8f9fb; border-bottom:1px solid #e0e0e0;">
                            <th class="ps-4 py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Nom
                            </th>
                            <th class="py-3" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Permissions
                            </th>
                            <th class="py-3 text-center" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Utilisateurs
                            </th>
                            <th class="pe-4 py-3 text-end" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#6c757d; font-weight:600;">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            @php $isProtected = in_array($role->name, ['admin','client']); @endphp
                            <tr style="border-bottom:1px solid #f0f0f0;">
                                {{-- Nom --}}
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width:36px; height:36px; background:rgba(30,42,56,.08); color:#1e2a38;">
                                            <i class="bi bi-shield{{ $isProtected ? '-fill' : '' }}" style="font-size:.85rem;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color:#1e2a38;">
                                                {{ $role->name }}
                                            </div>
                                            @if($isProtected)
                                                <span class="d-inline-flex align-items-center gap-1"
                                                      style="font-size:.7rem; color:#6c757d;">
                                                    <i class="bi bi-lock-fill" style="font-size:.65rem;"></i>protégé
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Permissions --}}
                                <td class="py-3">
                                    @if($role->name === 'admin')
                                        <span class="badge rounded-pill"
                                              style="background:rgba(30,142,90,.12); color:#1e8e5a; font-weight:600; padding:.4em .75em;">
                                            <i class="bi bi-check2-all me-1"></i>Toutes ({{ $total }})
                                        </span>
                                    @else
                                        <span class="badge rounded-pill"
                                              style="background:rgba(30,42,56,.08); color:#1e2a38; font-weight:600; padding:.4em .75em;">
                                            {{ $role->permissions_count }} / {{ $total }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Utilisateurs --}}
                                <td class="py-3 text-center">
                                    <span class="fw-semibold" style="color:#1e2a38;">
                                        {{ $role->users_count }}
                                    </span>
                                    <i class="bi bi-person ms-1 text-muted" style="font-size:.8rem;"></i>
                                </td>

                                {{-- Actions --}}
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                            <span class="d-none d-md-inline ms-1">Modifier</span>
                                        </a>
                                        @unless($isProtected)
                                            <form action="{{ route('admin.roles.destroy', $role) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer"
                                                        onclick="return confirm('Supprimer le rôle « {{ $role->name }} » ?')">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-md-inline ms-1">Supprimer</span>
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
@if($roles->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $roles->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection