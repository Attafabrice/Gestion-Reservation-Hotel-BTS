@extends('layouts.client')

@section('title', $chambre->type->libelle . ' - Grandoria')

@section('client-content')

<style>
/* ============================================
   THEME GRANDORIA - DETAIL CHAMBRE
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

/* ===== HERO DETAIL ===== */
.room-detail-hero {
    padding: 60px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
}

.room-detail-hero .main-image img {
    width: 100%;
    height: 450px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(67, 110, 98, 0.2);
    transition: 0.4s ease;
}

.room-detail-hero .main-image img:hover {
    transform: scale(1.02);
}

.room-detail-hero .hero-content h1 {
    color: #345b50;
    font-weight: 700;
    font-size: 2.2rem;
    margin-bottom: 20px;
}

.room-detail-hero .hero-content .lead {
    color: #6c757d;
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 25px;
}

/* ===== FEATURES ===== */
.hero-features {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.hero-features .feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    padding: 12px 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.08);
    border-left: 4px solid #436e62;
    transition: 0.3s ease;
}

.hero-features .feature-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.15);
}

.hero-features .feature-item i {
    color: #436e62;
    font-size: 1.3rem;
}

.hero-features .feature-item span {
    color: #345b50;
    font-weight: 600;
    font-size: 0.95rem;
}

/* ===== BOUTON RESERVER (HERO) ===== */
.detail-link {
    display: inline-block;
    padding: 14px 40px;
    background: #436e62;
    color: #ffffff;
    text-decoration: none;
    border: 2px solid #436e62;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.3);
}

.detail-link:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(52, 91, 80, 0.4);
}

.detail-link i {
    margin-right: 8px;
}

/* ===== AMENITIES ===== */
.room-amenities {
    padding: 70px 0;
    background: #ffffff;
}

.room-amenities .section-title h2 {
    color: #436e62;
    font-weight: 700;
    position: relative;
    display: inline-block;
    padding-bottom: 15px;
}

.room-amenities .section-title h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: #436e62;
    border-radius: 2px;
}

.amenity-box {
    background: #f8f9fa;
    padding: 25px 15px;
    border-radius: 12px;
    margin: 10px 0;
    transition: 0.3s ease;
    border: 1px solid #e9ecef;
    height: 100%;
}

.amenity-box:hover {
    background: #ffffff;
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(67, 110, 98, 0.15);
    border-color: #436e62;
}

.amenity-box i {
    font-size: 2rem;
    color: #436e62;
    display: block;
    margin-bottom: 12px;
}

.amenity-box p {
    color: #345b50;
    font-weight: 600;
    margin: 0;
    font-size: 0.95rem;
}

/* ===== DESCRIPTION ===== */
.room-description {
    padding: 70px 0;
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
}

.room-description h2 {
    color: #436e62;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
    display: inline-block;
    padding-bottom: 15px;
}

.room-description h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: #436e62;
    border-radius: 2px;
}

.room-description p {
    color: #495057;
    font-size: 1.05rem;
    line-height: 1.8;
}

/* ===== CTA (sans fond vert) ===== */
.room-cta {
    padding: 80px 0;
    background: #f8f9fa;
    color: #345b50;
    position: relative;
    overflow: hidden;
    border-top: 1px solid #e9ecef;
}

.room-cta h2 {
    color: #345b50;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
}

.room-cta .cta-subtitle {
    color: #6c757d;
    font-size: 1rem;
    margin-bottom: 25px;
    position: relative;
    z-index: 1;
}

/* Bouton Réserver (auth) */
.room-cta .btn-reserver-cta {
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 14px 45px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
    margin-top: 15px;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.25);
}

.room-cta .btn-reserver-cta:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(52, 91, 80, 0.35);
}

/* Bouton Connexion (guest) */
.room-cta .btn-login-cta {
    background: transparent;
    color: #436e62;
    border: 2px solid #436e62;
    padding: 14px 45px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
    margin-top: 15px;
}

.room-cta .btn-login-cta:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(67, 110, 98, 0.35);
}

.room-cta i {
    margin-right: 8px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .room-detail-hero .main-image img {
        height: 280px;
    }
    .room-detail-hero .hero-content h1 {
        font-size: 1.7rem;
    }
    .hero-features .feature-item {
        padding: 10px 15px;
        font-size: 0.85rem;
    }
    .detail-link {
        padding: 12px 30px;
        font-size: 0.95rem;
    }
    .room-cta h2 {
        font-size: 1.5rem;
    }
    .room-cta .btn-reserver-cta,
    .room-cta .btn-login-cta {
        padding: 12px 30px;
        font-size: 0.9rem;
    }
}
</style>

<!-- HERO DETAIL -->
<section class="room-detail-hero section">
    <div class="container" data-aos="fade-up">
        <div class="row gy-4 align-items-center">
            <!-- IMAGE -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="main-image">
                    <img src="{{ asset('storage/' . $chambre->image) }}"
                         class="img-fluid rounded"
                         alt="{{ $chambre->type->libelle }}">
                </div>
            </div>

            <!-- INFOS -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-content">
                    <h1>{{ $chambre->type->libelle }}</h1>
                    <p class="lead">
                        {{ $chambre->description }}
                    </p>
                    <!-- SPECS -->
                    <div class="hero-features">
                        <div class="feature-item">
                            <i class="bi bi-people"></i>
                            <span>{{ $chambre->capacite ?? '-' }} personnes</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-house"></i>
                            <span>{{ $chambre->surface ?? '-' }} m²</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-layers"></i>
                            <span>Étage {{ $chambre->etage ?? '-' }}</span>
                        </div>
                    </div>
                    <!-- BOUTON RESERVER -->
                    <div class="hero-buttons">
                        <a href="{{ route('client.reservation.create', $chambre->id) }}" class="detail-link">
                            <i class="bi bi-calendar-check"></i> Réserver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AMENITIES -->
<section class="room-amenities section">
    <div class="container" data-aos="fade-up">
        <div class="section-title text-center">
            <h2>Équipements</h2>
        </div>
        <div class="row text-center g-3">
            @if($chambre->type && $chambre->type->equipements)
                @foreach($chambre->type->equipements as $equipement)
                <div class="col-md-3 col-6" data-aos="zoom-in">
                    <div class="amenity-box">
                        <i class="bi bi-check-circle-fill"></i>
                        <p>{{ $equipement }}</p>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <p class="text-muted">Aucun équipement disponible</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- DESCRIPTION -->
<section class="room-description section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Description</h2>
                <p>
                    {{ $chambre->description }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="room-cta section">
    <div class="container text-center" data-aos="zoom-in">

        <h2>Prêt à réserver cette chambre ?</h2>
        <p class="cta-subtitle">
            Profitez d'un séjour inoubliable dès maintenant
        </p>

        @auth
            <a href="{{ route('client.reservation.create', $chambre->id) }}" class="btn-reserver-cta">
                <i class="bi bi-calendar-check"></i> Réserver
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-login-cta">
                <i class="bi bi-box-arrow-in-right"></i> Connectez-vous pour réserver
            </a>
        @endauth

    </div>
</section>

@endsection