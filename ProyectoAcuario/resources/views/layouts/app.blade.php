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
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about') }}">Nuestra mision</a></li>
                            <li><a class="dropdown-item" href="#">Conoce nuestras exhibiciones</a></li>
                            <li><a class="dropdown-item" href="#">Informacion para visitantes</a></li>
                            <li><a class="dropdown-item" href="#">Preguntas Frecuentes</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#exhibiciones">Aprende sobre el oceano</a></li>
                   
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
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('customer.bookings') }}">
                                    <i class="bi bi-calendar-check me-1"></i>Mis Reservas
                                </a>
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