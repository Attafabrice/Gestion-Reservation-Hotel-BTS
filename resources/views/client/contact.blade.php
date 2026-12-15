@extends('layouts.client')

@section('title', 'Contact - Grandoria')

@section('client-content')

<style>
/* ============================================
   THEME GRANDORIA - CONTACT
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

/* ===== SECTION ===== */
.contact {
    padding: 90px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
    position: relative;
    overflow: hidden;
}

.contact::before {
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

.contact .container {
    position: relative;
    z-index: 1;
}

/* ===== TITRE SECTION ===== */
.contact .section-title {
    margin-bottom: 50px;
}

.contact .section-title span {
    color: #436e62;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 10px;
}

.contact .section-title h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 12px;
}

.contact .section-title p {
    color: #6c757d;
    font-size: 1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== CARTE FORMULAIRE ===== */
.contact .contact-card {
    border-radius: 16px;
    border: none;
    background: #ffffff;
    box-shadow: 0 10px 40px rgba(67, 110, 98, 0.1);
    padding: 40px;
    transition: all 0.4s ease;
}

.contact .contact-card:hover {
    box-shadow: 0 20px 50px rgba(67, 110, 98, 0.15);
}

/* ===== CHAMPS DE FORMULAIRE ===== */
.contact .form-control {
    border-radius: 10px;
    border: 1px solid #e0e5e3;
    padding: 14px 18px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.contact .form-control:focus {
    border-color: #436e62;
    background: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(67, 110, 98, 0.12);
}

.contact .form-control::placeholder {
    color: #adb5bd;
}

/* ===== BOUTON ENVOYER ===== */
.contact .btn-submit {
    width: 100%;
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 14px 35px;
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
}

.contact .btn-submit::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.contact .btn-submit:hover::after {
    left: 100%;
}

.contact .btn-submit:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(52, 91, 80, 0.35);
}

.contact .btn-submit i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.contact .btn-submit:hover i {
    transform: translateX(5px);
}

/* ===== INFO BOXES ===== */
.contact .info-box {
    border-radius: 14px;
    background: #ffffff;
    padding: 22px 25px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    border-left: 4px solid #436e62;
    transition: all 0.4s ease;
    display: flex;
    gap: 18px;
    align-items: flex-start;
}

.contact .info-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(67, 110, 98, 0.18);
}

.contact .info-box .info-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    background: linear-gradient(135deg, #436e62 0%, #345b50 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.4rem;
    transition: all 0.3s ease;
}

.contact .info-box:hover .info-icon {
    transform: scale(1.1) rotate(-5deg);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.35);
}

.contact .info-box .info-content {
    flex: 1;
}

.contact .info-box h5 {
    color: #345b50;
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 6px;
}

.contact .info-box p {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0;
}

.contact .info-box p a {
    color: #436e62;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.contact .info-box p a:hover {
    color: #345b50;
    text-decoration: underline;
}

.contact .info-box small {
    color: #adb5bd;
    font-size: 0.8rem;
}

/* ===== BOX HEURES D'OUVERTURE ===== */
.contact .opening-hours-box {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(67, 110, 98, 0.08);
    border-left: 4px solid #436e62;
    padding: 25px;
    transition: all 0.4s ease;
}

.contact .opening-hours-box:hover {
    box-shadow: 0 12px 30px rgba(67, 110, 98, 0.18);
}

.contact .opening-hours-box h5 {
    color: #345b50;
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.contact .opening-hours-box h5 i {
    color: #436e62;
    font-size: 1.2rem;
}

.contact .opening-hours-box .hours-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px dashed #e9ecef;
    font-size: 0.9rem;
    color: #6c757d;
}

.contact .opening-hours-box .hours-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.contact .opening-hours-box .hours-item span:first-child {
    font-weight: 600;
    color: #345b50;
}

.contact .opening-hours-box .hours-item span:last-child {
    color: #436e62;
    font-weight: 700;
}

.contact .opening-hours-box .hours-item .closed {
    color: #dc3545 !important;
}

/* ===== MAP ===== */
.contact .map-container {
    margin-top: 60px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(67, 110, 98, 0.15);
    border: 5px solid #ffffff;
    transition: all 0.4s ease;
}

.contact .map-container:hover {
    box-shadow: 0 20px 55px rgba(67, 110, 98, 0.25);
    transform: translateY(-3px);
}

.contact .map-container iframe {
    width: 100%;
    height: 420px;
    border: 0;
    display: block;
}

/* ===== ALERTE SUCCÈS ===== */
.contact .alert-success {
    background: #eef2f0;
    border: none;
    border-left: 4px solid #436e62;
    color: #345b50;
    border-radius: 10px;
    padding: 18px 22px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
}

.contact .alert-success i {
    color: #436e62;
    font-size: 1.3rem;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .contact .section-title h2 {
        font-size: 2rem;
    }
    .contact .contact-card {
        padding: 30px 25px;
        margin-bottom: 30px;
    }
    .contact .info-box {
        padding: 18px 20px;
    }
    .contact .info-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
}

@media (max-width: 768px) {
    .contact {
        padding: 60px 0;
    }
    .contact .section-title h2 {
        font-size: 1.7rem;
    }
    .contact .contact-card {
        padding: 25px 20px;
    }
    .contact .map-container iframe {
        height: 320px;
    }
    .contact .info-box {
        flex-direction: column;
        text-align: center;
        align-items: center;
    }
    .contact .info-box .info-icon {
        margin-bottom: 5px;
    }
}
</style>

<section class="contact section">
    <div class="container" data-aos="fade-up">

        <!-- TITRE -->
        <div class="section-title text-center">
            <span>Contactez-nous</span>
            <h2>Envoyez-nous un message</h2>
            <p>Nous sommes disponibles pour vous aider et répondre à toutes vos questions</p>
        </div>

        <div class="row g-4">

            <!-- FORMULAIRE -->
            <div class="col-lg-7" data-aos="fade-right">
                <div class="contact-card">
                    <form method="POST" action="{{ route('client.contact.store') }}">
                        @csrf
                        <div class="row g-3">

                            <div class="col-md-6">
                                <input type="text" name="nom" class="form-control"
                                       placeholder="Nom complet" required
                                       value="{{ old('nom') }}">
                                @error('nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control"
                                       placeholder="Email" required
                                       value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12">
                                <input type="text" name="sujet" class="form-control"
                                       placeholder="Sujet"
                                       value="{{ old('sujet') }}">
                            </div>

                            <div class="col-12">
                                <textarea name="message" rows="5" class="form-control"
                                          placeholder="Votre message..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            {{-- RECAPTCHA --}}
                            <div class="col-12">
                                <x-recaptcha />
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn-submit">
                                    Envoyer le message <i class="bi bi-send"></i>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- COORDONNÉES -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="contact-info d-flex flex-column gap-3">

                    <!-- Adresse -->
                    <div class="info-box">
                        <div class="info-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="info-content">
                            <h5>Adresse</h5>
                            <p>Boulevard Latrille<br>Abidjan, Côte d'Ivoire</p>
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="info-box">
                        <div class="info-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="info-content">
                            <h5>Téléphone</h5>
                            <p>
                                <a href="tel:+2250769479901">+225 07 69 47 99 01</a><br>
                                <small>Lundi-Vendredi, 8h-20h</small>
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="info-box">
                        <div class="info-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="info-content">
                            <h5>Email</h5>
                            <p>
                                <a href="mailto:contact@grandoria.com">contact@grandoria.com</a><br>
                                <a href="mailto:reservation@grandoria.com">reservation@grandoria.com</a>
                            </p>
                        </div>
                    </div>

                    <!-- Heures d'ouverture -->
                    <div class="opening-hours-box">
                        <h5>
                            <i class="bi bi-clock-fill"></i>
                            Heures d'Ouverture
                        </h5>
                        <div class="hours-item">
                            <span>Lundi - Vendredi</span>
                            <span>8:00 - 20:00</span>
                        </div>
                        <div class="hours-item">
                            <span>Samedi</span>
                            <span>9:00 - 15:00</span>
                        </div>
                        <div class="hours-item">
                            <span>Dimanche</span>
                            <span class="closed">Fermé</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- MESSAGE DE SUCCÈS -->
        @if(session('success'))
            <div class="alert-success" data-aos="fade-up">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- MAP -->
        <div class="map-container" data-aos="zoom-in">
            <iframe
                src="https://maps.google.com/maps?q=Abidjan+C%C3%B4te+d%27Ivoire&t=&z=12&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Localisation Grandoria - Abidjan">
            </iframe>
        </div>

    </div>
</section>

@endsection