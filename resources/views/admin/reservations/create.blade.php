@extends('layouts.admin')

@section('title', 'Créer une réservation - Grandoria')

@section('admin-content')

{{-- Flatpickr CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
/* ============================================
   ADMIN - CRÉER RÉSERVATION
   ============================================ */

.reservation-create-page {
    padding: 10px 0;
}

/* ===== HEADER PAGE ===== */
.reservation-create-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.reservation-create-page .page-header h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.7rem;
    margin: 0 0 6px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reservation-create-page .page-header h2 i {
    color: #436e62;
}

.reservation-create-page .page-header .subtitle {
    color: #6c757d;
    font-size: 0.88rem;
}

.reservation-create-page .btn-back {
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

.reservation-create-page .btn-back:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.3);
}

.reservation-create-page .btn-back i {
    transition: transform 0.3s ease;
}

.reservation-create-page .btn-back:hover i {
    transform: translateX(-4px);
}

/* ===== CARTES ===== */
.reservation-create-page .form-card,
.reservation-create-page .info-sidebar {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    border: none;
    overflow: hidden;
}

.reservation-create-page .form-card {
    position: relative;
}

.reservation-create-page .form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #436e62 0%, #345b50 100%);
}

.reservation-create-page .form-card .card-body {
    padding: 32px 35px;
}

.reservation-create-page .info-sidebar {
    position: sticky;
    top: 90px;
}

.reservation-create-page .info-sidebar .card-body {
    padding: 25px 28px;
}

.reservation-create-page .info-sidebar h6 {
    color: #345b50;
    font-weight: 800;
    font-size: 1rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.reservation-create-page .info-sidebar h6 i {
    color: #436e62;
    font-size: 1.2rem;
}

/* ===== SECTIONS FORMULAIRE ===== */
.reservation-create-page .form-section {
    margin-bottom: 28px;
}

.reservation-create-page .form-section-title {
    color: #6c757d;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reservation-create-page .form-section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e9ecef;
}

/* ===== LABELS ===== */
.reservation-create-page .form-label {
    color: #345b50;
    font-weight: 700;
    font-size: 0.85rem;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.reservation-create-page .form-label .required {
    color: #dc3545;
    font-size: 1rem;
}

/* ===== INPUTS ===== */
.reservation-create-page .form-control,
.reservation-create-page .form-select {
    border-radius: 10px;
    border: 1px solid #e0e5e3;
    padding: 12px 16px;
    font-size: 0.92rem;
    transition: all 0.3s ease;
    color: #345b50;
    background: #f8f9fa;
}

.reservation-create-page .form-control:focus,
.reservation-create-page .form-select:focus {
    border-color: #436e62;
    background: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(67, 110, 98, 0.12);
}

.reservation-create-page .form-control::placeholder {
    color: #adb5bd;
}

.reservation-create-page .form-select:disabled,
.reservation-create-page .form-control:disabled {
    background: #eef2f0;
    color: #6c757d;
    cursor: not-allowed;
}

/* ===== RECAP PRIX ===== */
.reservation-create-page .price-recap {
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    border-radius: 14px;
    padding: 22px 25px;
    margin-top: 28px;
    margin-bottom: 25px;
    border-left: 4px solid #436e62;
}

.reservation-create-page .price-recap .recap-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    text-align: center;
}

.reservation-create-page .price-recap .recap-item {
    padding: 8px 0;
}

.reservation-create-page .price-recap .recap-item .recap-label {
    color: #6c757d;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 6px;
}

.reservation-create-page .price-recap .recap-item .recap-value {
    color: #345b50;
    font-weight: 800;
    font-size: 1.15rem;
}

.reservation-create-page .price-recap .recap-item .recap-value.total-value {
    color: #436e62;
    font-size: 1.3rem;
}

.reservation-create-page .price-recap .text-danger {
    color: #dc3545 !important;
    font-weight: 600;
    font-size: 0.85rem;
    margin-top: 10px;
    display: block;
    text-align: center;
}

/* ===== BOUTONS ===== */
.reservation-create-page .btn-create {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.reservation-create-page .btn-create::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.reservation-create-page .btn-create:hover::after {
    left: 100%;
}

.reservation-create-page .btn-create:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(52, 91, 80, 0.35);
}

.reservation-create-page .btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f8f9fa;
    color: #6c757d;
    border: 2px solid #e9ecef;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.reservation-create-page .btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    border-color: #dee2e6;
    transform: translateY(-2px);
}

/* ===== ALERTES ===== */
.reservation-create-page .alert-custom {
    border-radius: 12px;
    padding: 16px 20px;
    font-size: 0.9rem;
    margin-bottom: 22px;
    border: none;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.reservation-create-page .alert-custom.danger {
    background: #fde8e8;
    color: #842029;
    border-left: 4px solid #dc3545;
}

.reservation-create-page .alert-custom ul {
    padding-left: 20px;
    margin: 6px 0 0;
}

.reservation-create-page .alert-custom li {
    margin-bottom: 4px;
}

.reservation-create-page .alert-custom i {
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* ===== SIDEBAR INFO ===== */
.reservation-create-page .steps-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.reservation-create-page .steps-list li {
    padding: 12px 0;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    border-bottom: 1px dashed #e9ecef;
}

.reservation-create-page .steps-list li:last-child {
    border-bottom: none;
}

.reservation-create-page .steps-list .step-number {
    width: 28px;
    height: 28px;
    min-width: 28px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    color: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.82rem;
    box-shadow: 0 4px 12px rgba(67, 110, 98, 0.3);
}

.reservation-create-page .steps-list .step-content {
    flex: 1;
}

.reservation-create-page .steps-list .step-content strong {
    color: #345b50;
    font-weight: 700;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 3px;
}

.reservation-create-page .steps-list .step-content span {
    color: #6c757d;
    font-size: 0.82rem;
    line-height: 1.5;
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
    .reservation-create-page .info-sidebar {
        position: relative;
        top: auto;
        margin-top: 25px;
    }
    .reservation-create-page .form-card .card-body {
        padding: 25px 22px;
    }
}

@media (max-width: 768px) {
    .reservation-create-page .page-header h2 {
        font-size: 1.4rem;
    }
    .reservation-create-page .btn-back {
        padding: 8px 16px;
        font-size: 0.82rem;
    }
    .reservation-create-page .price-recap .recap-grid {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .reservation-create-page .price-recap .recap-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px dashed #d5ddd9;
    }
    .reservation-create-page .price-recap .recap-item:last-child {
        border-bottom: none;
    }
    .reservation-create-page .price-recap .recap-item .recap-label {
        margin-bottom: 0;
        text-align: left;
    }
    .reservation-create-page .btn-create,
    .reservation-create-page .btn-cancel {
        flex: 1;
        justify-content: center;
    }
}
</style>

<div class="reservation-create-page">

    {{-- HEADER PAGE --}}
    <div class="page-header">
        <div>
            <h2>
                <i class="bi bi-plus-circle-fill"></i>
                Créer une réservation
            </h2>
            <div class="subtitle">
                Remplissez le formulaire pour créer une nouvelle réservation
            </div>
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

                    <form action="{{ route('admin.reservations.store') }}" method="POST">
                        @csrf

                        {{-- SECTION CLIENT --}}
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-person-fill"></i> Client
                            </div>
                            <div class="mb-0">
                                <label class="form-label">
                                    <i class="bi bi-person-fill text-muted"></i>
                                    Sélectionner un client <span class="required">*</span>
                                </label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">-- Choisir un client --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->nom }} {{ $user->prenom ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- SECTION TYPE DE RÉSERVATION --}}
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-bookmark-fill"></i> Type de réservation
                            </div>
                            <div class="mb-0">
                                <label class="form-label">
                                    <i class="bi bi-bookmark-fill text-muted"></i>
                                    Type <span class="required">*</span>
                                </label>
                                <select name="type_reservation_id" id="type_reservation" class="form-select" required>
                                    <option value="">-- Choisir un type --</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}"
                                            data-libelle="{{ strtolower($type->libelle) }}"
                                            {{ old('type_reservation_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- SECTION DATES --}}
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-calendar-event-fill"></i> Dates & Horaires
                            </div>

                            {{-- DATE DEBUT --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-calendar3 text-muted"></i>
                                    Date de début <span class="required">*</span>
                                </label>
                                <input type="text" name="date_debut" id="date_debut" class="form-control"
                                       placeholder="Choisir une date" value="{{ old('date_debut') }}" required>
                            </div>

                            {{-- DATE FIN (cachée pour passage) --}}
                            <div class="mb-3" id="bloc_date_fin">
                                <label class="form-label">
                                    <i class="bi bi-calendar3-fill text-muted"></i>
                                    Date de fin <span class="required">*</span>
                                </label>
                                <input type="text" name="date_fin" id="date_fin" class="form-control"
                                       placeholder="Choisir une date" value="{{ old('date_fin') }}">
                            </div>

                            {{-- HEURES (visibles uniquement pour passage) --}}
                            <div class="d-none" id="bloc_heures">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="bi bi-clock text-muted"></i>
                                            Heure d'arrivée <span class="required">*</span>
                                        </label>
                                        <input type="time" name="heure_debut" id="heure_debut" class="form-control"
                                               value="{{ old('heure_debut') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="bi bi-clock-fill text-muted"></i>
                                            Heure de départ <span class="required">*</span>
                                        </label>
                                        <input type="time" name="heure_fin" id="heure_fin" class="form-control"
                                               value="{{ old('heure_fin') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION CHAMBRE --}}
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-door-open-fill"></i> Chambre
                            </div>

                            {{-- TYPE DE CHAMBRE --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-house-fill text-muted"></i>
                                    Type de chambre <span class="required">*</span>
                                </label>
                                <select id="type_chambre" name="type_chambre_id" class="form-select" required>
                                    <option value="">-- Choisir un type --</option>
                                    @foreach($datas as $data)
                                        <option value="{{ $data->id }}" {{ old('type_chambre_id') == $data->id ? 'selected' : '' }}>
                                            {{ $data->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- CHAMBRE --}}
                            <div class="mb-0">
                                <label class="form-label">
                                    <i class="bi bi-door-open-fill text-muted"></i>
                                    Chambre <span class="required">*</span>
                                </label>
                                <select name="chambre_id" id="chambre" class="form-select" required>
                                    <option value="">-- Choisir les dates et le type d'abord --</option>
                                </select>
                            </div>
                        </div>

                        {{-- RECAP PRIX --}}
                        <div class="price-recap">
                            <div class="recap-grid">
                                <div class="recap-item">
                                    <div class="recap-label" id="recap_label_duree">Nuits</div>
                                    <div class="recap-value" id="jours">0</div>
                                </div>
                                <div class="recap-item">
                                    <div class="recap-label">Prix unitaire</div>
                                    <div class="recap-value" id="prix">0 F</div>
                                </div>
                                <div class="recap-item">
                                    <div class="recap-label">Total</div>
                                    <div class="recap-value total-value" id="total">0 F</div>
                                </div>
                            </div>
                            <div id="message_erreur" class="text-danger"></div>
                        </div>

                        {{-- BOUTONS --}}
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn-create">
                                <i class="bi bi-check-lg"></i> Créer la réservation
                            </button>
                            <a href="{{ route('admin.reservations.index') }}" class="btn-cancel">
                                <i class="bi bi-x-lg"></i> Annuler
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- SIDEBAR INFO --}}
        <div class="col-lg-4">
            <div class="info-sidebar">
                <div class="card-body">

                    <h6>
                        <i class="bi bi-list-check"></i>
                        Étapes à suivre
                    </h6>

                    <ul class="steps-list">
                        <li>
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <strong>Choisir le client</strong>
                                <span>Sélectionnez le client pour qui la réservation est effectuée</span>
                            </div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <strong>Type de réservation</strong>
                                <span>Séjour (nuitée) ou passage (à l'heure)</span>
                            </div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <strong>Dates & horaires</strong>
                                <span>Définissez la période de séjour ou les heures de passage</span>
                            </div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <strong>Chambre disponible</strong>
                                <span>Sélectionnez le type puis la chambre disponible</span>
                            </div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">
                                <strong>Vérifier et créer</strong>
                                <span>Vérifiez le récap prix et confirmez la création</span>
                            </div>
                        </li>
                    </ul>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Flatpickr JS --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

<script>
    const tarifs = @json($tarifs ?? []);
    const urlChambres = "{{ route('admin.reservations.chambres-disponibles') }}";
    const urlDatesRes = "{{ route('admin.reservations.dates-reservees') }}";

    document.addEventListener('DOMContentLoaded', function () {

        const typeReservation = document.getElementById('type_reservation');
        const typeChambre     = document.getElementById('type_chambre');
        const chambreSelect   = document.getElementById('chambre');
        const blocDateFin     = document.getElementById('bloc_date_fin');
        const blocHeures      = document.getElementById('bloc_heures');
        const heureDebut      = document.getElementById('heure_debut');
        const heureFin        = document.getElementById('heure_fin');
        const joursEl         = document.getElementById('jours');
        const heuresEl        = document.getElementById('heures_calc');
        const prixEl          = document.getElementById('prix');
        const totalEl         = document.getElementById('total');
        const message         = document.getElementById('message_erreur');
        const recapSejour     = document.getElementById('recap_sejour');
        const recapPassage    = document.getElementById('recap_passage');
        const recapLabelDuree = document.getElementById('recap_label_duree');

        // ── Flatpickr instances
        let fpDebut = flatpickr('#date_debut', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            onChange: function(dates, dateStr) {
                if (!isPassage()) {
                    fpFin.set('minDate', dateStr);
                }
                triggerUpdate();
            }
        });
        let fpFin = flatpickr('#date_fin', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            onChange: function() {
                triggerUpdate();
            }
        });

        // ── Helpers
        function isPassage() {
            const opt = typeReservation.selectedOptions[0];
            return opt && opt.dataset.libelle === 'passage';
        }
        function getDateDebut() { return document.getElementById('date_debut').value; }
        function getDateFin()   { return document.getElementById('date_fin').value; }

        function resetChambres(msg = '-- Choisir --') {
            chambreSelect.innerHTML = `<option value="">${msg}</option>`;
        }

        // ── Affichage conditionnel passage / séjour
        function toggleModePassage() {
            if (isPassage()) {
                blocDateFin.classList.add('d-none');
                blocHeures.classList.remove('d-none');
                recapLabelDuree.innerText = 'Heures';
                document.querySelector('[name="date_fin"]').removeAttribute('required');
                heureDebut.setAttribute('required', 'required');
                heureFin.setAttribute('required', 'required');

                // Synchronise date_fin = date_debut
                if (getDateDebut()) {
                    fpFin.setDate(getDateDebut());
                }
            } else {
                blocDateFin.classList.remove('d-none');
                blocHeures.classList.add('d-none');
                recapLabelDuree.innerText = 'Nuits';
                document.querySelector('[name="date_fin"]').setAttribute('required', 'required');
                heureDebut.removeAttribute('required');
                heureFin.removeAttribute('required');
            }
        }

        // ── Chargement des chambres disponibles
        function loadChambres() {
            const dateDebut = getDateDebut();
            const passage   = isPassage();

            if (!dateDebut || !typeChambre.value) {
                resetChambres('-- Choisir les dates et le type d\'abord --');
                return;
            }
            if (!passage && !getDateFin()) {
                resetChambres('-- Choisir les dates d\'abord --');
                return;
            }
            if (!passage && getDateFin() <= dateDebut) {
                resetChambres('-- Dates invalides --');
                return;
            }

            chambreSelect.innerHTML = `<option>Chargement...</option>`;

            let url = `${urlChambres}?date_debut=${dateDebut}&type_chambre_id=${typeChambre.value}&is_passage=${passage ? 1 : 0}`;
            if (!passage) url += `&date_fin=${getDateFin()}`;

            fetch(url)
                .then(res => {
                    if (!res.ok) throw new Error(`Erreur ${res.status}`);
                    return res.json();
                })
                .then(data => {
                    chambreSelect.innerHTML = `<option value="">-- Choisir --</option>`;
                    if (!data.length) {
                        resetChambres('Aucune chambre disponible');
                        return;
                    }
                    data.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.id;
                        opt.textContent = `Chambre ${c.numero}`;
                        chambreSelect.appendChild(opt);
                    });
                })
                .catch(() => resetChambres('Erreur de chargement'));
        }

        // ── Griser les dates réservées selon la chambre choisie
        function updateDatesGrisees() {
            const chambreId = chambreSelect.value;
            if (!chambreId) {
                fpDebut.set('disable', []);
                fpFin.set('disable', []);
                return;
            }

            fetch(`${urlDatesRes}?chambre_id=${chambreId}`)
                .then(res => res.json())
                .then(plages => {
                    fpDebut.set('disable', plages);
                    fpFin.set('disable', plages);
                })
                .catch(() => {});
        }

        // ── Calcul du prix
        function calculerPrix() {
            message.innerText = '';

            if (!typeChambre.value || !typeReservation.value) return;

            const tarif = tarifs.find(t =>
                t.type_chambre_id == typeChambre.value &&
                t.type_reservation_id == typeReservation.value
            );

            if (!tarif) {
                message.innerText = 'Tarif non défini pour cette combinaison.';
                prixEl.innerText = '0 F';
                totalEl.innerText = '0 F';
                return;
            }

            if (isPassage()) {
                if (!heureDebut.value || !heureFin.value) return;

                const h1    = heureDebut.value.split(':').map(Number);
                const h2    = heureFin.value.split(':').map(Number);
                const diff  = (h2[0] * 60 + h2[1]) - (h1[0] * 60 + h1[1]);
                const heures = diff / 60;

                if (heures <= 0) {
                    message.innerText = 'L\'heure de départ doit être après l\'heure d\'arrivée.';
                    return;
                }

                joursEl.innerText   = heures.toFixed(1);
                prixEl.innerText    = Number(tarif.prix).toLocaleString() + ' F';
                totalEl.innerText   = Number(Math.round(heures * tarif.prix)).toLocaleString() + ' F';

            } else {
                const dateDebut = getDateDebut();
                const dateFin   = getDateFin();
                if (!dateDebut || !dateFin) return;

                const nuits = (new Date(dateFin) - new Date(dateDebut)) / (1000 * 60 * 60 * 24);
                if (nuits <= 0) {
                    message.innerText = 'Dates invalides.';
                    return;
                }

                joursEl.innerText   = nuits;
                prixEl.innerText    = Number(tarif.prix).toLocaleString() + ' F';
                totalEl.innerText   = Number(nuits * tarif.prix).toLocaleString() + ' F';
            }
        }

        // ── Déclencheur global
        function triggerUpdate() {
            if (isPassage()) {
                fpFin.setDate(getDateDebut());
            }
            loadChambres();
            calculerPrix();
        }

        // ── Events
        typeReservation.addEventListener('change', () => {
            toggleModePassage();
            triggerUpdate();
        });

        typeChambre.addEventListener('change', triggerUpdate);
        chambreSelect.addEventListener('change', () => {
            updateDatesGrisees();
            calculerPrix();
        });

        heureDebut.addEventListener('change', calculerPrix);
        heureFin.addEventListener('change', calculerPrix);

        // Init
        toggleModePassage();
    });
</script>

@endsection