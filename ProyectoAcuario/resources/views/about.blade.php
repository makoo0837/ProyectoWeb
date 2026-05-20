@extends('layouts.app')
@section('title', 'Sobre Nosotros - Acuario Kaiyo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')

<!-- Hero Section -->
<section class="about-hero position-relative text-white py-6" 
         style="background: linear-gradient(rgba(10,37,64,0.7), rgba(10,37,64,0.7)), url('https://images.unsplash.com/photo-1518391846015-55a9cc003b55?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; min-height: 60vh; display: flex; align-items: center;">
    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-accent text-dark mb-3 px-3 py-2 d-none">Desde 2010</span>
                <h1 class="display-4 fw-bold mb-3">Conectando Personas con el Océano</h1>
                <p class="lead mb-4 opacity-90">
                    Somos un espacio dedicado a la educación, conservación e investigación marina. 
                    Cada visita ayuda a proteger nuestros océanos para las futuras generaciones.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('booking.form') }}" class="btn btn-accent btn-lg px-4">
                        <!--<i class="bi bi-ticket-perforated me-2"></i>
                        Reservar Visita
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    
</section>

<!-- Misión y Visión -->
<section id="mision" class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1583212292454-1fe6229603b7?q=80&w=800&auto=format&fit=crop" 
                     class="img-fluid rounded-4 shadow" alt="Nuestra misión">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Nuestra Misión</h2>
                <p class="text-muted mb-4">
                    Inspirar la conservación de los ecosistemas marinos a través de experiencias educativas 
                    inmersivas, investigación científica y programas comunitarios.
                </p>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-eye-fill text-accent fs-4 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Visión</h6>
                                <p class="small text-muted mb-0">Ser referente en educación marina en Latinoamérica para 2030.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-heart-pulse-fill text-accent fs-4 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Valores</h6>
                                <p class="small text-muted mb-0">Respeto, ciencia, educación y sostenibilidad.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

<!-- Conservación -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=800&auto=format&fit=crop" 
                     class="img-fluid rounded-4 shadow" alt="Programas de conservación">
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="badge bg-accent text-dark mb-3">Conservación Activa</span>
                <h2 class="fw-bold mb-4">Protegemos lo que Amamos</h2>
                <p class="text-muted mb-4">
                    Cada entrada que compras contribuye directamente a nuestros programas de conservación:
                </p>
                
                <ul class="list-unstyled mb-4">
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                        <div>
                            <strong class="d-block">Rescate y Rehabilitación</strong>
                            <span class="text-muted small">Atendemos tortugas, aves marinas y mamíferos heridos.</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                        <div>
                            <strong class="d-block">Investigación Científica</strong>
                            <span class="text-muted small">Colaboramos con universidades en estudios de biodiversidad.</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                        <div>
                            <strong class="d-block">Educación Comunitaria</strong>
                            <span class="text-muted small">Talleres gratuitos para escuelas y comunidades costeras.</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">¿Listo para vivir la experiencia?</h2>
        <p class="lead mb-4 opacity-90">Únete a miles de visitantes que han descubierto la magia del océano.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('booking.form') }}" class="btn btn-accent btn-lg px-5">
                <i class="bi bi-calendar-check me-2"></i>Reservar Ahora
            </a>
            <a href="#contacto" class="btn btn-outline-light btn-lg px-5">
                <i class="bi bi-chat-dots me-2"></i>Contáctanos
            </a>
        </div>
    </div>
</section>

@endsection