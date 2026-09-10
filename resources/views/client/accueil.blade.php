@extends('layouts.client')

@section('title', 'Accueil - Grandoria')

@section('client-content')

@php
    $mainRoom = $chambres->first();
@endphp

<style>
/* ============================================
   THEME GRANDORIA - HOME
   Couleurs: #436e62 (principal) / #345b50 (foncé)
   ============================================ */

/* ===== RESET SECTION ===== */
.section {
    padding: 80px 0;
}

/* ═══════════════════════════════════════
   SECTION HERO
   ═══════════════════════════════════════ */
.hotel-hero {
    padding: 80px 0 60px;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
    position: relative;
    overflow: hidden;
}

.hotel-hero::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -100px;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(67, 110, 98, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.hotel-hero .container {
    position: relative;
    z-index: 1;
}

.hotel-hero .hero-content h1 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.8rem;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hotel-hero .hero-content .lead {
    color: #6c757d;
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 30px;
}

.hotel-hero .hero-features {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}

.hotel-hero .feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    padding: 12px 18px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.08);
    border-left: 4px solid #436e62;
    transition: all 0.3s ease;
}

.hotel-hero .feature-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(67, 110, 98, 0.18);
}

.hotel-hero .feature-item i {
    color: #436e62;
    font-size: 1.3rem;
}

.hotel-hero .feature-item span {
    color: #345b50;
    font-weight: 600;
    font-size: 0.9rem;
}

.hotel-hero .hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.hotel-hero .btn-primary {
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 14px 35px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.25);
}

.hotel-hero .btn-primary:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(52, 91, 80, 0.4);
}

.hotel-hero .btn-outline {
    background: transparent;
    color: #436e62;
    border: 2px solid #436e62;
    padding: 14px 35px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.hotel-hero .btn-outline:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(67, 110, 98, 0.35);
}

.hotel-hero .hero-images {
    position: relative;
    padding: 20px;
}

.hotel-hero .main-image img {
    width: 100%;
    border-radius: 16px;
    box-shadow: 0 15px 50px rgba(67, 110, 98, 0.2);
    transition: transform 0.4s ease;
}

.hotel-hero .main-image img:hover {
    transform: scale(1.02);
}

.hotel-hero .floating-card {
    position: absolute;
    bottom: -20px;
    left: -20px;
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(67, 110, 98, 0.2);
    max-width: 280px;
    border-top: 4px solid #436e62;
    animation: floatCard 3s ease-in-out infinite;
}

@keyframes floatCard {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.hotel-hero .floating-card .rating {
    color: #ffc107;
    margin-bottom: 8px;
}

.hotel-hero .floating-card h6 {
    color: #345b50;
    font-weight: 700;
    margin-bottom: 8px;
}

.hotel-hero .floating-card p {
    color: #6c757d;
    font-size: 0.85rem;
    line-height: 1.5;
    margin-bottom: 12px;
    font-style: italic;
}

.hotel-hero .guest-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.hotel-hero .guest-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #436e62;
}

.hotel-hero .guest-info span {
    color: #345b50;
    font-weight: 600;
    font-size: 0.85rem;
}

/* ═══════════════════════════════════════
   SECTION ABOUT HOME
   ═══════════════════════════════════════ */
.about-home {
    padding: 80px 0;
    background: #ffffff;
}

.about-home .about-content h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.3rem;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 15px;
}

.about-home .about-content h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 70px;
    height: 4px;
    background: #436e62;
    border-radius: 2px;
}

.about-home .about-content .lead {
    color: #436e62;
    font-size: 1.15rem;
    font-weight: 600;
    margin-bottom: 20px;
    line-height: 1.6;
}

.about-home .about-content p {
    color: #6c757d;
    line-height: 1.8;
    margin-bottom: 15px;
}

.about-home .stats-row {
    display: flex;
    gap: 40px;
    margin: 35px 0;
    flex-wrap: wrap;
}

.about-home .stat-item {
    text-align: center;
}

.about-home .stat-number {
    color: #436e62;
    font-size: 2.5rem;
    font-weight: 800;
    line-height: 1;
}

.about-home .stat-label {
    color: #6c757d;
    font-size: 0.85rem;
    margin-top: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.about-home .about-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 30px;
}

.about-home .btn-primary {
    background: #436e62;
    color: #ffffff;
    border: 2px solid #436e62;
    padding: 14px 35px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(67, 110, 98, 0.25);
}

.about-home .btn-primary:hover {
    background: #345b50;
    border-color: #345b50;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(52, 91, 80, 0.4);
}

.about-home .btn-secondary {
    background: transparent;
    color: #436e62;
    border: 2px solid #436e62;
    padding: 14px 35px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.about-home .btn-secondary:hover {
    background: #436e62;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(67, 110, 98, 0.35);
}

.about-home .about-images {
    position: relative;
    padding: 20px;
}

.about-home .about-images .main-image img {
    width: 100%;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(67, 110, 98, 0.2);
}

.about-home .secondary-image {
    position: absolute;
    bottom: -30px;
    right: -20px;
    width: 200px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(67, 110, 98, 0.25);
    border: 5px solid #ffffff;
}

.about-home .secondary-image img {
    width: 100%;
    display: block;
}

.about-home .experience-badge {
    position: absolute;
    top: -20px;
    left: -20px;
    width: 110px;
    height: 110px;
    background: #436e62;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(67, 110, 98, 0.35);
    border: 5px solid #ffffff;
    animation: pulseBadge 2.5s ease-in-out infinite;
}

@keyframes pulseBadge {
    0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(67, 110, 98, 0.35); }
    50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(67, 110, 98, 0.5); }
}

.about-home .badge-content {
    text-align: center;
    color: #ffffff;
}

.about-home .badge-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1;
}

.about-home .badge-text {
    font-size: 0.65rem;
    line-height: 1.2;
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ═══════════════════════════════════════
   SECTION ROOMS SHOWCASE
   ═══════════════════════════════════════ */
.rooms-showcase {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #eef2f0 100%);
}

.rooms-showcase .section-title {
    text-align: center;
    margin-bottom: 50px;
}

.rooms-showcase .description-title {
    color: #436e62;
    font-size: 0.9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 3px;
    display: block;
    margin-bottom: 10px;
}

.rooms-showcase .section-title h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.rooms-showcase .section-title p {
    color: #6c757d;
    font-size: 1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* ═══════════════════════════════════════
   HERO ROOM SHOWCASE - Design premium
   ═══════════════════════════════════════ */
.hero-room-showcase {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(67, 110, 98, 0.15);
    transition: all 0.4s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.hero-room-showcase:hover {
    box-shadow: 0 25px 60px rgba(67, 110, 98, 0.25);
}

.hero-room-showcase .showcase-image-container {
    position: relative;
    overflow: hidden;
    height: 420px;
    flex-shrink: 0;
}

.hero-room-showcase .showcase-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
}

.hero-room-showcase:hover .showcase-image-container img {
    transform: scale(1.06);
}

/* Badge "À la une" */
.hero-room-showcase .room-category-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #436e62;
    color: #ffffff;
    padding: 9px 20px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    box-shadow: 0 5px 20px rgba(67, 110, 98, 0.5);
    display: flex;
    align-items: center;
    gap: 6px;
}

.hero-room-showcase .room-category-badge i {
    color: #ffc107;
}

/* Specs pills en bas de l'image */
.hero-room-showcase .room-details-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(52, 91, 80, 0.95) 0%, transparent 100%);
    padding: 60px 25px 25px;
}

.hero-room-showcase .room-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.hero-room-showcase .spec-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 0.85rem;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.18);
    padding: 7px 15px;
    border-radius: 25px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-weight: 600;
    transition: all 0.3s ease;
}

.hero-room-showcase .spec-item:hover {
    background: rgba(255, 255, 255, 0.28);
    transform: translateY(-2px);
}

.hero-room-showcase .spec-item i {
    color: #a8d5c8;
    font-size: 1rem;
}

/* Card content */
.hero-room-showcase .standard-room-card {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.hero-room-showcase .standard-room-card .card-content {
    padding: 30px 35px 35px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.hero-room-showcase .card-content h2 {
    color: #345b50;
    font-weight: 800;
    font-size: 1.8rem;
    margin-bottom: 14px;
    line-height: 1.2;
}

.hero-room-showcase .room-description {
    color: #6c757d;
    line-height: 1.8;
    font-size: 0.98rem;
    margin-bottom: 25px;
    flex-grow: 1;
}

.hero-room-showcase .booking-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.hero-room-showcase .booking-row .book-link {
    flex: 1;
    text-align: center;
    padding: 13px 25px;
    font-size: 0.95rem;
}

/* ═══════════════════════════════════════
   BOUTONS BOOK-LINK
   ═══════════════════════════════════════ */
.book-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #436e62;
    color: #ffffff;
    padding: 10px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 2px solid #436e62;
}

.book-link::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.book-link:hover::after {
    left: 100%;
}

.book-link:hover {
    background: #345b50;
    border-color: #345b50;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(52, 91, 80, 0.4);
}

.book-link.detail-link {
    background: transparent;
    color: #436e62;
    border: 2px solid #436e62;
}

.book-link.detail-link::after {
    background: linear-gradient(90deg, transparent, rgba(67, 110, 98, 0.15), transparent);
}

.book-link.detail-link:hover {
    background: #436e62;
    color: #ffffff;
}

/* ═══════════════════════════════════════
   AUTRES CHAMBRES (room list)
   ═══════════════════════════════════════ */
.room-list-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    height: 100%;
}

.room-list-container .standard-room-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: row;
    flex: 1;
    min-height: 140px;
    position: relative;
}

.room-list-container .standard-room-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: #436e62;
    transform: scaleY(0);
    transform-origin: bottom;
    transition: transform 0.3s ease;
    z-index: 2;
}

.room-list-container .standard-room-card:hover::before {
    transform: scaleY(1);
    transform-origin: top;
}

.room-list-container .standard-room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(67, 110, 98, 0.2);
}

.room-list-container .card-image {
    width: 140px;
    flex-shrink: 0;
    overflow: hidden;
    position: relative;
}

.room-list-container .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.room-list-container .standard-room-card:hover .card-image img {
    transform: scale(1.1);
}

.room-list-container .card-content {
    padding: 18px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.room-list-container .card-content h4 {
    color: #345b50;
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 6px;
    transition: color 0.3s ease;
}

.room-list-container .standard-room-card:hover .card-content h4 {
    color: #436e62;
}

.room-list-container .card-content p {
    color: #6c757d;
    font-size: 0.8rem;
    line-height: 1.5;
    flex-grow: 1;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.room-list-container .booking-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.room-list-container .floor-info {
    color: #436e62;
    font-size: 0.78rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.room-list-container .floor-info i {
    font-size: 0.9rem;
}

.room-list-container .book-link {
    padding: 6px 16px;
    font-size: 0.78rem;
    border-radius: 6px;
}

/* ═══════════════════════════════════════
   GRILLE DES CHAMBRES (4 dernières)
   ═══════════════════════════════════════ */
.room-card-link {
    text-decoration: none;
    display: block;
    height: 100%;
}

.minimal-room-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    cursor: pointer;
}

.minimal-room-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 45px rgba(67, 110, 98, 0.25);
}

.minimal-room-card .room-image {
    height: 200px;
    overflow: hidden;
    position: relative;
}

.minimal-room-card .room-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.minimal-room-card:hover .room-image img {
    transform: scale(1.1);
}

/* Badge capacité */
.minimal-room-card .room-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #436e62;
    color: #ffffff;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 4px;
    box-shadow: 0 4px 12px rgba(67, 110, 98, 0.4);
    z-index: 2;
}

/* Overlay au survol */
.minimal-room-card .room-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(52, 91, 80, 0.9), rgba(52, 91, 80, 0.3));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.minimal-room-card:hover .room-overlay {
    opacity: 1;
}

.minimal-room-card .overlay-btn {
    background: #ffffff;
    color: #436e62;
    padding: 10px 22px;
    border-radius: 25px;
    font-weight: 700;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.minimal-room-card:hover .overlay-btn {
    transform: translateY(0);
}

/* Contenu carte */
.minimal-room-card .room-summary {
    padding: 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.minimal-room-card .room-summary h5 {
    color: #345b50;
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 10px;
    transition: color 0.3s ease;
}

.minimal-room-card:hover .room-summary h5 {
    color: #436e62;
}

.minimal-room-card .room-meta {
    display: flex;
    justify-content: center;
    gap: 15px;
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 15px;
}

.minimal-room-card .room-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.minimal-room-card .room-meta i {
    color: #436e62;
    font-size: 0.9rem;
}

.minimal-room-card .room-divider {
    width: 50px;
    height: 2px;
    background: #e9ecef;
    margin: 0 auto 15px;
    border-radius: 2px;
    transition: all 0.3s ease;
}

.minimal-room-card:hover .room-divider {
    width: 80px;
    background: #436e62;
}

.minimal-room-card .basic-amenities {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: auto;
}

.minimal-room-card .amenity-tag {
    background: #eef2f0;
    color: #436e62;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    transition: all 0.3s ease;
}

.minimal-room-card:hover .amenity-tag {
    background: #436e62;
    color: #ffffff;
    transform: scale(1.15) rotate(360deg);
}

/* ═══════════════════════════════════════
   BOUTON VOIR TOUT
   ═══════════════════════════════════════ */
.btn-see-all {
    display: inline-flex;
    align-items: center;
    background: transparent;
    color: #436e62;
    border: 2px solid #436e62;
    padding: 14px 40px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn-see-all::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: #436e62;
    transition: left 0.4s ease;
    z-index: -1;
}

.btn-see-all:hover::before {
    left: 0;
}

.btn-see-all:hover {
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(67, 110, 98, 0.35);
}

.btn-see-all i {
    transition: transform 0.3s ease;
}

.btn-see-all:hover i {
    transform: translateX(5px);
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 991px) {
    .hotel-hero .hero-content h1 {
        font-size: 2.2rem;
    }
    .hotel-hero .floating-card {
        position: relative;
        bottom: auto;
        left: auto;
        margin-top: 20px;
        max-width: 100%;
        animation: none;
    }
    .about-home .about-content h2 {
        font-size: 1.9rem;
    }
    .about-home .secondary-image {
        position: relative;
        bottom: auto;
        right: auto;
        width: 100%;
        margin-top: 15px;
    }
    .about-home .experience-badge {
        top: 10px;
        left: 10px;
        width: 90px;
        height: 90px;
    }
    .about-home .badge-number {
        font-size: 1.2rem;
    }
    .rooms-showcase .section-title h2 {
        font-size: 2rem;
    }
    .hero-room-showcase .showcase-image-container {
        height: 320px;
    }
    .room-list-container .standard-room-card {
        flex-direction: row;
        min-height: 120px;
    }
    .room-list-container .card-image {
        width: 120px;
    }
}

@media (max-width: 768px) {
    .section {
        padding: 50px 0;
    }
    .hotel-hero .hero-content h1 {
        font-size: 1.8rem;
    }
    .hotel-hero .hero-buttons {
        flex-direction: column;
    }
    .hotel-hero .btn-primary,
    .hotel-hero .btn-outline {
        width: 100%;
        text-align: center;
    }
    .about-home .stats-row {
        gap: 25px;
        justify-content: space-around;
    }
    .about-home .stat-number {
        font-size: 2rem;
    }
    .rooms-showcase .section-title h2 {
        font-size: 1.6rem;
    }
    .hero-room-showcase .showcase-image-container {
        height: 250px;
    }
    .hero-room-showcase .card-content h2 {
        font-size: 1.4rem;
    }
    .hero-room-showcase .standard-room-card .card-content {
        padding: 22px 20px 25px;
    }
    .minimal-room-card .room-image {
        height: 180px;
    }
}

@media (max-width: 576px) {
    .hero-room-showcase .booking-row {
        flex-direction: column;
    }
    .hero-room-showcase .booking-row .book-link {
        width: 100%;
    }
    .room-list-container .standard-room-card {
        flex-direction: column;
        min-height: auto;
    }
    .room-list-container .card-image {
        width: 100%;
        height: 160px;
    }
}
</style>

{{-- ═══════════════════════════════════════ --}}
{{--           SECTION HERO                  --}}
{{-- ═══════════════════════════════════════ --}}
<section id="hotel-hero" class="hotel-hero section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 align-items-center">

            {{-- TEXTE --}}
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                <div class="hero-content">
                    <h1>Le luxe redéfini à chaque séjour</h1>
                    <p class="lead">
                        Découvrez un confort et une sophistication inégalés dans notre hôtel haut de gamme.
                    </p>
                    <div class="hero-features">
                        <div class="feature-item">
                            <i class="bi bi-wifi"></i>
                            <span>WiFi Gratuit</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-car-front"></i>
                            <span>Voiturier</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-cup-hot"></i>
                            <span>Service 24/7</span>
                        </div>
                    </div>
                    <div class="hero-buttons">
                        <a href="{{ route('client.gallery') }}" class="btn-primary">
                            <i class="bi bi-door-open me-2"></i>Voir les chambres
                        </a>
                        <a href="{{ route('client.contact') }}" class="btn-outline">
                            <i class="bi bi-envelope me-2"></i>Nous contacter
                        </a>
                    </div>
                </div>
            </div>

            {{-- IMAGE --}}
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                <div class="hero-images">
                    <div class="main-image">
                        <img src="{{ asset('img/showcase-3.webp') }}" class="img-fluid" alt="Hotel">
                    </div>
                    <div class="floating-card" data-aos="zoom-in" data-aos-delay="400">
                        <div class="card-content">
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h6>Expérience Exceptionnelle</h6>
                            <p>"Hôtel absolument magnifique ! Le service était impeccable et les vues à couper le souffle."</p>
                            <div class="guest-info">
                                <img src="{{ asset('img/person-f-3.webp') }}" class="guest-avatar" alt="Guest">
                                <span>Sarah Johnson</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ --}}
{{--         SECTION ABOUT HOME              --}}
{{-- ═══════════════════════════════════════ --}}
<section id="about-home" class="about-home section">
    <div class="container">
        <div class="row gy-5 align-items-center">

            {{-- Contenu gauche --}}
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                <div class="about-content">
                    <h2>Bienvenue à Grandoria</h2>
                    <p class="lead">Là où le luxe rencontre la tranquillité au cœur du paradis naturel.</p>
                    <p>Niché au milieu de collines vallonnées et de paysages immaculés, Grandoria Resort offre une hospitalité exceptionnelle depuis plus de trois décennies. Notre engagement envers l'excellence et notre souci du détail créent une expérience inoubliable pour les voyageurs exigeants.</p>
                    <p>De nos suites élégamment aménagées à nos équipements de classe mondiale, chaque aspect de votre séjour est conçu pour dépasser les attentes.</p>

                    <div class="stats-row">
                        <div class="stat-item">
                            <div class="stat-number">185</div>
                            <div class="stat-label">Chambres de Luxe</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">Satisfaction Client</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">30</div>
                            <div class="stat-label">Ans d'Excellence</div>
                        </div>
                    </div>

                    <div class="about-actions">
                        <a href="{{ route('client.about') }}" class="btn-primary">
                            <i class="bi bi-book me-2"></i>Notre histoire
                        </a>
                        <a href="{{ route('client.gallery') }}" class="btn-secondary">
                            <i class="bi bi-door-open me-2"></i>Voir les chambres
                        </a>
                    </div>
                </div>
            </div>

            {{-- Images droite --}}
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                <div class="about-images">
                    <div class="main-image">
                        <img src="{{ asset('img/showcase-8.webp') }}" alt="Grandoria Resort Main View">
                    </div>
                    <div class="secondary-image">
                        <img src="{{ asset('img/room-12.webp') }}" alt="Luxury Suite Interior">
                    </div>
                    <div class="experience-badge">
                        <div class="badge-content">
                            <span class="badge-number">30+</span>
                            <span class="badge-text">Ans<br>d'Expérience</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ --}}
{{--       SECTION ROOMS SHOWCASE            --}}
{{-- ═══════════════════════════════════════ --}}
<section id="rooms-showcase" class="rooms-showcase section">

    <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Chambres</span>
        <h2>Nos Chambres</h2>
        <p>Découvrez notre sélection de chambres haut de gamme pour un séjour inoubliable</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

            {{-- CHAMBRE PRINCIPALE --}}
            @if($mainRoom)
            <div class="col-xl-8" data-aos="zoom-in" data-aos-delay="200">
                <div class="hero-room-showcase">
                    <div class="showcase-image-container">
                        <img src="{{ asset('storage/' . $mainRoom->image) }}" alt="{{ $mainRoom->type->libelle }}">
                        <div class="room-category-badge">
                            <i class="bi bi-star-fill"></i> À la une
                        </div>
                        <div class="room-details-overlay">
                            <div class="room-specs">
                                <span class="spec-item">
                                    <i class="bi bi-people"></i>
                                    <span>{{ $mainRoom->capacite ?? '-' }} Personnes</span>
                                </span>
                                <span class="spec-item">
                                    <i class="bi bi-house"></i>
                                    <span>{{ $mainRoom->surface ?? '-' }} m²</span>
                                </span>
                                <span class="spec-item">
                                    <i class="bi bi-layers"></i>
                                    <span>Étage {{ $mainRoom->etage ?? '-' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="standard-room-card">
                        <div class="card-content">
                            <h2>{{ $mainRoom->type->libelle }}</h2>
                            <p class="room-description">{{ $mainRoom->description }}</p>
                            <div class="booking-row">
                                <a href="{{ route('client.reservation.create', $mainRoom->id) }}" class="book-link">
                                    <i class="bi bi-calendar-check me-1"></i>Réserver
                                </a>
                                <a href="{{ route('client.room.room-details', $mainRoom->id) }}" class="book-link detail-link">
                                    <i class="bi bi-eye me-1"></i>Voir détail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- AUTRES CHAMBRES (4 dernières) --}}
            <div class="col-xl-4">
                <div class="room-list-container">
                    @foreach($chambres->skip(1)->take(4) as $index => $chambre)
                    <div class="standard-room-card" data-aos="slide-left" data-aos-delay="{{ 250 + ($index * 50) }}">
                        <div class="card-image">
                            <img src="{{ asset('storage/' . $chambre->image) }}" alt="{{ $chambre->type->libelle }}">
                        </div>
                        <div class="card-content">
                            <h4>{{ $chambre->type->libelle }}</h4>
                            <p>{{ \Illuminate\Support\Str::limit($chambre->description, 80) }}</p>
                            <div class="booking-row">
                                <span class="floor-info">
                                    <i class="bi bi-layers"></i> Étage {{ $chambre->etage }}
                                </span>
                                <a href="{{ route('client.room.room-details', $chambre->id) }}" class="book-link">
                                    Voir <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- GRILLE DES CHAMBRES (4 dernières) --}}
        <div class="row mt-5 gy-4">
            @foreach($chambres->skip(1)->take(4) as $index => $chambre)
            <div class="col-lg-3 col-sm-6 col-12"
                data-aos="fade-up"
                data-aos-delay="{{ 100 + ($index * 100) }}">

                <a href="{{ route('client.room.room-details', $chambre->id) }}" class="room-card-link">
                    <div class="minimal-room-card">

                        {{-- IMAGE --}}
                        <div class="room-image">
                            <img src="{{ asset('storage/' . $chambre->image) }}" alt="{{ $chambre->type->libelle }}">

                            {{-- BADGE CAPACITÉ --}}
                            <span class="room-badge">
                                <i class="bi bi-people"></i> {{ $chambre->capacite ?? '-' }}
                            </span>

                            {{-- OVERLAY AU SURVOL --}}
                            <div class="room-overlay">
                                <span class="overlay-btn">
                                    <i class="bi bi-eye me-1"></i>Voir détails
                                </span>
                            </div>
                        </div>

                        {{-- CONTENU --}}
                        <div class="room-summary">
                            <h5>{{ $chambre->type->libelle }}</h5>

                            <div class="room-meta">
                                <span><i class="bi bi-house"></i> {{ $chambre->surface }} m²</span>
                                <span><i class="bi bi-layers"></i> Étage {{ $chambre->etage }}</span>
                            </div>

                            <div class="room-divider"></div>

                            <div class="basic-amenities">
                                @if($chambre->type && $chambre->type->equipements)
                                    @foreach(array_slice($chambre->type->equipements, 0, 3) as $equipement)
                                        <span class="amenity-tag">
                                            <i class="bi bi-check-lg"></i>
                                        </span>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- BOUTON VOIR TOUT --}}
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('client.gallery') }}" class="btn-see-all">
                Voir toutes les chambres <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

    </div>
</section>

@endsection