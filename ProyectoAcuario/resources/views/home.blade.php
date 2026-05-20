@extends('layouts.app')
@section('title', 'Inicio')

@section('content')
<!-- Hero -->
<section class="hero-section text-center">
    <div class="container">
        <span class="badge bg-cerulean text-white mb-3 px-3 py-2 fw-semibold d-none">
            <i class="bi bi-sun me-1"></i>Abierto todos los días
        </span>
        <h1 class="display-3 fw-bold mb-3 text-white">Sumérgete en el Azul</h1>
        <p class="lead mb-4 mx-auto text-white-50" style="max-width: 600px;">
            Explora más de 500 especies en un recorrido único. Reserva tu entrada por franja horaria y evita aglomeraciones.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#reservar" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-semibold text-prussian">
                Comprar Entradas
            </a>
            <a href="#exhibiciones" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                Ver Exhibiciones
            </a>
        </div>
    </div>
</section>

<!-- Info Rápida -->
<section class="py-5 d-none" style="background: linear-gradient(180deg, var(--white) 0%, #f8fafc 100%);">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle">
                    <i class="bi bi-clock fs-1 text-yale mb-3 d-block"></i>
                    <h5 class="fw-bold text-prussian">Horarios Flexibles</h5>
                    <p class="text-secondary mb-0">Elige tu franja de 9:00 a 19:00. Acceso garantizado sin filas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle">
                    <i class="bi bi-qr-code-scan fs-1 text-yale mb-3 d-block"></i>
                    <h5 class="fw-bold text-prussian">Entrada Digital</h5>
                    <p class="text-secondary mb-0">Recibe tu código QR al instante. Escaneo rápido en la entrada.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle">
                    <i class="bi bi-heart-pulse fs-1 text-yale mb-3 d-block"></i>
                    <h5 class="fw-bold text-prussian">Conservación Activa</h5>
                    <p class="text-secondary mb-0">Parte de tu entrada financia programas de protección marina.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Exhibiciones -->
<section id="exhibiciones" class="py-5" style="background-color: var(--white);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-cerulean fw-semibold text-uppercase small ls-1">Descubre</span>
            <h2 class="fw-bold display-6 text-prussian mt-2">Nuestras Exhibiciones</h2>
            <p class="text-secondary">Recorre los ecosistemas en orden descendente</p>
        </div>
        <div class="row g-4">
            <!-- Card 1: Océano Profundo -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop" 
                             class="card-img-top" alt="Océano Profundo" style="height: 240px; object-fit: cover;">
                        <span class="badge bg-prussian text-white position-absolute top-0 start-0 m-3">Zona Principal</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-prussian">Océano Profundo</h5>
                        <p class="card-text text-secondary">Tanque de 3,000 m³ con tiburones, mantarrayas y peces luna.</p>
                        <a href="#" class="btn btn-outline-yale btn-sm stretched-link">Ver especies</a>
                    </div>
                </div>
            </div>
            
            <!-- Card 2: Arrecife -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1583212292454-1fe6229603b7?q=80&w=600&auto=format&fit=crop" 
                             class="card-img-top" alt="Arrecife" style="height: 240px; object-fit: cover;">
                        <span class="badge bg-cerulean text-white position-absolute top-0 start-0 m-3">Ecosistema Tropical</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-prussian">Arrecife de Coral</h5>
                        <p class="card-text text-secondary">Colores vivos, peces tropicales y tortugas en un hábitat controlado.</p>
                        <a href="#" class="btn btn-outline-yale btn-sm stretched-link">Ver especies</a>
                    </div>
                </div>
            </div>
            
            <!-- Card 3: Antártida -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1571575173700-afb9492e6a50?q=80&w=600&auto=format&fit=crop" 
                             class="card-img-top" alt="Antártida" style="height: 240px; object-fit: cover;">
                        <span class="badge bg-deep-navy text-white position-absolute top-0 start-0 m-3">Clima Frío</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-prussian">Costa Antártica</h5>
                        <p class="card-text text-secondary">Pingüinos, leones marinos y aves marinas en su entorno natural.</p>
                        <a href="#" class="btn btn-outline-yale btn-sm stretched-link">Ver especies</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-yale px-4 py-2 text-white">
                <i class="bi bi-compass me-1"></i>Explorar Todas las Zonas
            </a>
        </div>
    </div>
</section>

<!-- CTA / Buscador de Franjas -->
<section id="reservar" class="py-5 bg-gradient-ocean text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="text-cerulean fw-semibold small text-uppercase">Reserva tu visita</span>
                <h2 class="fw-bold display-6 mt-2">¿Listo para la experiencia?</h2>
                <p class="lead mb-0 text-white-75">Capacidad controlada por franja horaria para una visita tranquila y segura.</p>
            </div>
            <div class="col-lg-6">
                <form class="row g-2 bg-white p-3 p-md-4 rounded-4 shadow-lg text-prussian">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small text-prussian">Fecha de visita</label>
                        <input type="date" class="form-control border-secondary-subtle" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-prussian">Horario</label>
                        <select class="form-select border-secondary-subtle">
                            <option selected>Seleccionar</option>
                            <option>09:00 - 11:00</option>
                            <option>11:00 - 13:00</option>
                            <option>13:00 - 15:00</option>
                            <option>15:00 - 17:00</option>
                            <option>17:00 - 19:00</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-yale w-100 fw-bold text-white">
                            <i class="bi bi-search me-1"></i>Buscar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Sección adicional: Testimonios (opcional) -->
<section class="py-5 d-none" style="background-color: var(--white);">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-prussian">Lo que dicen nuestros visitantes</h3>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="p-4 rounded-4" style="background: linear-gradient(135deg, rgba(3,64,120,0.05), rgba(18,130,162,0.05)); border: 1px solid rgba(3,64,120,0.1);">
                    <div class="text-cerulean mb-2">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-prussian mb-3">"Una experiencia inolvidable. Los niños quedaron fascinados con los tiburones."</p>
                    <small class="text-yale fw-semibold">— Familia Martínez</small>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="p-4 rounded-4" style="background: linear-gradient(135deg, rgba(3,64,120,0.05), rgba(18,130,162,0.05)); border: 1px solid rgba(3,64,120,0.1);">
                    <div class="text-cerulean mb-2">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-prussian mb-3">"Reservar fue súper fácil y la entrada digital funcionó perfecto."</p>
                    <small class="text-yale fw-semibold">— Ana López</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Utilidades adicionales para esta vista */
    .text-white-75 { color: rgba(254, 252, 251, 0.75); }
    .ls-1 { letter-spacing: 0.05em; }
    
    /* Botones personalizados con la paleta */
    .btn-yale {
        background-color: var(--yale);
        border-color: var(--yale);
        transition: all 0.3s ease;
    }
    .btn-yale:hover {
        background-color: var(--cerulean);
        border-color: var(--cerulean);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(3, 64, 120, 0.4);
    }
    
    .btn-outline-yale {
        color: var(--yale);
        border-color: var(--yale);
        transition: all 0.2s ease;
    }
    .btn-outline-yale:hover {
        background-color: var(--yale);
        color: var(--white);
    }
    
    /* Badges con colores de la paleta */
    .bg-prussian { background-color: var(--prussian) !important; }
    .bg-deep-navy { background-color: var(--deep-navy) !important; }
    .bg-cerulean { background-color: var(--cerulean) !important; }
    
    /* Gradiente oceánico para secciones CTA */
    .bg-gradient-ocean {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy), var(--yale)) !important;
    }
    
    /* Efecto suave en cards */
    .card-hover {
        will-change: transform;
    }
    .card-hover:hover .card-img-top {
        transform: scale(1.03);
        transition: transform 0.4s ease;
    }
    .card-hover .card-img-top {
        transition: transform 0.4s ease;
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scroll para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
</script>
@endpush