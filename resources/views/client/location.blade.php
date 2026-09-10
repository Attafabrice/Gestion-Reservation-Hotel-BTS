@extends('layouts.client')

@section('title', 'Localisation - Grandoria')

@section('client-content')

<style>
/* ============================================
   THEME GRANDORIA - LOCALISATION
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

/* ===== SECTION ===== */
.location {
    padding: 90px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
    position: relative;
    overflow: hidden;
}

.location::before {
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

.location .container {
    position: relative;
    z-index: 1;
}

/* ===== TITRE SECTION ===== */
.location .section-title span {
    color: #436e62;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 10px;
}

.location .section-title h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 12px;
}

.location .section-title p {
    color: #6c757d;
    font-size: 1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== MAP CONTAINER ===== */
.location .map-container {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(67, 110, 98, 0.15);
    border: 5px solid #ffffff;
    transition: all 0.4s ease;
    height: 100%;
    min-height: 480px;
}

.location .map-container:hover {
    box-shadow: 0 20px 55px rgba(67, 110, 98, 0.25);
    transform: translateY(-3px);
}

.location .map-container iframe {
    width: 100%;
    height: 100%;
    min-height: 480px;
    border: 0;
    display: block;
    border-radius: 15px;
}

/* ===== CARTE INFOS ===== */
.location .info-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 35px 30px;
    box-shadow: 0 10px 40px rgba(67, 110, 98, 0.1);
    height: 100%;
    display: flex;
    flex-direction: column;
    border: none;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.location .info-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #436e62 0%, #345b50 100%);
}

.location .info-card:hover {
    box-shadow: 0 20px 50px rgba(67, 110, 98, 0.18);
    transform: translateY(-5px);
}

/* Header avec logo/icône */
.location .info-card .card-header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.8rem;
    margin-bottom: 20px;
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.3);
    transition: all 0.3s ease;
}

.location .info-card:hover .card-header-icon {
    transform: scale(1.08) rotate(-5deg);
}

.location .info-card h4 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.5rem;
    margin-bottom: 8px;
}

.location .info-card .card-subtitle {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 25px;
}

/* Items de contact */
.location .contact-item {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    padding: 15px 0;
    border-bottom: 1px dashed #e9ecef;
}

.location .contact-item:last-of-type {
    border-bottom: none;
}

.location .contact-item .item-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    background: #eef2f0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #436e62;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.location .contact-item:hover .item-icon {
    background: #436e62;
    color: #ffffff;
    transform: scale(1.08);
}

.location .contact-item .item-content {
    flex: 1;
}

.location .contact-item .item-label {
    color: #345b50;
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.location .contact-item .item-value {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0;
}

.location .contact-item .item-value a {
    color: #436e62;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.location .contact-item .item-value a:hover {
    color: #345b50;
    text-decoration: underline;
}

/* Bloc heures */
.location .hours-highlight {
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    border-radius: 12px;
    padding: 18px 20px;
    margin: 20px 0;
    border-left: 4px solid #436e62;
    display: flex;
    align-items: center;
    gap: 15px;
}

.location .hours-highlight i {
    font-size: 1.8rem;
    color: #436e62;
}

.location .hours-highlight .hours-text strong {
    color: #345b50;
    font-size: 1.05rem;
    display: block;
    font-weight: 800;
}

.location .hours-highlight .hours-text span {
    color: #6c757d;
    font-size: 0.85rem;
}

/* Bouton Google Maps */
.location .btn-maps {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-top: auto;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.25);
}

.location .btn-maps::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.location .btn-maps:hover::after {
    left: 100%;
}

.location .btn-maps:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(52, 91, 80, 0.4);
}

.location .btn-maps i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.location .btn-maps:hover i {
    transform: translateX(5px) rotate(-10deg);
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .location .section-title h2 {
        font-size: 2rem;
    }
    .location .map-container,
    .location .map-container iframe {
        min-height: 380px;
    }
    .location .info-card {
        margin-top: 30px;
    }
}

@media (max-width: 768px) {
    .location {
        padding: 60px 0;
    }
    .location .section-title h2 {
        font-size: 1.7rem;
    }
    .location .map-container,
    .location .map-container iframe {
        min-height: 300px;
    }
    .location .info-card {
        padding: 28px 22px;
    }
    .location .info-card h4 {
        font-size: 1.3rem;
    }
}
</style>

<section class="location section">
    <div class="container" data-aos="fade-up">

        <!-- TITRE -->
        <div class="section-title text-center mb-5">
            <span>Nous trouver</span>
            <h2>Localisation de l'hôtel</h2>
            <p>Retrouvez-nous facilement et planifiez votre visite</p>
        </div>

        <div class="row g-4 align-items-stretch">

            <!-- CARTE -->
            <div class="col-lg-8" data-aos="zoom-in">
                <div class="map-container">
                    <iframe
                        src="https://maps.google.com/maps?q=Cocody%2C%20Abidjan&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Localisation Grandoria Hotel - Cocody, Abidjan">
                    </iframe>
                </div>
            </div>

            <!-- INFOS -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="info-card">

                    <!-- Icône header -->
                    <div class="card-header-icon">
                        <i class="bi bi-building-fill"></i>
                    </div>

                    <h4>Grandoria Hotel</h4>
                    <p class="card-subtitle">Hôtel de luxe au cœur d'Abidjan</p>

                    <!-- Adresse -->
                    <div class="contact-item">
                        <div class="item-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-label">Adresse</div>
                            <p class="item-value">Cocody, Abidjan<br>Côte d'Ivoire</p>
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="contact-item">
                        <div class="item-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-label">Téléphone</div>
                            <p class="item-value">
                                <a href="tel:+2250700000000">+225 07 00 00 00 00</a>
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-item">
                        <div class="item-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-label">Email</div>
                            <p class="item-value">
                                <a href="mailto:contact@grandoria.com">contact@grandoria.com</a>
                            </p>
                        </div>
                    </div>

                    <!-- Bloc heures -->
                    <div class="hours-highlight">
                        <i class="bi bi-clock-fill"></i>
                        <div class="hours-text">
                            <strong>24h / 24 - 7j / 7</strong>
                            <span>Nous sommes toujours disponibles</span>
                        </div>
                    </div>

                    <!-- Bouton Google Maps -->
                    <a href="https://www.google.com/maps?q=Cocody,Abidjan"
                       target="_blank"
                       rel="noopener"
                       class="btn-maps">
                        <i class="bi bi-map-fill"></i>
                        Voir sur Google Maps
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection