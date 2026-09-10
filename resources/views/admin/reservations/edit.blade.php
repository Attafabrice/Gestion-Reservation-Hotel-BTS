@extends('layouts.admin')

@section('admin-content')

<style>
/* ============================================
   ADMIN - MODIFICATION RESERVATION
   ============================================ */

.reservation-edit-page {
    padding: 10px 0;
}

/* ===== HEADER PAGE ===== */
.reservation-edit-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.reservation-edit-page .page-header h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.7rem;
    margin: 0 0 6px 0;
}

.reservation-edit-page .page-header .code-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    color: #ffffff;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    font-family: 'Courier New', monospace;
    box-shadow: 0 4px 12px rgba(67, 110, 98, 0.3);
}

.reservation-edit-page .btn-back {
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
    text-decoration: none;
    transition: all 0.3s ease;
}

.reservation-edit-page .btn-back:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.3);
}

.reservation-edit-page .btn-back i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.reservation-edit-page .btn-back:hover i {
    transform: translateX(-4px);
}

/* ===== CARTES ===== */
.reservation-edit-page .form-card,
.reservation-edit-page .info-sidebar {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    border: none;
    overflow: hidden;
    transition: all 0.3s ease;
}

.reservation-edit-page .form-card {
    position: relative;
}

.reservation-edit-page .form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #436e62 0%, #345b50 100%);
}

.reservation-edit-page .form-card .card-body {
    padding: 32px 35px;
}

.reservation-edit-page .info-sidebar {
    position: sticky;
    top: 90px;
}

.reservation-edit-page .info-sidebar .card-body {
    padding: 25px 28px;
}

.reservation-edit-page .info-sidebar h6 {
    color: #345b50;
    font-weight: 800;
    font-size: 1rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.reservation-edit-page .info-sidebar h6 i {
    color: #436e62;
    font-size: 1.2rem;
}

/* ===== LABELS ===== */
.reservation-edit-page .form-label {
    color: #345b50;
    font-weight: 700;
    font-size: 0.85rem;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.reservation-edit-page .form-label .required {
    color: #dc3545;
    font-size: 1rem;
}

/* ===== INPUTS ===== */
.reservation-edit-page .form-control,
.reservation-edit-page .input-group-text {
    border-radius: 10px;
    border: 1px solid #e0e5e3;
    padding: 12px 16px;
    font-size: 0.92rem;
    transition: all 0.3s ease;
    color: #345b50;
}

.reservation-edit-page .form-control {
    background: #f8f9fa;
}

.reservation-edit-page .form-control:focus {
    border-color: #436e62;
    background: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(67, 110, 98, 0.12);
}

.reservation-edit-page .form-control[disabled],
.reservation-edit-page .form-control.bg-light {
    background: #eef2f0 !important;
    color: #345b50;
    font-weight: 600;
    cursor: not-allowed;
}

.reservation-edit-page .input-group-text {
    background: #eef2f0;
    border-right: none;
    color: #436e62;
    font-size: 1rem;
}

.reservation-edit-page .input-group .form-control {
    border-left: none;
}

.reservation-edit-page .input-group .form-control:focus {
    border-left: none;
}

/* ===== CLIENT & CHAMBRE DISPLAY ===== */
.reservation-edit-page .info-display {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #f8f9fa;
    padding: 14px 18px;
    border-radius: 12px;
    border-left: 4px solid #436e62;
}

.reservation-edit-page .info-display .info-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.2rem;
}

.reservation-edit-page .info-display .info-text {
    flex: 1;
}

.reservation-edit-page .info-display .info-text .info-label {
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}

.reservation-edit-page .info-display .info-text .info-value {
    color: #345b50;
    font-weight: 700;
    font-size: 1rem;
}

/* ===== HR ===== */
.reservation-edit-page hr {
    border-color: #e9ecef;
    opacity: 1;
    margin: 28px 0;
    border-top: 2px dashed #e9ecef;
}

/* ===== RECAP PRIX ===== */
.reservation-edit-page .price-recap {
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    border-radius: 14px;
    padding: 22px 25px;
    margin-bottom: 25px;
    border-left: 4px solid #436e62;
}

.reservation-edit-page .price-recap .recap-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    text-align: center;
}

.reservation-edit-page .price-recap .recap-item {
    padding: 8px 0;
}

.reservation-edit-page .price-recap .recap-item .recap-label {
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 6px;
}

.reservation-edit-page .price-recap .recap-item .recap-value {
    color: #345b50;
    font-weight: 800;
    font-size: 1.15rem;
}

.reservation-edit-page .price-recap .recap-item .recap-value.total-value {
    color: #436e62;
    font-size: 1.3rem;
}

.reservation-edit-page .price-recap .text-danger {
    color: #dc3545 !important;
    font-weight: 600;
    font-size: 0.85rem;
    margin-top: 10px;
    display: block;
    text-align: center;
}

/* ===== BOUTONS ===== */
.reservation-edit-page .btn-update {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 12px 28px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.reservation-edit-page .btn-update::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.reservation-edit-page .btn-update:hover::after {
    left: 100%;
}

.reservation-edit-page .btn-update:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(52, 91, 80, 0.35);
}

.reservation-edit-page .btn-update i {
    font-size: 1.05rem;
}

.reservation-edit-page .btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f8f9fa;
    color: #6c757d;
    border: 2px solid #e9ecef;
    padding: 12px 28px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.reservation-edit-page .btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    border-color: #dee2e6;
    transform: translateY(-2px);
}

/* ===== TABLE INFO SIDEBAR ===== */
.reservation-edit-page .info-table {
    width: 100%;
    border-collapse: collapse;
}

.reservation-edit-page .info-table tr {
    border-bottom: 1px dashed #e9ecef;
}

.reservation-edit-page .info-table tr:last-child {
    border-bottom: none;
}

.reservation-edit-page .info-table td {
    padding: 12px 0;
    font-size: 0.88rem;
    vertical-align: middle;
}

.reservation-edit-page .info-table td:first-child {
    color: #6c757d;
    font-weight: 600;
    width: 40%;
}

.reservation-edit-page .info-table td:last-child {
    color: #345b50;
    font-weight: 700;
    text-align: right;
}

/* ===== BADGE STATUT ===== */
.reservation-edit-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: capitalize;
}

.reservation-edit-page .status-badge.en_attente {
    background: #fff3cd;
    color: #856404;
}

.reservation-edit-page .status-badge.confirmee {
    background: #d1e7dd;
    color: #0f5132;
}

.reservation-edit-page .status-badge.annulee {
    background: #f8d7da;
    color: #842029;
}

.reservation-edit-page .status-badge.terminee {
    background: #e2e3e5;
    color: #41464b;
}

/* ===== ALERTES ===== */
.reservation-edit-page .alert-custom {
    border-radius: 12px;
    padding: 16px 20px;
    font-size: 0.9rem;
    margin-bottom: 22px;
    border: none;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.reservation-edit-page .alert-custom.danger {
    background: #fde8e8;
    color: #842029;
    border-left: 4px solid #dc3545;
}

.reservation-edit-page .alert-custom ul {
    padding-left: 20px;
    margin: 6px 0 0;
}

.reservation-edit-page .alert-custom li {
    margin-bottom: 4px;
}

.reservation-edit-page .alert-custom i {
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* ===== FLATPICKR ===== */
.flatpickr-calendar {
    border-radius: 12px;
    box-shadow: 0 15px 45px rgba(67, 110, 98, 0.2);
    border: 1px solid #e0e5e3;
}

.flatpickr-day.selected,
.flatpickr-day.startRange,
.flatpickr-day.endRange {
    background: #436e62;
    border-color: #436e62;
}

.flatpickr-day.selected:hover {
    background: #345b50;
    border-color: #345b50;
}

.flatpickr-day.today {
    border-color: #436e62;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .reservation-edit-page .info-sidebar {
        position: relative;
        top: auto;
        margin-top: 25px;
    }
    .reservation-edit-page .form-card .card-body {
        padding: 25px 22px;
    }
}

@media (max-width: 768px) {
    .reservation-edit-page .page-header h2 {
        font-size: 1.4rem;
    }
    .reservation-edit-page .btn-back {
        padding: 8px 16px;
        font-size: 0.82rem;
    }
    .reservation-edit-page .price-recap .recap-grid {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .reservation-edit-page .price-recap .recap-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px dashed #d5ddd9;
    }
    .reservation-edit-page .price-recap .recap-item:last-child {
        border-bottom: none;
    }
    .reservation-edit-page .price-recap .recap-item .recap-label {
        margin-bottom: 0;
        text-align: left;
    }
    .reservation-edit-page .btn-update,
    .reservation-edit-page .btn-cancel {
        flex: 1;
        justify-content: center;
    }
    .reservation-edit-page .info-display {
        padding: 12px 15px;
    }
}
</style>

<div class="reservation-edit-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h2><i class="bi bi-pencil-square me-2"></i>Modifier la réservation</h2>
            <span class="code-badge">
                <i class="bi bi-hash"></i>
                {{ $reservation->code_reservation ?? $reservation->id }}
            </span>
        </div>
        <a href="{{ route('admin.reservations.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    {{-- ALERTES --}}
    @if(session('error'))
        <div class="alert-custom danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert-custom danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Erreurs de validation :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- FORMULAIRE --}}
        <div class="col-lg-8">
            <div class="form-card">
                <div class="card-body">

                    <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        {{-- CLIENT --}}
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-person-fill text-muted"></i>
                                Client
                            </label>
                            <div class="info-display">
                                <div class="info-icon">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Nom complet</div>
                                    <div class="info-value">
                                        {{ $reservation->user->nom ?? 'Inconnu' }} {{ $reservation->user->prenom ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- CHAMBRE ACTUELLE --}}
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-door-open-fill text-muted"></i>
                                Chambre actuelle
                            </label>
                            <div class="info-display">
                                <div class="info-icon">
                                    <i class="bi bi-door-open-fill"></i>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Numéro de chambre</div>
                                    <div class="info-value">
                                        Chambre {{ $reservation->chambre->numero ?? '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- DATES --}}
                        @php
                            $isPassage = strtolower(trim($reservation->typeReservation->libelle ?? '')) === 'passage';
                        @endphp

                        @if($isPassage)
                        {{-- PASSAGE --}}
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-calendar3 text-muted"></i>
                                Date <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                <input type="text" name="date_debut" id="date_debut"
                                       class="form-control" placeholder="Choisir une date"
                                       value="{{ old('date_debut', \Carbon\Carbon::parse($reservation->date_debut)->format('Y-m-d')) }}"
                                       required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-clock text-muted"></i>
                                    Heure d'arrivée <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                    <input type="time" name="heure_debut" id="heure_debut"
                                           class="form-control"
                                           value="{{ old('heure_debut', $reservation->heure_debut) }}"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-clock-fill text-muted"></i>
                                    Heure de départ <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock-fill"></i></span>
                                    <input type="time" name="heure_fin" id="heure_fin"
                                           class="form-control"
                                           value="{{ old('heure_fin', $reservation->heure_fin) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        @else
                        {{-- SÉJOUR --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-calendar3 text-muted"></i>
                                    Date de début <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                    <input type="text" name="date_debut" id="date_debut"
                                           class="form-control" placeholder="Choisir une date"
                                           value="{{ old('date_debut', \Carbon\Carbon::parse($reservation->date_debut)->format('Y-m-d')) }}"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-calendar3-fill text-muted"></i>
                                    Date de fin <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar3-fill"></i></span>
                                    <input type="text" name="date_fin" id="date_fin"
                                           class="form-control" placeholder="Choisir une date"
                                           value="{{ old('date_fin', \Carbon\Carbon::parse($reservation->date_fin)->format('Y-m-d')) }}"
                                           required>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- RECAP PRIX --}}
                        <div class="price-recap">
                            <div class="recap-grid">
                                <div class="recap-item">
                                    <div class="recap-label">{{ $isPassage ? 'Heures' : 'Nuits' }}</div>
                                    <div class="recap-value" id="jours">
                                        {{ $isPassage ? ($reservation->nombres_heures ?? 0) : ($reservation->nombre_jours ?? 0) }}
                                    </div>
                                </div>
                                <div class="recap-item">
                                    <div class="recap-label">Prix unitaire</div>
                                    <div class="recap-value" id="prix">—</div>
                                </div>
                                <div class="recap-item">
                                    <div class="recap-label">Total</div>
                                    <div class="recap-value total-value" id="total">
                                        {{ number_format($reservation->prix_total) }} FCFA
                                    </div>
                                </div>
                            </div>
                            <div id="message_erreur" class="text-danger small"></div>
                        </div>

                        {{-- BOUTONS --}}
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn-update">
                                <i class="bi bi-check-lg"></i> Mettre à jour
                            </button>
                            <a href="{{ route('admin.reservations.index') }}" class="btn-cancel">
                                <i class="bi bi-x-lg"></i> Annuler
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- INFOS DROITE --}}
        <div class="col-lg-4">
            <div class="info-sidebar">
                <div class="card-body">

                    <h6>
                        <i class="bi bi-info-circle-fill"></i>
                        Infos réservation
                    </h6>

                    <table class="info-table">
                        <tr>
                            <td>Type</td>
                            <td>{{ $reservation->typeReservation->libelle ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td>Statut</td>
                            <td>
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
                            </td>
                        </tr>
                        <tr>
                            <td>Créée le</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td>Heure</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->created_at)->format('H:i') }}</td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Flatpickr --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

<script>
    const tarifs = @json($tarifs ?? []);
    const isPassage = {{ $isPassage ? 'true' : 'false' }};

    document.addEventListener('DOMContentLoaded', function () {

        const joursEl   = document.getElementById('jours');
        const prixEl    = document.getElementById('prix');
        const totalEl   = document.getElementById('total');
        const message   = document.getElementById('message_erreur');

        @if($isPassage)
        // ── PASSAGE : flatpickr sur date seule
        flatpickr('#date_debut', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            defaultDate: "{{ \Carbon\Carbon::parse($reservation->date_debut)->format('Y-m-d') }}",
        });

        const heureDebut = document.getElementById('heure_debut');
        const heureFin   = document.getElementById('heure_fin');

        function calculerPassage() {
            message.innerText = '';
            if (!heureDebut.value || !heureFin.value) return;
            const h1     = heureDebut.value.split(':').map(Number);
            const h2     = heureFin.value.split(':').map(Number);
            const heures = ((h2[0]*60+h2[1]) - (h1[0]*60+h1[1])) / 60;
            if (heures <= 0) {
                message.innerText = "L'heure de départ doit être après l'heure d'arrivée.";
                return;
            }
            const tarif = tarifs.find(t =>
                t.type_reservation_id == {{ $reservation->type_reservation_id }}
            );
            if (!tarif) { message.innerText = 'Tarif non défini.'; return; }
            joursEl.innerText = heures.toFixed(1);
            prixEl.innerText  = Number(tarif.prix).toLocaleString() + ' FCFA';
            totalEl.innerText = Number(Math.round(heures * tarif.prix)).toLocaleString() + ' FCFA';
        }

        heureDebut.addEventListener('change', calculerPassage);
        heureFin.addEventListener('change', calculerPassage);
        calculerPassage();

        @else
        // ── SEJOUR : flatpickr sur date début et fin
        let fpDebut = flatpickr('#date_debut', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            defaultDate: "{{ \Carbon\Carbon::parse($reservation->date_debut)->format('Y-m-d') }}",
            onChange: function(dates, dateStr) {
                fpFin.set('minDate', dateStr);
                calculerSejour();
            }
        });

        let fpFin = flatpickr('#date_fin', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            defaultDate: "{{ \Carbon\Carbon::parse($reservation->date_fin)->format('Y-m-d') }}",
            onChange: calculerSejour
        });

        function calculerSejour() {
            message.innerText = '';
            const d1 = document.getElementById('date_debut').value;
            const d2 = document.getElementById('date_fin').value;
            if (!d1 || !d2) return;
            const nuits = (new Date(d2) - new Date(d1)) / (1000 * 60 * 60 * 24);
            if (nuits <= 0) { message.innerText = 'Dates invalides.'; return; }

            const tarif = tarifs.find(t =>
                t.type_reservation_id == {{ $reservation->type_reservation_id }}
            );
            if (!tarif) { message.innerText = 'Tarif non défini.'; return; }

            joursEl.innerText = nuits;
            prixEl.innerText  = Number(tarif.prix).toLocaleString() + ' FCFA';
            totalEl.innerText = Number(nuits * tarif.prix).toLocaleString() + ' FCFA';
        }

        calculerSejour();
        @endif
    });
</script>

@endsection