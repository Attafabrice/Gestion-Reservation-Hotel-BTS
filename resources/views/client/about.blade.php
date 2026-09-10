@extends('layouts.client')

@section('title', 'À propos - Grandoria')

@section('client-content')

<style>
/* ============================================
   THEME GRANDORIA - ABOUT
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

/* ===== HERO ABOUT ===== */
.about-hero {
    padding: 90px 0 70px;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
    position: relative;
    overflow: hidden;
    text-align: center;
}

.about-hero::before {
    content: '';
    position: absolute;
    top: -120px;
    right: -120px;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.about-hero::after {
    content: '';
    position: absolute;
    bottom: -150px;
    left: -100px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.about-hero .container {
    position: relative;
    z-index: 1;
}

.about-hero .hero-label {
    display: inline-block;
    color: #436e62;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 15px;
}

.about-hero h1 {
    color: #345b50;
    font-weight: 800;
    font-size: 3rem;
    margin-bottom: 20px;
    line-height: 1.2;
}

.about-hero .lead {
    color: #6c757d;
    font-size: 1.15rem;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.7;
}

/* ===== SECTION STORY ===== */
.about-story {
    padding: 90px 0;
    background: #ffffff;
}

.about-story .story-image {
    position: relative;
    padding: 15px;
}

.about-story .story-image img {
    width: 100%;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(67, 110, 98, 0.2);
    transition: transform 0.4s ease;
}

.about-story .story-image img:hover {
    transform: scale(1.02);
}

/* Badge décoratif sur l'image */
.about-story .story-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 120px;
    height: 120px;
    border-top: 4px solid #436e62;
    border-left: 4px solid #436e62;
    border-radius: 18px 0 0 0;
    pointer-events: none;
}

.about-story .story-image::before {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 120px;
    height: 120px;
    border-bottom: 4px solid #436e62;
    border-right: 4px solid #436e62;
    border-radius: 0 0 18px 0;
    pointer-events: none;
}

.about-story h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.3rem;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 15px;
}

.about-story h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 70px;
    height: 4px;
    background: #436e62;
    border-radius: 2px;
}

.about-story p {
    color: #6c757d;
    line-height: 1.9;
    font-size: 1rem;
    margin-bottom: 18px;
}

.about-story p:first-of-type {
    color: #436e62;
    font-weight: 600;
    font-size: 1.08rem;
}

/* ===== SECTION STATS ===== */
.about-stats {
    padding: 80px 0;
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    position: relative;
    overflow: hidden;
}

.about-stats::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.05) 0%, transparent 70%);
    border-radius: 50%;
}

.about-stats .container {
    position: relative;
    z-index: 1;
}

.about-stats .stat-box {
    text-align: center;
    padding: 35px 20px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.about-stats .stat-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #436e62;
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.about-stats .stat-box:hover::before {
    transform: scaleX(1);
}

.about-stats .stat-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(67, 110, 98, 0.2);
}

.about-stats .stat-box h2 {
    color: #436e62;
    font-size: 2.8rem;
    font-weight: 800;
    margin-bottom: 8px;
    line-height: 1;
}

.about-stats .stat-box p {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

/* ===== SECTION SERVICES ===== */
.about-services {
    padding: 90px 0;
    background: #ffffff;
}

.about-services .section-title {
    text-align: center;
    margin-bottom: 55px;
}

.about-services .section-title span {
    color: #436e62;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 10px;
}

.about-services .section-title h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.about-services .section-title p {
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
}

.about-services .service-card {
    background: #f8f9fa;
    padding: 40px 25px;
    border-radius: 16px;
    text-align: center;
    height: 100%;
    transition: all 0.4s ease;
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
}

.about-services .service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%) scaleX(0);
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    transition: transform 0.4s ease;
    z-index: 0;
}

.about-services .service-card:hover::before {
    transform: translateX(-50%) scaleX(1);
}

.about-services .service-card > * {
    position: relative;
    z-index: 1;
    transition: color 0.3s ease;
}

.about-services .service-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.15);
    transition: all 0.4s ease;
}

.about-services .service-card:hover .service-icon {
    transform: scale(1.1) rotate(360deg);
    background: #ffffff;
}

.about-services .service-icon i {
    color: #436e62;
    font-size: 2.2rem;
    transition: color 0.3s ease;
}

.about-services .service-card h5 {
    color: #345b50;
    font-weight: 700;
    font-size: 1.05rem;
    margin: 0;
    transition: color 0.3s ease;
}

.about-services .service-card:hover h5 {
    color: #ffffff;
}

.about-services .service-card p {
    color: #6c757d;
    font-size: 0.85rem;
    margin-top: 10px;
    margin-bottom: 0;
    transition: color 0.3s ease;
}

.about-services .service-card:hover p {
    color: rgba(255, 255, 255, 0.85);
}

/* ===== SECTION CTA ===== */
.about-cta {
    padding: 90px 0;
    background: linear-gradient(135deg, #eef2f0 0%, #f8f9fa 100%);
    position: relative;
    overflow: hidden;
}

.about-cta::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -80px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.about-cta .container {
    position: relative;
    z-index: 1;
}

.about-cta .cta-box {
    background: #ffffff;
    padding: 60px 40px;
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(67, 110, 98, 0.15);
    text-align: center;
    border-top: 5px solid #436e62;
    position: relative;
    overflow: hidden;
}

.about-cta .cta-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at top right, rgba(67, 110, 98, 0.04) 0%, transparent 60%);
    pointer-events: none;
}

.about-cta h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.2rem;
    margin-bottom: 15px;
    position: relative;
    z-index: 1;
}

.about-cta p {
    color: #6c757d;
    font-size: 1.05rem;
    margin-bottom: 30px;
    position: relative;
    z-index: 1;
}

.about-cta .btn-cta {
    display: inline-flex;
    align-items: center;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 15px 45px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(67, 110, 98, 0.3);
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.about-cta .btn-cta::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.about-cta .btn-cta:hover::after {
    left: 100%;
}

.about-cta .btn-cta:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(52, 91, 80, 0.45);
}

.about-cta .btn-cta i {
    transition: transform 0.3s ease;
}

.about-cta .btn-cta:hover i {
    transform: translateX(5px);
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .about-hero h1 {
        font-size: 2.4rem;
    }
    .about-story h2 {
        font-size: 1.9rem;
    }
    .about-services .section-title h2 {
        font-size: 2rem;
    }
    .about-cta h2 {
        font-size: 1.8rem;
    }
    .about-story .story-image {
        margin-bottom: 30px;
    }
}

@media (max-width: 768px) {
    .about-hero {
        padding: 60px 0 40px;
    }
    .about-hero h1 {
        font-size: 1.9rem;
    }
    .about-hero .lead {
        font-size: 1rem;
    }
    .about-story,
    .about-services,
    .about-cta {
        padding: 60px 0;
    }
    .about-stats {
        padding: 50px 0;
    }
    .about-stats .stat-box {
        padding: 25px 15px;
    }
    .about-stats .stat-box h2 {
        font-size: 2.2rem;
    }
    .about-services .service-card {
        padding: 30px 20px;
    }
    .about-cta .cta-box {
        padding: 40px 25px;
    }
    .about-cta h2 {
        font-size: 1.5rem;
    }
    .about-cta .btn-cta {
        padding: 13px 32px;
        font-size: 0.9rem;
    }
    .about-story .story-image::before,
    .about-story .story-image::after {
        width: 80px;
        height: 80px;
    }
}
</style>

<!-- HERO ABOUT -->
<section class="about-hero section">
    <div class="container" data-aos="fade-up">

        <span class="hero-label" data-aos="fade-down">Grandoria Hotel</span>
        <h1 data-aos="fade-up" data-aos-delay="100">À propos de nous</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="200">
            Découvrez l'excellence, le confort et le luxe au cœur de notre hôtel.
        </p>

    </div>
</section>


<!-- STORY -->
<section class="about-story section">
    <div class="container">

        <div class="row align-items-center gy-4">

            <!-- IMAGE -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="story-image">
                    <img src="{{ asset('img/showcase-9.webp') }}" class="img-fluid" alt="Notre histoire">
                </div>
            </div>

            <!-- TEXTE -->
            <div class="col-lg-6" data-aos="fade-left">
                <h2>Notre histoire</h2>

                <p>
                    Depuis plusieurs années, notre hôtel offre une expérience unique
                    alliant confort, luxe et sérénité.
                </p>

                <p>
                    Situé dans un cadre exceptionnel, nous mettons tout en œuvre pour
                    offrir à nos clients un séjour inoubliable.
                </p>

                <p>
                    Chaque chambre est conçue pour garantir bien-être et élégance.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- STATS -->
<section class="about-stats section">
    <div class="container" data-aos="fade-up">

        <div class="row gy-4">

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-box">
                    <h2 class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="150"
                        data-purecounter-duration="1">150</h2>
                    <p>Chambres</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-box">
                    <h2 class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="5"
                        data-purecounter-duration="1">5</h2>
                    <p>Étoiles</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-box">
                    <h2 class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="24"
                        data-purecounter-duration="1">24</h2>
                    <p>Service 24/7</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-box">
                    <h2 class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="98"
                        data-purecounter-duration="1">98</h2>
                    <p>Satisfaction %</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- SERVICES -->
<section class="about-services section">
    <div class="container" data-aos="fade-up">

        <div class="section-title">
            <span>Nos services</span>
            <h2>Ce que nous offrons</h2>
            <p>Des équipements de qualité pour un séjour inoubliable</p>
        </div>

        <div class="row gy-4">

            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-wifi"></i>
                    </div>
                    <h5>WiFi Gratuit</h5>
                    <p>Connexion haut débit partout</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <h5>Parking sécurisé</h5>
                    <p>Gardiennage 24/7</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-cup-hot"></i>
                    </div>
                    <h5>Service 24/7</h5>
                    <p>À votre écoute jour et nuit</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-water"></i>
                    </div>
                    <h5>Piscine</h5>
                    <p>Espace détente et bien-être</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section class="about-cta section">
    <div class="container" data-aos="zoom-in">
        <div class="cta-box">
            <h2>Prêt à vivre l'expérience ?</h2>
            <p>Réservez votre chambre dès maintenant et profitez d'un séjour d'exception</p>
            <a href="{{ route('client.gallery') }}" class="btn-cta">
                <i class="bi bi-door-open me-2"></i>Voir les chambres
            </a>
        </div>
    </div>
</section>

@endsection