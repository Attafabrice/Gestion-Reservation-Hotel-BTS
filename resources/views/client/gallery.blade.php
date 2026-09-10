@extends('layouts.client')

@section('title', 'Nos chambres - Grandoria')

@section('client-content')

<section class="rooms section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container" data-aos="fade-up">

        <!-- TITRE DE SECTION -->
        <div class="section-title text-center mb-5">
            <h2 style="color: #436e62; font-weight: 700;">Nos Chambres</h2>
            <p style="color: #6c757d;">Découvrez nos chambres confortables et élégantes</p>
        </div>

        <!-- FORMULAIRE DE FILTRE -->
        <form method="GET" action="{{ route('client.gallery') }}" class="mb-5 filter-form">
            <div class="row g-3 align-items-center">
                <!-- CAPACITE -->
                <div class="col-md-4">
                    <input type="number"
                        name="capacite"
                        class="form-control"
                        placeholder="Capacité (ex: 2)"
                        value="{{ request('capacite') }}"
                        style="border-radius: 8px; border: 1px solid #ced4da; padding: 12px 15px;">
                </div>
                <!-- TYPE CHAMBRE -->
                <div class="col-md-4">
                    <select name="type" class="form-control"
                        style="border-radius: 8px; border: 1px solid #ced4da; padding: 12px 15px;">
                        <option value="">Type de chambre</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}"
                                {{ request('type') == $type->id ? 'selected' : '' }}>
                                {{ $type->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <!-- BOUTON FILTRER -->
                <div class="col-md-4">
                    <button type="submit" class="btn btn-filtrer w-100">
                        <i class="bi bi-funnel me-2"></i>Filtrer
                    </button>
                </div>
            </div>
        </form>

        <!-- LISTE DES CHAMBRES -->
        <div class="row g-4">

            @forelse($chambres as $chambre)
            <div class="col-lg-4 col-md-6" data-aos="zoom-in">
                <div class="room-card">

                    <!-- IMAGE -->
                    <div class="room-image">
                        <img src="{{ $chambre->image ? asset('storage/'.$chambre->image) : asset('img/default-room.jpg') }}"
                            alt="{{ $chambre->type->libelle ?? 'Chambre' }}">
                        <!-- BADGE CAPACITE -->
                        <span class="room-badge">
                            <i class="bi bi-people"></i> {{ $chambre->capacite ?? '-' }} pers.
                        </span>
                    </div>

                    <!-- CONTENU -->
                    <div class="room-content">

                        <h4>{{ $chambre->type->libelle ?? 'Type inconnu' }}</h4>

                        <p class="room-desc">
                            {{ \Illuminate\Support\Str::limit($chambre->description, 80) }}
                        </p>

                        <!-- CARACTERISTIQUES -->
                        <div class="room-features">
                            <span><i class="bi bi-people"></i> {{ $chambre->capacite ?? '-' }}</span>
                            <span><i class="bi bi-house"></i> {{ $chambre->surface ?? '-' }} m²</span>
                        </div>

                        <hr class="room-divider">

                        <!-- BOUTONS -->
                        <div class="d-flex justify-content-between gap-2">

                            <!-- BOUTON VOIR DETAIL -->
                            <a href="{{ route('client.room.room-details', $chambre->id) }}"
                                class="btn btn-sm flex-fill btn-detail">
                                <i class="bi bi-eye me-1"></i> Voir détail
                            </a>

                            <!-- BOUTON RESERVER -->
                            <a href="{{ route('client.reservation.create', $chambre->id) }}"
                                class="btn btn-sm flex-fill btn-reserver">
                                <i class="bi bi-calendar-check me-1"></i> Réserver
                            </a>

                        </div>

                    </div>

                </div>
            </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-door-closed empty-icon"></i>
                    <p class="empty-text">Aucune chambre disponible</p>
                </div>
            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $chambres->links() }}
        </div>

    </div>
</section>

<style>
/* ============================================
   STYLES GALERIE - THEME GRANDORIA
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

.rooms {
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
}

/* ===== FILTRE ===== */
.rooms .filter-form {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.08);
}

.rooms .filter-form .form-control:focus {
    border-color: #436e62;
    box-shadow: 0 0 0 0.2rem rgba(67, 110, 98, 0.15);
}

.rooms .btn-filtrer {
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    border-radius: 8px;
    padding: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.rooms .btn-filtrer:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(67, 110, 98, 0.3);
}

/* ===== CARTE CHAMBRE ===== */
.rooms .room-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.rooms .room-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(67, 110, 98, 0.2);
}

/* ===== IMAGE ===== */
.rooms .room-image {
    position: relative;
    overflow: hidden;
    height: 220px;
}

.rooms .room-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.rooms .room-card:hover .room-image img {
    transform: scale(1.05);
}

/* ===== BADGE CAPACITE ===== */
.rooms .room-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #436e62;
    color: #ffffff;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(67, 110, 98, 0.3);
}

/* ===== CONTENU ===== */
.rooms .room-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.rooms .room-content h4 {
    color: #345b50;
    font-weight: 700;
    margin-bottom: 10px;
}

.rooms .room-desc {
    color: #6c757d;
    font-size: 14px;
    line-height: 1.6;
    flex-grow: 1;
}

.rooms .room-features {
    display: flex;
    gap: 15px;
    font-size: 13px;
    color: #436e62;
    margin-bottom: 10px;
}

.rooms .room-divider {
    border-color: #e9ecef;
    margin: 15px 0;
}

/* ============================================
   BOUTON VOIR DETAIL - Animation
   ============================================ */
.rooms .btn-detail {
    border: 2px solid #436e62;
    color: #436e62;
    background: transparent;
    border-radius: 8px;
    font-weight: 600;
    padding: 8px 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* Effet de remplissage glissant */
.rooms .btn-detail::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: #436e62;
    transition: left 0.3s ease;
    z-index: -1;
}

.rooms .btn-detail:hover::before {
    left: 0;
}

.rooms .btn-detail:hover {
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(67, 110, 98, 0.35);
}

.rooms .btn-detail:active {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(67, 110, 98, 0.3);
}

/* Animation de l'icône au survol */
.rooms .btn-detail i {
    transition: transform 0.3s ease;
}

.rooms .btn-detail:hover i {
    transform: scale(1.2);
}

/* ============================================
   BOUTON RESERVER - Animation
   ============================================ */
.rooms .btn-reserver {
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    border-radius: 8px;
    font-weight: 600;
    padding: 8px 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* Effet de brillance au survol */
.rooms .btn-reserver::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.rooms .btn-reserver:hover::after {
    left: 100%;
}

.rooms .btn-reserver:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(52, 91, 80, 0.4);
}

.rooms .btn-reserver:active {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(52, 91, 80, 0.3);
}

/* Animation de l'icône au survol */
.rooms .btn-reserver i {
    transition: transform 0.3s ease;
}

.rooms .btn-reserver:hover i {
    transform: rotate(-10deg) scale(1.15);
}

/* ===== VIDE ===== */
.rooms .empty-icon {
    font-size: 48px;
    color: #436e62;
}

.rooms .empty-text {
    margin-top: 15px;
    color: #6c757d;
    font-size: 18px;
}

/* ===== PAGINATION ===== */
.rooms .pagination {
    gap: 5px;
}

.rooms .pagination .page-link {
    color: #436e62;
    border: 1px solid #436e62;
    border-radius: 8px;
    padding: 8px 14px;
    margin: 0 3px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.rooms .pagination .page-link:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(67, 110, 98, 0.25);
}

.rooms .pagination .page-item.active .page-link {
    background: #436e62;
    border-color: #436e62;
    color: #ffffff;
}

.rooms .pagination .page-item.disabled .page-link {
    color: #adb5bd;
    border-color: #dee2e6;
    transform: none;
    box-shadow: none;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .rooms .room-content {
        padding: 15px;
    }
    .rooms .filter-form {
        padding: 15px;
    }
    .rooms .btn-detail,
    .rooms .btn-reserver {
        font-size: 0.8rem;
        padding: 7px 8px;
    }
}
</style>

@endsection