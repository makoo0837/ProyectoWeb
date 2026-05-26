<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acuario Kaiyo - Reserva tu visita por franja horaria">
    <title>@yield('title', 'Acuario Kaiyo')</title>

    <!-- Bootstrap 5.3 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            /* Paleta Acuario Kaiyo */
            --prussian: #0A1128;      /* Más oscuro: navbar, footer */
            --deep-navy: #001F54;     /* Hover/estados secundarios */
            --yale: #034078;          /* Primario: botones, enlaces */
            --cerulean: #1282A2;      /* Acento claro: highlights, hover */
            --white: #FEFCFB;         /* Texto y fondos claros */
            
            /* Alias para compatibilidad */
            --primary: var(--prussian);
            --accent: var(--yale);
        }

        body { 
            font-family: system-ui, -apple-system, sans-serif;
            background-color: var(--white);
            color: var(--prussian);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(135deg, var(--prussian), var(--deep-navy)) !important;
            border-bottom: 2px solid var(--cerulean);
        }
        .navbar-brand {
            color: var(--white) !important;
            font-weight: 700;
        }
        .navbar-brand i {
            color: var(--cerulean);
        }
        .navbar-dark .navbar-nav .nav-link {
            color: rgba(254, 252, 251, 0.9) !important;
            transition: color 0.2s ease;
        }
        .navbar-dark .navbar-nav .nav-link:hover,
        .navbar-dark .navbar-nav .nav-link.active {
            color: var(--cerulean) !important;
        }

        /* ===== BOTONES ===== */
        .btn-accent {
            background-color: var(--yale);
            border-color: var(--yale);
            color: var(--white) !important;
            transition: all 0.3s ease;
        }
        .btn-accent:hover {
            background-color: var(--cerulean);
            border-color: var(--cerulean);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(3, 64, 120, 0.3);
        }
        .btn-outline-light {
            border-color: var(--cerulean) !important;
            color: var(--white) !important;
        }
        .btn-outline-light:hover {
            background-color: var(--cerulean) !important;
            color: var(--white) !important;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(
                135deg, 
                rgba(10, 17, 40, 0.85), 
                rgba(0, 31, 84, 0.75)
            ),
            url('https://images.unsplash.com/photo-1582967788606-a171c1080cb0?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 80vh;
            display: flex;
            align-items: center;
            color: var(--white);
        }

        /* ===== TARJETAS ===== */
        .card-hover { 
            transition: transform 0.25s, box-shadow 0.25s; 
            border: 1px solid rgba(3, 64, 120, 0.1);
        }
        .card-hover:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 12px 30px rgba(0, 31, 84, 0.15);
            border-color: var(--cerulean);
        }

        /* ===== UTILIDADES DE COLOR ===== */
        .text-prussian { color: var(--prussian); }
        .text-deep-navy { color: var(--deep-navy); }
        .text-yale { color: var(--yale); }
        .text-cerulean { color: var(--cerulean); }
        
        .bg-prussian { background-color: var(--prussian); }
        .bg-deep-navy { background-color: var(--deep-navy); }
        .bg-yale { background-color: var(--yale); }
        .bg-cerulean { background-color: var(--cerulean); }
        
        .bg-gradient-ocean {
            background: linear-gradient(135deg, var(--prussian), var(--deep-navy), var(--yale));
        }

        /* ===== FOOTER ===== */
        footer {
            background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
            border-top: 1px solid rgba(18, 130, 162, 0.3);
        }
        footer a {
            color: var(--cerulean) !important;
            text-decoration: none;
            transition: color 0.2s;
        }
        footer a:hover {
            color: var(--white) !important;
        }

        /* ===== ENLACES GENERALES ===== */
        a {
            color: var(--yale);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        a:hover {
            color: var(--cerulean);
        }

        /* ===== BOTONES PERSONALIZADOS OCEAN ===== */
        .btn-outline-yale {
            color: var(--yale);
            border-color: var(--yale);
        }
        .btn-outline-yale:hover {
            background-color: var(--yale);
            border-color: var(--yale);
            color: white;
        }
        .btn-yale {
            background-color: var(--yale);
            border-color: var(--yale);
            color: white;
        }
        .btn-yale:hover {
            background-color: var(--cerulean);
            border-color: var(--cerulean);
            color: white;
        }

        /* ===== ADMIN LAYOUT COMPARTIDO ===== */
        .admin-wrapper {
            min-height: calc(100vh - 76px);
            background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05));
        }
        .admin-sidebar {
            background: linear-gradient(180deg, var(--prussian), var(--deep-navy));
            border-radius: 1rem;
            padding: 1.5rem;
            position: sticky;
            top: 90px;
            height: fit-content;
        }
        .admin-sidebar .nav-link {
            color: rgba(254,252,251,0.85);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(18,130,162,0.25);
            color: var(--white);
            border-left: 3px solid var(--cerulean);
        }
        .admin-sidebar .nav-link i {
            width: 22px;
            text-align: center;
            margin-right: 0.5rem;
        }
        .sidebar-brand {
            color: var(--white);
            font-weight: 700;
            font-size: 1.1rem;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(18,130,162,0.3);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ===== ADMIN CARDS Y TABLAS ===== */
        .card-ocean {
            border: 1px solid rgba(3,64,120,0.1);
            border-radius: 1rem;
            background: var(--white);
            box-shadow: 0 4px 20px rgba(10,17,40,0.06);
        }
        .table-ocean thead th {
            background: rgba(3,64,120,0.06);
            border-bottom: 2px solid var(--cerulean);
            font-weight: 600;
            color: var(--prussian);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 0.75rem;
        }
        .table-ocean tbody td {
            padding: 0.85rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(3,64,120,0.08);
        }
        .table-ocean tbody tr:hover { background: rgba(18,130,162,0.06); }

        /* Status badges */
        .status-badge {
            padding: 0.35em 0.75em;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .status-confirmed  { background: rgba(25,135,84,0.15);  color: #198754; }
        .status-completed  { background: rgba(13,110,253,0.15); color: #0d6efd; }
        .status-pending    { background: rgba(255,193,7,0.15);  color: #b58100; }
        .status-cancelled  { background: rgba(220,53,69,0.15);  color: #dc3545; }
        .status-available  { background: rgba(25,135,84,0.15);  color: #198754; }
        .status-full       { background: rgba(253,126,20,0.15); color: #fd7e14; }
        .status-closed     { background: rgba(108,117,125,0.15);color: #6c757d; }

        .badge-active   { background: rgba(25,135,84,0.15);  color: #198754; padding: 0.4em 0.8em; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }
        .badge-inactive { background: rgba(108,117,125,0.15);color: #6c757d; padding: 0.4em 0.8em; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }

        @media (max-width: 991px) {
            .admin-sidebar { position: static; margin-bottom: 2rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
   <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
                <i class="bi bi-water me-2"></i>Acuario 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('about') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Sobre Acuario
                        </a>
                        <ul class="dropdown-menu shadow border-0" style="border-radius:.75rem; min-width:220px;">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                   href="{{ route('about') }}">
                                    <i class="bi bi-bullseye text-yale"></i> Nuestra Misión
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                   href="{{ route('exhibitions.index') }}">
                                    <i class="bi bi-water text-cerulean"></i> Conoce nuestras exhibiciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                   href="{{ route('visitor-info') }}">
                                    <i class="bi bi-info-circle text-yale"></i> Información para visitantes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                   href="{{ route('faq') }}">
                                    <i class="bi bi-question-circle text-cerulean"></i> Preguntas Frecuentes
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('ocean-learn') }}">Aprende sobre el océano</a></li>
                   
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                                </a>
                            </li>
                        @elseif(auth()->user()->role === 'staff')
                            <li class="nav-item">
                                <a class="nav-link text-info" href="{{ route('staff.validator') }}">
                                    <i class="bi bi-qr-code-scan me-1"></i>Validador
                                </a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="d-flex align-items-center justify-content-center rounded-circle bg-cerulean text-white fw-bold"
                                          style="width:28px;height:28px;font-size:0.8rem;">
                                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    {{ Str::words(auth()->user()->name, 1, '') }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:.75rem; min-width:190px;">
                                    <li class="px-3 pt-2 pb-1">
                                        <small class="text-muted" style="font-size:.7rem;">CUENTA</small>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                           href="{{ route('customer.profile') }}">
                                            <i class="bi bi-person-circle text-yale"></i> Mi Perfil
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                           href="{{ route('customer.bookings') }}">
                                            <i class="bi bi-calendar-check text-yale"></i> Mis Reservas
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                        
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">
                                    <i class="bi bi-box-arrow-right me-1"></i>Log out
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-accent btn-sm ms-lg-3" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>¡Reserva tu visita!
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-light py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Acuario. 
                <span class="text-cerulean">Proyecto escolar.</span>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>