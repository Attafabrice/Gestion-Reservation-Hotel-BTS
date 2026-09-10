@extends('layouts.client')

@section('title', 'Réservation - Grandoria')

@section('client-content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
/* ============================================
   THEME GRANDORIA - RESERVATION
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

.reservation-section {
    padding: 70px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
    position: relative;
    overflow: hidden;
}

.reservation-section::before {
    content: '';
    position: absolute;
    top: -120px;
    right: -120px;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.reservation-section .container {
    position: relative;
    z-index: 1;
}

/* ===== TITRE PAGE ===== */
.reservation-section .page-title {
    text-align: center;
    margin-bottom: 45px;
}

.reservation-section .page-title span {
    color: #436e62;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 10px;
}

.reservation-section .page-title h1 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.4rem;
    margin-bottom: 10px;
}

.reservation-section .page-title p {
    color: #6c757d;
    font-size: 1rem;
}

/* ===== CARTE INFO CHAMBRE ===== */
.room-info-card {
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(67, 110, 98, 0.12);
    transition: all 0.4s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 100px;
}

.room-info-card:hover {
    box-shadow: 0 20px 50px rgba(67, 110, 98, 0.2);
    transform: translateY(-5px);
}

.room-info-card .room-image-wrapper {
    position: relative;
    overflow: hidden;
    height: 280px;
}

.room-info-card .room-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.room-info-card:hover .room-image-wrapper img {
    transform: scale(1.05);
}

.room-info-card .room-badge-top {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #436e62;
    color: #ffffff;
    padding: 7px 16px;
    border-radius: 25px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    box-shadow: 0 5px 15px rgba(67, 110, 98, 0.4);
    display: flex;
    align-items: center;
    gap: 6px;
}

.room-info-card .room-badge-top i {
    color: #ffc107;
}

.room-info-card .room-info-content {
    padding: 25px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.room-info-card h4 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.4rem;
    margin-bottom: 12px;
}

.room-info-card .room-description {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.7;
    margin-bottom: 20px;
    flex-grow: 1;
}

.room-info-card .room-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 18px;
    border-top: 1px dashed #e9ecef;
}

.room-info-card .spec-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eef2f0;
    color: #436e62;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.room-info-card .spec-pill i {
    font-size: 0.9rem;
}

/* ===== CARTE FORMULAIRE ===== */
.reservation-form-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(67, 110, 98, 0.12);
    position: relative;
    overflow: hidden;
}

.reservation-form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #436e62 0%, #345b50 100%);
}

.reservation-form-card h3 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.6rem;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.reservation-form-card h3 i {
    color: #436e62;
    font-size: 1.8rem;
}

.reservation-form-card .form-subtitle {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 30px;
}

/* ===== CHAMPS ===== */
.reservation-form-card label {
    color: #345b50;
    font-weight: 700;
    font-size: 0.88rem;
    margin-bottom: 8px;
    display: block;
}

.reservation-form-card .form-control,
.reservation-form-card .form-select {
    border-radius: 10px;
    border: 1px solid #e0e5e3;
    padding: 13px 16px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    color: #345b50;
}

.reservation-form-card .form-control:focus,
.reservation-form-card .form-select:focus {
    border-color: #436e62;
    background: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(67, 110, 98, 0.12);
}

.reservation-form-card .form-control[readonly] {
    background: #eef2f0;
    color: #345b50;
    font-weight: 600;
}

.reservation-form-card .form-control::placeholder {
    color: #adb5bd;
}

/* ===== RECAP PRIX ===== */
.price-recap {
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    border-radius: 14px;
    padding: 22px 25px;
    margin: 25px 0;
    border-left: 4px solid #436e62;
}

.price-recap .recap-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    color: #6c757d;
    font-size: 0.92rem;
    border-bottom: 1px dashed #d5ddd9;
}

.price-recap .recap-line:last-of-type {
    border-bottom: none;
}

.price-recap .recap-line strong {
    color: #345b50;
    font-weight: 700;
    font-size: 1rem;
}

.price-recap .recap-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    margin-top: 10px;
    border-top: 2px solid #436e62;
}

.price-recap .recap-total span:first-child {
    color: #345b50;
    font-weight: 700;
    font-size: 1rem;
}

.price-recap .recap-total strong {
    color: #436e62;
    font-weight: 800;
    font-size: 1.5rem;
}

.price-recap .text-danger {
    color: #dc3545 !important;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 8px;
    display: block;
}

/* ===== BOUTON SUBMIT ===== */
.btn-reserver-submit {
    width: 100%;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 16px 35px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
}

.btn-reserver-submit::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.btn-reserver-submit:hover::after {
    left: 100%;
}

.btn-reserver-submit:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(52, 91, 80, 0.4);
}

.btn-reserver-submit i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.btn-reserver-submit:hover i {
    transform: translateX(5px);
}

/* ===== ALERT CONNEXION ===== */
.alert-login {
    background: #fff8e5;
    border: none;
    border-left: 4px solid #ffc107;
    border-radius: 10px;
    padding: 16px 20px;
    color: #856404;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

.alert-login i {
    color: #ffc107;
    font-size: 1.3rem;
    flex-shrink: 0;
}

/* ===== ALERT ERREURS ===== */
.alert-errors {
    background: #fde8e8;
    border: none;
    border-left: 4px solid #dc3545;
    border-radius: 10px;
    padding: 16px 20px;
    color: #842029;
    font-size: 0.9rem;
    margin-bottom: 25px;
}

.alert-errors ul {
    padding-left: 20px;
    margin: 0;
}

.alert-errors li {
    margin-bottom: 4px;
}

.alert-errors li:last-child {
    margin-bottom: 0;
}

/* ===== ALERT SUCCESS ===== */
.alert-success-custom {
    background: #eef2f0;
    border: none;
    border-left: 4px solid #436e62;
    border-radius: 10px;
    padding: 16px 20px;
    color: #345b50;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 25px;
}

.alert-success-custom i {
    color: #436e62;
    font-size: 1.3rem;
}

/* ===== FLATPICKR CUSTOM ===== */
.flatpickr-calendar {
    border-radius: 12px;
    box-shadow: 0 15px 45px rgba(67, 110, 98, 0.2);
    border: 1px solid #e0e5e3;
    font-family: inherit;
}

.flatpickr-day.selected,
.flatpickr-day.startRange,
.flatpickr-day.endRange {
    background: #436e62;
    border-color: #436e62;
}

.flatpickr-day.selected:hover,
.flatpickr-day.startRange:hover,
.flatpickr-day.endRange:hover {
    background: #345b50;
    border-color: #345b50;
}

.flatpickr-day.today {
    border-color: #436e62;
}

.flatpickr-day.today:hover {
    background: #436e62;
    color: #ffffff;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .reservation-section .page-title h1 {
        font-size: 2rem;
    }
    .room-info-card {
        position: relative;
        top: auto;
        margin-bottom: 30px;
    }
    .reservation-form-card {
        padding: 30px 25px;
    }
    .reservation-form-card h3 {
        font-size: 1.4rem;
    }
}

@media (max-width: 768px) {
    .reservation-section {
        padding: 50px 0;
    }
    .reservation-section .page-title h1 {
        font-size: 1.7rem;
    }
    .reservation-form-card {
        padding: 25px 20px;
    }
    .room-info-card .room-image-wrapper {
        height: 220px;
    }
    .price-recap .recap-total strong {
        font-size: 1.3rem;
    }
    .btn-reserver-submit {
        padding: 14px 25px;
        font-size: 0.95rem;
    }
}
</style>

<section class="reservation-section">
    <div class="container">

        <!-- TITRE PAGE -->
        <div class="page-title" data-aos="fade-up">
            <span>Réservation</span>
            <h1>Finalisez votre réservation</h1>
            <p>Choisissez vos dates et confirmez votre séjour</p>
        </div>

        <div class="row g-4">

            {{-- INFO CHAMBRE --}}
            <div class="col-lg-5" data-aos="fade-right">
                <div class="room-info-card">

                    <div class="room-image-wrapper">
                        <img src="{{ asset('storage/' . $chambre->image) }}" alt="{{ $chambre->type->libelle }}">
                        <div class="room-badge-top">
                            <i class="bi bi-star-fill"></i> Chambre sélectionnée
                        </div>
                    </div>

                    <div class="room-info-content">
                        <h4>{{ $chambre->type->libelle }}</h4>
                        <p class="room-description">{{ $chambre->description }}</p>

                        <div class="room-specs">
                            @if($chambre->capacite)
                            <span class="spec-pill">
                                <i class="bi bi-people-fill"></i> {{ $chambre->capacite }} pers.
                            </span>
                            @endif
                            @if($chambre->surface)
                            <span class="spec-pill">
                                <i class="bi bi-house-fill"></i> {{ $chambre->surface }} m²
                            </span>
                            @endif
                            @if($chambre->etage)
                            <span class="spec-pill">
                                <i class="bi bi-layers-fill"></i> Étage {{ $chambre->etage }}
                            </span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- FORMULAIRE --}}
            <div class="col-lg-7" data-aos="fade-left">
                <div class="reservation-form-card">

                    <h3>
                        <i class="bi bi-calendar-check"></i>
                        Réserver cette chambre
                    </h3>
                    <p class="form-subtitle">Remplissez le formulaire ci-dessous pour finaliser votre réservation</p>

                    @if(session('error'))
                        <div class="alert-errors">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert-errors">
                            <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Erreurs :</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('client.reservation.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="chambre_id" value="{{ $chambre->id }}">
                        <input type="hidden" id="type_chambre_id" value="{{ $chambre->type_chambre_id }}">

                        {{-- TYPE DE CHAMBRE (lecture seule) --}}
                        <div class="mb-3">
                            <label>Type de chambre</label>
                            <input type="text" class="form-control"
                                   value="{{ $chambre->type->libelle }}" readonly>
                        </div>

                        {{-- TYPE DE RESERVATION --}}
                        <div class="mb-3">
                            <label>Type de réservation</label>
                            <select name="type_reservation_id" id="type_reservation" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}"
                                        data-libelle="{{ strtolower($type->libelle) }}"
                                        {{ ($pending['type_reservation_id'] ?? old('type_reservation_id')) == $type->id ? 'selected' : '' }}>
                                        {{ $type->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DATE DEBUT --}}
                        <div class="mb-3">
                            <label>Date d'arrivée</label>
                            <input type="text" name="date_debut" id="date_debut"
                                   class="form-control" placeholder="Choisir une date"
                                   value="{{ $pending['date_debut'] ?? old('date_debut') }}" required>
                        </div>

                        {{-- DATE FIN (cachée pour passage) --}}
                        <div class="mb-3" id="bloc_date_fin">
                            <label>Date de départ</label>
                            <input type="text" name="date_fin" id="date_fin"
                                   class="form-control" placeholder="Choisir une date"
                                   value="{{ $pending['date_fin'] ?? old('date_fin') }}">
                        </div>

                        {{-- HEURES (visibles uniquement pour passage) --}}
                        <div class="mb-3 d-none" id="bloc_heures">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>Heure d'arrivée</label>
                                    <input type="time" name="heure_debut" id="heure_debut"
                                           class="form-control" value="{{ $pending['heure_debut'] ?? old('heure_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label>Heure de départ</label>
                                    <input type="time" name="heure_fin" id="heure_fin"
                                           class="form-control" value="{{ $pending['heure_fin'] ?? old('heure_fin') }}">
                                </div>
                            </div>
                        </div>

                        {{-- RECAP PRIX --}}
                        <div class="price-recap">
                            <div id="recap_sejour">
                                <div class="recap-line">
                                    <span>Nuits</span>
                                    <strong id="jours">0</strong>
                                </div>
                            </div>

                            <div id="recap_passage" class="d-none">
                                <div class="recap-line">
                                    <span>Heures</span>
                                    <strong id="heures_calc">0</strong>
                                </div>
                            </div>

                            <div class="recap-line">
                                <span>Prix unitaire</span>
                                <strong><span id="prix">0</span> FCFA</strong>
                            </div>

                            <div class="recap-total">
                                <span>Total à payer</span>
                                <strong><span id="total">0</span> FCFA</strong>
                            </div>

                            <div id="message_erreur" class="text-danger"></div>
                        </div>

                        @auth
                            <button type="submit" class="btn-reserver-submit">
                                Confirmer la réservation <i class="bi bi-arrow-right"></i>
                            </button>
                        @else
                            <div class="alert-login">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>Vous devez être connecté pour confirmer votre réservation.</span>
                            </div>
                            <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="btn-reserver-submit">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Se connecter pour réserver
                            </a>
                        @endauth

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

<script>
    const tarifs      = @json($tarifs);
    const chambreId   = {{ $chambre->id }};
    const urlDatesRes = "{{ route('client.reservation.dates-reservees') }}";

    // Valeurs injectées depuis PHP
    const valDateDebut  = "{{ $pending['date_debut']          ?? old('date_debut') }}";
    const valDateFin    = "{{ $pending['date_fin']            ?? old('date_fin') }}";
    const valTypeRes    = "{{ $pending['type_reservation_id'] ?? old('type_reservation_id') }}";
    const valHeureDebut = "{{ $pending['heure_debut']         ?? old('heure_debut') }}";
    const valHeureFin   = "{{ $pending['heure_fin']           ?? old('heure_fin') }}";

    document.addEventListener('DOMContentLoaded', function () {

        const typeReservation = document.getElementById('type_reservation');
        const heureDebut      = document.getElementById('heure_debut');
        const heureFin        = document.getElementById('heure_fin');
        const blocDateFin     = document.getElementById('bloc_date_fin');
        const blocHeures      = document.getElementById('bloc_heures');
        const joursEl         = document.getElementById('jours');
        const heuresEl        = document.getElementById('heures_calc');
        const prixEl          = document.getElementById('prix');
        const totalEl         = document.getElementById('total');
        const message         = document.getElementById('message_erreur');
        const recapSejour     = document.getElementById('recap_sejour');
        const recapPassage    = document.getElementById('recap_passage');

        // Pré-remplir le select type_reservation
        if (valTypeRes) {
            typeReservation.value = valTypeRes;
        }

        // Pré-remplir les heures
        if (valHeureDebut) heureDebut.value = valHeureDebut;
        if (valHeureFin)   heureFin.value   = valHeureFin;

        // ── Flatpickr
        let fpDebut = flatpickr('#date_debut', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            defaultDate: valDateDebut || null,
            onChange: function(dates, dateStr) {
                if (!isPassage()) {
                    fpFin.set('minDate', dateStr);
                }
                calculerPrix();
            }
        });

        let fpFin = flatpickr('#date_fin', {
            locale: 'fr',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            disableMobile: true,
            defaultDate: valDateFin || null,
            onChange: calculerPrix
        });

        // ── Charger et griser les dates réservées
        fetch(`${urlDatesRes}?chambre_id=${chambreId}`)
            .then(res => res.json())
            .then(plages => {
                fpDebut.set('disable', plages);
                fpFin.set('disable', plages);
            })
            .catch(() => {});

        // ── Helpers
        function isPassage() {
            const opt = typeReservation.selectedOptions[0];
            return opt && opt.dataset.libelle === 'passage';
        }
        function getDateDebut() { return document.getElementById('date_debut').value; }
        function getDateFin()   { return document.getElementById('date_fin').value; }

        // ── Affichage conditionnel passage / séjour
        function toggleModePassage() {
            if (isPassage()) {
                blocDateFin.classList.add('d-none');
                blocHeures.classList.remove('d-none');
                recapSejour.classList.add('d-none');
                recapPassage.classList.remove('d-none');
                document.querySelector('[name="date_fin"]').removeAttribute('required');
                heureDebut.setAttribute('required', 'required');
                heureFin.setAttribute('required', 'required');
                if (getDateDebut()) fpFin.setDate(getDateDebut());
            } else {
                blocDateFin.classList.remove('d-none');
                blocHeures.classList.add('d-none');
                recapSejour.classList.remove('d-none');
                recapPassage.classList.add('d-none');
                document.querySelector('[name="date_fin"]').setAttribute('required', 'required');
                heureDebut.removeAttribute('required');
                heureFin.removeAttribute('required');
            }
        }

        // ── Calcul du prix
        function calculerPrix() {
            message.innerText = '';
            if (!typeReservation.value) return;
            const tarif = tarifs.find(t => t.type_reservation_id == typeReservation.value);
            if (!tarif) {
                message.innerText = 'Tarif non disponible pour cette combinaison.';
                return;
            }
            if (isPassage()) {
                if (!heureDebut.value || !heureFin.value) return;
                const h1     = heureDebut.value.split(':').map(Number);
                const h2     = heureFin.value.split(':').map(Number);
                const heures = ((h2[0] * 60 + h2[1]) - (h1[0] * 60 + h1[1])) / 60;

                if (heures <= 0) {
                    message.innerText = "L'heure de départ doit être après l'heure d'arrivée.";
                    return;
                }
                heuresEl.innerText = heures.toFixed(1);
                prixEl.innerText   = Number(tarif.prix).toLocaleString();
                totalEl.innerText  = Number(Math.round(heures * tarif.prix)).toLocaleString();

            } else {
                const dateDebut = getDateDebut();
                const dateFin   = getDateFin();
                if (!dateDebut || !dateFin) return;

                const nuits = (new Date(dateFin) - new Date(dateDebut)) / (1000 * 60 * 60 * 24);
                if (nuits <= 0) {
                    message.innerText = 'Dates invalides.';
                    return;
                }
                joursEl.innerText  = nuits;
                prixEl.innerText   = Number(tarif.prix).toLocaleString();
                totalEl.innerText  = Number(nuits * tarif.prix).toLocaleString();
            }
        }

        // ── Events
        typeReservation.addEventListener('change', () => {
            toggleModePassage();
            calculerPrix();
        });
        heureDebut.addEventListener('change', calculerPrix);
        heureFin.addEventListener('change', calculerPrix);

        // ── Init
        toggleModePassage();
        calculerPrix();
    });
</script>

@endsection