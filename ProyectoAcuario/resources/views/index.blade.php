@extends('layouts.app')
@section('title', 'Inicio - Acuario Kaiyo')

@section('content')
<!-- Hero -->
<section class="hero-section text-center">
    <div class="container">
        <span class="badge bg-accent text-dark mb-3 px-3 py-2">Abierto todos los días</span>
        <h1 class="display-4 fw-bold mb-3">Sumérgete en el Azul</h1>
        <p class="lead mb-4 mx-auto" style="max-width: 650px;">
            Explora ecosistemas marinos en un recorrido único. Reserva tu entrada por franja horaria y disfruta sin aglomeraciones.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#reservar" class="btn btn-light btn-lg px-4 rounded-pill fw-semibold">
                <i class="bi bi-ticket-perforated me-2"></i>Comprar Entradas
            </a>
            <a href="#exhibiciones" class="btn btn-outline-light btn-lg px-4 rounded-pill">
                Ver Exhibiciones
            </a>
        </div>
    </div>
</section>

<!-- Info Rápida -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-clock fs-1 text-primary mb-3 d-block"></i>
                    <h5 class="fw-bold">Horarios Flexibles</h5>
                    <p class="text-muted mb-0">Elige tu franja de 9:00 a 19:00. Acceso garantizado.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-qr-code-scan fs-1 text-primary mb-3 d-block"></i>
                    <h5 class="fw-bold">Entrada Digital</h5>
                    <p class="text-muted mb-0">Recibe tu código QR al instante. Escaneo rápido.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-shield-check fs-1 text-primary mb-3 d-block"></i>
                    <h5 class="fw-bold">Aforo Controlado</h5>
                    <p class="text-muted mb-0">Visita tranquila y segura para ti y las especies.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Exhibiciones -->
<section id="exhibiciones" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Nuestras Exhibiciones</h2>
            <p class="text-muted">Recorre los ecosistemas en orden descendente</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover" alt="Océano Profundo">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Zona Principal</span>
                        <h5 class="card-title fw-bold">Océano Profundo</h5>
                        <p class="card-text text-muted">Tanque de 3,000 m³ con tiburones y mantarrayas.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver detalles</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <img src="https://images.unsplash.com/photo-1583212292454-1fe6229603b7?q=80&w=600&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover" alt="Arrecife">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Tropical</span>
                        <h5 class="card-title fw-bold">Arrecife de Coral</h5>
                        <p class="card-text text-muted">Peces coloridos, tortugas y corales vivos.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver detalles</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <img src="https://images.unsplash.com/photo-1571575173700-afb9492e6a50?q=80&w=600&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover" alt="Antártida">
                    <div class="card-body">
                        <span class="badge bg-info mb-2">Clima Frío</span>
                        <h5 class="card-title fw-bold">Costa Antártica</h5>
                        <p class="card-text text-muted">Pingüinos, leones marinos y aves polares.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA / Buscador de Franjas -->
<section id="reservar" class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">¿Listo para la experiencia?</h2>
                <p class="lead mb-0">Capacidad limitada por franja horaria para una visita tranquila.</p>
            </div>
            <div class="col-lg-6">
                <form class="row g-2 bg-white p-3 rounded-3 shadow-sm text-dark">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Fecha de visita</label>
                        <input type="date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Horario</label>
                        <select class="form-select">
                            <option selected>Seleccionar</option>
                            <option>09:00 - 11:00</option>
                            <option>11:00 - 13:00</option>
                            <option>13:00 - 15:00</option>
                            <option>15:00 - 17:00</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-warning w-100 fw-bold">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection