@extends('layouts.app')

@section('title', 'Exhibiciones - Acuario Kaiyo')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Descubre Nuestro Acuario</h1>
        <p class="lead mb-4">Explora las maravillas del mundo submarino con una experiencia inmersiva única.</p>
        <a href="#exhibiciones" class="btn btn-accent btn-lg">
            <i class="bi bi-eye me-2"></i>Ver Exhibiciones
        </a>
    </div>
</section>

<!-- Listado de Exhibiciones -->
<section id="exhibiciones" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-prussian">Nuestras Exhibiciones</h2>
            <p class="text-muted">Selecciona una exhibición para reservar tu visita</p>
        </div>

        @if($exhibitions->isEmpty())
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i>
                No hay exhibiciones disponibles en este momento.
            </div>
        @else
            <div class="row g-4">
                @foreach($exhibitions as $exhibition)
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-hover h-100">
                            <!-- Imagen o placeholder -->
                            @if($exhibition->image_main)
                                <img src="{{ asset('storage/' . $exhibition->image_main) }}" 
                                     class="card-img-top" 
                                     alt="{{ $exhibition->name }}"
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-gradient-ocean d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <i class="bi bi-water display-4 text-white"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-prussian">{{ $exhibition->name }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($exhibition->description, 120) }}</p>
                                
                                <!-- Precios -->
                                <div class="mb-3">
                                    <small class="text-prussian fw-semibold">Precios:</small><br>
                                    <span class="badge bg-yale">Adulto: ${{ number_format($exhibition->price_adult, 2) }}</span>
                                    <span class="badge bg-cerulean">Niño: ${{ number_format($exhibition->price_child, 2) }}</span>
                                </div>
                                
                                <!-- Duración -->
                                <p class="small text-muted mb-3">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $exhibition->duration_minutes }} min estimados
                                </p>
                                
                                <div class="mt-auto">
                                    <a href="{{ route('exhibitions.show', $exhibition->slug) }}" 
                                       class="btn btn-accent w-100">
                                        Ver detalles y reservar <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-deep-navy text-white">
    <div class="container text-center">
        <h3 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2"></i>¿Listo para sumergirte?</h3>
        <p class="mb-4">Reserva tu visita ahora y asegura tu lugar en nuestra aventura submarina.</p>
        <a href="#exhibiciones" class="btn btn-outline-light btn-lg">
            <i class="bi bi-calendar-check me-2"></i>Reservar Ahora
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Smooth scroll para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href'))?.scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
@endpush