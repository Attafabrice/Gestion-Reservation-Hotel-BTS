<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Grandoria')</title>

    <!-- Vendor CSS Files (locaux, comme la charte) -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')

    <style>
        :root {
            --header-bg: #436e62;
            --nav-mobile-bg: #345b50;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header conforme à la charte */
        .header {
            background: var(--header-bg);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 50px;
        }

        .header .btn-back {
            color: rgba(255,255,255,0.9);
            border: 1px solid rgba(255,255,255,0.5);
            background: transparent;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.9rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .header .btn-back:hover {
            color: #fff;
            border-color: #fff;
            background: rgba(255,255,255,0.1);
        }

        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .card-body {
            padding: 2rem;
        }

        /* Footer conforme à la charte */
        .footer.dark-background {
            background: var(--header-bg); /* #436e62 */
            color: rgba(255,255,255,0.8);
        }

        .footer .copyright {
            font-size: 0.85rem;
            text-align: center;
        }

        .footer .copyright a {
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- HEADER (aligné sur la charte) -->
    <header class="header">
        <div class="container">
            <a href="{{ route('client.accueil') }}" class="logo">
                <img src="{{ asset('img/logo-hotel.png') }}" alt="logo-hotel">
            </a>
            <a href="{{ route('client.accueil') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Retour au site
            </a>
        </div>
    </header>

    <!-- ALERTES (identiques à la charte) -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
            </div>
        @endif
    </div>

    <!-- CONTENU -->
    <div class="auth-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </div>

    <!-- FOOTER (aligné sur la charte) -->
    <footer class="footer dark-background">
        <div class="copyright">
            <div class="container text-center">
                © Copyright <strong><span>Grandoria</span></strong>. Tous droits réservés
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>