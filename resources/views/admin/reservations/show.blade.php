@extends('layouts.admin')

@section('title', 'Détail réservation - Grandoria')

@section('admin-content')

<style>
/* ============================================
   ADMIN - DÉTAIL RESERVATION
   ============================================ */

.reservation-detail-page {
    padding: 10px 0;
}

/* ===== HEADER PAGE ===== */
.reservation-detail-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.reservation-detail-page .page-header .header-left h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.7rem;
    margin: 0 0 6px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reservation-detail-page .page-header .header-left h2 i {
    color: #436e62;
}

.reservation-detail-page .page-header .header-left .subtitle {
    color: #6c757d;
    font-size: 0.88rem;
}

.reservation-detail-page .page-header .header-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* Bouton Imprimer */
.reservation-detail-page .btn-print {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    color: #436e62;
    border: 2px solid #436e62;
    padding: 10px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.reservation-detail-page .btn-print:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.3);
}

/* Bouton PDF */
.reservation-detail-page .btn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #dc3545;
    color: #ffffff;
    border: 2px solid #dc3545;
    padding: 10px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.reservation-detail-page .btn-pdf::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.reservation-detail-page .btn-pdf:hover::after {
    left: 100%;
}

.reservation-detail-page .btn-pdf:hover {
    background: #bb2d3b;
    border-color: #bb2d3b;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 53, 69, 0.35);
}

/* ===== CARTES ===== */
.reservation-detail-page .info-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    border: none;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
}

.reservation-detail-page .info-card:hover {
    box-shadow: 0 12px 30px rgba(67, 110, 98, 0.15);
}

/* ===== CARTE IMAGE ===== */
.reservation-detail-page .room-image-card {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.12);
    background: #ffffff;
}

.reservation-detail-page .room-image-card img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    display: block;
    transition: transform 0.6s ease;
}

.reservation-detail-page .room-image-card:hover img {
    transform: scale(1.05);
}

.reservation-detail-page .room-image-card .image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(52, 91, 80, 0.95) 0%, transparent 100%);
    padding: 50px 25px 25px;
    color: #ffffff;
}

.reservation-detail-page .room-image-card .image-overlay .room-number {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reservation-detail-page .room-image-card .image-overlay .room-number i {
    color: #a8d5c8;
    font-size: 1.3rem;
}

.reservation-detail-page .room-image-card .image-overlay .room-type {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.85);
    font-weight: 600;
}

/* ===== CARTE INFO ===== */
.reservation-detail-page .info-card .card-body {
    padding: 30px 32px;
}

.reservation-detail-page .info-card .card-header-custom {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px dashed #e9ecef;
    gap: 15px;
    flex-wrap: wrap;
}

.reservation-detail-page .info-card .card-header-custom .header-title {
    color: #345b50;
    font-weight: 800;
    font-size: 1.15rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 4px;
}

.reservation-detail-page .info-card .card-header-custom .header-title i {
    color: #436e62;
    font-size: 1.3rem;
}

.reservation-detail-page .info-card .card-header-custom .code-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    color: #ffffff;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    font-family: 'Courier New', monospace;
    box-shadow: 0 4px 12px rgba(67, 110, 98, 0.3);
}

/* ===== LIGNES D'INFO ===== */
.reservation-detail-page .info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    border-bottom: 1px dashed #e9ecef;
    gap: 15px;
}

.reservation-detail-page .info-row:last-child {
    border-bottom: none;
}

.reservation-detail-page .info-row .info-label {
    color: #6c757d;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.reservation-detail-page .info-row .info-label i {
    color: #436e62;
    font-size: 1rem;
    width: 18px;
    text-align: center;
}

.reservation-detail-page .info-row .info-value {
    color: #345b50;
    font-weight: 700;
    font-size: 0.95rem;
    text-align: right;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
}

.reservation-detail-page .info-row .info-value small {
    color: #adb5bd;
    font-weight: 500;
    font-size: 0.78rem;
}

/* Valeur spéciale (prix) */
.reservation-detail-page .info-row .info-value.price-value {
    color: #436e62;
    font-size: 1.4rem;
    font-weight: 800;
}

/* ===== BADGES STATUT ===== */
.reservation-detail-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 15px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: capitalize;
}

.reservation-detail-page .status-badge.en_attente {
    background: #fff3cd;
    color: #856404;
}

.reservation-detail-page .status-badge.confirmee {
    background: #d1e7dd;
    color: #0f5132;
}

.reservation-detail-page .status-badge.annulee {
    background: #f8d7da;
    color: #842029;
}

.reservation-detail-page .status-badge.terminee {
    background: #e2e3e5;
    color: #41464b;
}

/* ===== BLOC PAIEMENT ===== */
.reservation-detail-page .payment-block {
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    border-radius: 12px;
    padding: 18px 22px;
    margin-top: 15px;
    border-left: 4px solid #436e62;
}

.reservation-detail-page .payment-block .payment-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.reservation-detail-page .payment-block .payment-header i {
    color: #436e62;
    font-size: 1.3rem;
}

.reservation-detail-page .payment-block .payment-header .payment-title {
    color: #345b50;
    font-weight: 800;
    font-size: 1rem;
}

.reservation-detail-page .payment-block .payment-details {
    color: #6c757d;
    font-size: 0.85rem;
    line-height: 1.6;
}

.reservation-detail-page .payment-block .payment-details strong {
    color: #345b50;
    font-weight: 700;
}

.reservation-detail-page .payment-block .payment-ref {
    font-family: 'Courier New', monospace;
    color: #436e62;
    font-weight: 700;
    font-size: 0.82rem;
    background: #ffffff;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-block;
    margin-top: 6px;
    border: 1px solid #e0e5e3;
}

/* ===== BLOC ACTIONS ===== */
.reservation-detail-page .actions-block {
    margin-top: 28px;
    padding-top: 22px;
    border-top: 2px dashed #e9ecef;
}

.reservation-detail-page .actions-block .actions-title {
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.reservation-detail-page .actions-block .actions-grid {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* Boutons d'action */
.reservation-detail-page .btn-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.reservation-detail-page .btn-action i {
    font-size: 1.05rem;
}

/* Retour */
.reservation-detail-page .btn-back {
    background: #f8f9fa;
    color: #6c757d;
    border-color: #e9ecef;
}

.reservation-detail-page .btn-back:hover {
    background: #e9ecef;
    color: #495057;
    border-color: #dee2e6;
    transform: translateY(-2px);
}

/* Confirmer */
.reservation-detail-page .btn-confirm {
    background: #436e62;
    color: #ffffff;
    border-color: #436e62;
}

.reservation-detail-page .btn-confirm::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.reservation-detail-page .btn-confirm:hover::after {
    left: 100%;
}

.reservation-detail-page .btn-confirm:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(52, 91, 80, 0.35);
}

/* Annuler */
.reservation-detail-page .btn-cancel {
    background: #ffffff;
    color: #dc3545;
    border-color: #dc3545;
}

.reservation-detail-page .btn-cancel:hover {
    background: #dc3545;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
}

/* Terminer */
.reservation-detail-page .btn-terminate {
    background: #ffffff;
    color: #6c757d;
    border-color: #adb5bd;
}

.reservation-detail-page .btn-terminate:hover {
    background: #6c757d;
    color: #ffffff;
    border-color: #6c757d;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
}

/* ===== FLATPICKR (pour cohérence si utilisé ailleurs) ===== */
.flatpickr-calendar {
    border-radius: 12px;
    box-shadow: 0 15px 45px rgba(67, 110, 98, 0.2);
}

/* ============================================
   IMPRESSION
   ============================================ */
@media print {
    /* Masquer les éléments non imprimables */
    .topbar,
    .sidebar,
    .admin-footer,
    .page-header .header-actions,
    .actions-block,
    .btn,
    form {
        display: none !important;
    }

    .reservation-detail-page {
        padding: 0;
    }

    .reservation-detail-page .info-card,
    .reservation-detail-page .room-image-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        border-radius: 0 !important;
        page-break-inside: avoid;
    }

    .reservation-detail-page .room-image-card img {
        height: 250px;
    }

    .reservation-detail-page .info-card .card-header-custom {
        border-bottom: 1px solid #ccc;
    }

    .reservation-detail-page .info-row {
        border-bottom: 1px solid #eee;
    }

    @page {
        margin: 0.8cm;
        size: A4;
    }

    body {
        margin: 0;
    }

    .status-badge {
        border: 1px solid currentColor !important;
    }
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .reservation-detail-page .room-image-card {
        margin-bottom: 25px;
    }
    .reservation-detail-page .room-image-card img {
        height: 300px;
    }
    .reservation-detail-page .info-card .card-body {
        padding: 25px 22px;
    }
}

@media (max-width: 768px) {
    .reservation-detail-page .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .reservation-detail-page .page-header .header-left h2 {
        font-size: 1.4rem;
    }
    .reservation-detail-page .page-header .header-actions {
        width: 100%;
    }
    .reservation-detail-page .btn-print,
    .reservation-detail-page .btn-pdf {
        flex: 1;
        justify-content: center;
        padding: 10px 15px;
        font-size: 0.82rem;
    }
    .reservation-detail-page .info-card .card-header-custom {
        flex-direction: column;
        align-items: flex-start;
    }
    .reservation-detail-page .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    .reservation-detail-page .info-row .info-value {
        align-items: flex-start;
        text-align: left;
    }
    .reservation-detail-page .room-image-card img {
        height: 220px;
    }
    .reservation-detail-page .actions-grid {
        flex-direction: column;
    }
    .reservation-detail-page .btn-action {
        width: 100%;
        justify-content: center;
    }
    .reservation-detail-page .info-row .info-value.price-value {
        font-size: 1.2rem;
    }
}
</style>

<div class="reservation-detail-page">

    {{-- HEADER PAGE --}}
    <div class="page-header">
        <div class="header-left">
            <h2>
                <i class="bi bi-receipt"></i>
                Détail de la réservation
            </h2>
            <div class="subtitle">
                Consultez et gérez les informations de la réservation
            </div>
        </div>

        <div class="header-actions">
            {{-- Imprimer --}}
            <button onclick="window.print()" class="btn-print">
                <i class="bi bi-printer-fill"></i> Imprimer
            </button>

            {{-- Télécharger PDF --}}
            <a href="{{ route('admin.reservations.recu-pdf', $reservation->id) }}" class="btn-pdf">
                <i class="bi bi-file-earmark-pdf-fill"></i> Télécharger PDF
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- IMAGE CHAMBRE --}}
        <div class="col-lg-5">
            <div class="room-image-card">
                <img src="{{ asset('storage/' . ($reservation->chambre->image ?? 'default.jpg')) }}"
                     alt="Chambre {{ $reservation->chambre->numero ?? 'N/A' }}">

                <div class="image-overlay">
                    <div class="room-number">
                        <i class="bi bi-door-open-fill"></i>
                        Chambre N° {{ $reservation->chambre->numero ?? 'N/A' }}
                    </div>
                    @if($reservation->chambre->type ?? false)
                    <div class="room-type">
                        <i class="bi bi-tag-fill me-1"></i>
                        {{ $reservation->chambre->type->libelle ?? '' }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- INFOS RESERVATION --}}
        <div class="col-lg-7">
            <div class="info-card">
                <div class="card-body">

                    {{-- HEADER AVEC CODE --}}
                    <div class="card-header-custom">
                        <div>
                            <div class="header-title">
                                <i class="bi bi-clipboard-check-fill"></i>
                                Informations de la réservation
                            </div>
                            <div style="color: #6c757d; font-size: 0.82rem;">
                                Créée le {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                        <span class="code-badge">
                            <i class="bi bi-hash"></i>
                            {{ $reservation->code_reservation ?? '—' }}
                        </span>
                    </div>

                    {{-- CLIENT --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-person-fill"></i>
                            Client
                        </div>
                        <div class="info-value">
                            {{ $reservation->user->nom ?? 'N/A' }} {{ $reservation->user->prenom ?? '' }}
                            <small>{{ $reservation->user->email ?? '' }}</small>
                        </div>
                    </div>

                    {{-- TYPE --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-bookmark-fill"></i>
                            Type de réservation
                        </div>
                        <div class="info-value">
                            {{ $reservation->typeReservation->libelle ?? 'N/A' }}
                        </div>
                    </div>

                    {{-- DATE DÉBUT --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-calendar-event-fill"></i>
                            Date de début
                        </div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        </div>
                    </div>

                    {{-- DATE FIN --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-calendar-check-fill"></i>
                            Date de fin
                        </div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                        </div>
                    </div>

                    {{-- DURÉE --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-hourglass-split"></i>
                            Durée
                        </div>
                        <div class="info-value">
                            @if(strtolower($reservation->typeReservation->libelle ?? '') === 'passage')
                                {{ $reservation->nombres_heures }} heure(s)
                                @if($reservation->heure_debut && $reservation->heure_fin)
                                    <small>
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $reservation->heure_debut }} → {{ $reservation->heure_fin }}
                                    </small>
                                @endif
                            @else
                                {{ $reservation->nombre_jours }} nuit(s)
                            @endif
                        </div>
                    </div>

                    {{-- PRIX TOTAL --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-cash-coin"></i>
                            Prix total
                        </div>
                        <div class="info-value price-value">
                            {{ number_format($reservation->prix_total) }} FCFA
                        </div>
                    </div>

                    {{-- STATUT --}}
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-info-circle-fill"></i>
                            Statut
                        </div>
                        <div class="info-value">
                            <span class="status-badge {{ $reservation->statut }}">
                                @switch($reservation->statut)
                                    @case('en_attente')
                                        <i class="bi bi-hourglass-split"></i>
                                        @break
                                    @case('confirmee')
                                        <i class="bi bi-check-circle-fill"></i>
                                        @break
                                    @case('annulee')
                                        <i class="bi bi-x-circle-fill"></i>
                                        @break
                                    @case('terminee')
                                        <i class="bi bi-flag-fill"></i>
                                        @break
                                @endswitch
                                {{ ucfirst($reservation->statut) }}
                            </span>
                        </div>
                    </div>

                    {{-- PAIEMENT --}}
                    @php
                        $paiement = $reservation->paiements->where('statut', 'paye')->first();
                    @endphp

                    @if($paiement)
                    <div class="payment-block">
                        <div class="payment-header">
                            <i class="bi bi-credit-card-2-front-fill"></i>
                            <div class="payment-title">Paiement confirmé</div>
                            <span class="badge bg-success ms-auto">
                                <i class="bi bi-check-lg me-1"></i>Payé
                            </span>
                        </div>
                        <div class="payment-details">
                            <div>
                                <strong>Mode :</strong> {{ ucfirst($paiement->mode_paiement) }}
                            </div>
                            <div>
                                <strong>Date :</strong>
                                {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y à H:i') }}
                            </div>
                            <div class="payment-ref">
                                <i class="bi bi-hash"></i>
                                {{ $paiement->reference_transaction }}
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ACTIONS --}}
                    <div class="actions-block">
                        <div class="actions-title">
                            <i class="bi bi-lightning-charge-fill me-1"></i>
                            Actions disponibles
                        </div>

                        <div class="actions-grid">

                            <a href="{{ route('admin.reservations.index') }}" class="btn-action btn-back">
                                <i class="bi bi-arrow-left"></i>
                                Retour
                            </a>

                            @if($reservation->statut === 'en_attente')
                                <form action="{{ route('admin.reservations.confirmer', $reservation) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn-action btn-confirm"
                                        onclick="return confirm('Confirmer cette réservation ?')">
                                        <i class="bi bi-check-lg"></i>
                                        Confirmer
                                    </button>
                                </form>
                            @endif

                            @if(in_array($reservation->statut, ['en_attente','confirmee']))
                                <form action="{{ route('admin.reservations.annuler', $reservation) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn-action btn-cancel"
                                        onclick="return confirm('Annuler cette réservation ?')">
                                        <i class="bi bi-x-circle"></i>
                                        Annuler
                                    </button>
                                </form>
                            @endif

                            @if($reservation->statut === 'confirmee')
                                <form action="{{ route('admin.reservations.terminer', $reservation) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn-action btn-terminate"
                                        onclick="return confirm('Marquer comme terminée ?')">
                                        <i class="bi bi-flag-fill"></i>
                                        Terminer
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection