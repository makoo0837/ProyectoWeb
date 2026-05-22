@extends('layouts.app')

@section('title', $exhibition->name . ' - Admin')

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    
    .exhibition-hero {
        position: relative;
        height: 300px;
        border-radius: 1rem 1rem 0 0;
        overflow: hidden;
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
    }
    .exhibition-hero img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.8;
    }
    .exhibition-hero .overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 2rem;
        background: linear-gradient(to top, rgba(10,17,40,0.95), transparent);
        color: var(--white);
    }
    
    .detail-row {
        display: flex;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(3,64,120,0.1);
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-label {
        font-weight: 600;
        color: var(--deep-navy);
        width: 180px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .detail-label i { color: var(--cerulean); width: 20px; }
    .detail-value {
        color: var(--prussian);
        flex-grow: 1;
        font-weight: 500;
    }
    
    .price-card {
        background: linear-gradient(135deg, rgba(3,64,120,0.05), rgba(18,130,162,0.05));
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
        border: 2px solid rgba(3,64,120,0.1);
    }
    .price-card .price {
        font-size: 2rem;
        font-weight: 700;
        color: var(--yale);
        margin: 0.5rem 0;
    }
    .price-card .label {
        font-size: 0.9rem;
        color: var(--deep-navy);
        opacity: 0.8;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }
    .stat-box {
        background: rgba(3,64,120,0.05);
        border-radius: 0.75rem;
        padding: 1rem;
        text-align: center;
        border: 1px solid rgba(3,64,120,0.1);
    }
    .stat-box .value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--yale);
    }
    .stat-box .label {
        font-size: 0.85rem;
        color: var(--deep-navy);
        opacity: 0.8;
        margin-top: 0.25rem;
    }
    
    .badge-active { background: rgba(25,135,84,0.15); color: #198754; padding: 0.5em 1em; border-radius: 2rem; font-weight: 600; }
    .badge-inactive { background: rgba(108,117,125,0.15); color: #6c757d; padding: 0.5em 1em; border-radius: 2rem; font-weight: 600; }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--prussian);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--cerulean);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Header con acciones -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver al listado
                    </a>
                    <div class="btn-group">
                        <a href="{{ route('admin.exhibitions.edit', $exhibition) }}" class="btn btn-accent">
                            <i class="bi bi-pencil me-2"></i>Editar
                        </a>
                        <form action="{{ route('admin.exhibitions.destroy', $exhibition) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar esta exhibición?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Card Principal -->
                <div class="card card-ocean">
                    <!-- Hero Image -->
                    @if($exhibition->image_main)
                        <div class="exhibition-hero">
                            <img src="{{ asset('storage/' . $exhibition->image_main) }}" alt="{{ $exhibition->name }}">
                            <div class="overlay">
                                <h1 class="fw-bold mb-2">{{ $exhibition->name }}</h1>
                                <p class="mb-0 opacity-90">{{ $exhibition->description }}</p>
                            </div>
                        </div>
                    @else
                        <div class="exhibition-hero d-flex align-items-center justify-content-center">
                            <div class="text-center text-white">
                                <i class="bi bi-water display-1 mb-3"></i>
                                <h1 class="fw-bold mb-2">{{ $exhibition->name }}</h1>
                                <p class="mb-0 opacity-90">{{ $exhibition->description }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="card-body p-4 p-md-5">
                        
                        <!-- Estado y Slug -->
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            @if($exhibition->is_active)
                                <span class="badge-active">
                                    <i class="bi bi-check-circle me-1"></i>Activa
                                </span>
                            @else
                                <span class="badge-inactive">
                                    <i class="bi bi-x-circle me-1"></i>Inactiva
                                </span>
                            @endif
                            <code class="bg-light px-3 py-2 rounded">
                                <i class="bi bi-link-45deg me-1 text-yale"></i>{{ $exhibition->slug }}
                            </code>
                        </div>

                        <div class="row g-4">
                            <!-- Columna Izquierda: Detalles -->
                            <div class="col-lg-6">
                                <h3 class="section-title">
                                    <i class="bi bi-info-circle text-cerulean"></i>Información General
                                </h3>
                                
                                <div class="detail-row">
                                    <div class="detail-label">
                                        <i class="bi bi-card-heading"></i> Nombre
                                    </div>
                                    <div class="detail-value">{{ $exhibition->name }}</div>
                                </div>
                                
                                <div class="detail-row">
                                    <div class="detail-label">
                                        <i class="bi bi-text-paragraph"></i> Descripción
                                    </div>
                                    <div class="detail-value">{{ $exhibition->description }}</div>
                                </div>
                                
                                @if($exhibition->long_description)
                                    <div class="detail-row">
                                        <div class="detail-label">
                                            <i class="bi bi-file-text"></i> Descripción Detallada
                                        </div>
                                        <div class="detail-value">{{ $exhibition->long_description }}</div>
                                    </div>
                                @endif
                                
                                <div class="detail-row">
                                    <div class="detail-label">
                                        <i class="bi bi-people"></i> Capacidad
                                    </div>
                                    <div class="detail-value">
                                        <strong>{{ $exhibition->capacity_max }}</strong> personas máximo
                                    </div>
                                </div>
                                
                                <div class="detail-row">
                                    <div class="detail-label">
                                        <i class="bi bi-clock"></i> Duración
                                    </div>
                                    <div class="detail-value">
                                        {{ $exhibition->duration_minutes }} minutos
                                    </div>
                                </div>
                                
                                <div class="detail-row">
                                    <div class="detail-label">
                                        <i class="bi bi-sort-numeric"></i> Orden
                                    </div>
                                    <div class="detail-value">{{ $exhibition->display_order }}</div>
                                </div>
                            </div>

                            <!-- Columna Derecha: Precios y Stats -->
                            <div class="col-lg-6">
                                <h3 class="section-title">
                                    <i class="bi bi-currency-dollar text-cerulean"></i>Precios
                                </h3>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-4">
                                        <div class="price-card">
                                            <div class="label">Adulto</div>
                                            <div class="price">${{ number_format($exhibition->price_adult, 2) }}</div>
                                            <small class="text-muted">12+ años</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="price-card">
                                            <div class="label">Niño</div>
                                            <div class="price">${{ number_format($exhibition->price_child, 2) }}</div>
                                            <small class="text-muted">3-11 años</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="price-card">
                                            <div class="label">Senior</div>
                                            <div class="price">${{ number_format($exhibition->price_senior, 2) }}</div>
                                            <small class="text-muted">65+ años</small>
                                        </div>
                                    </div>
                                </div>

                                <h3 class="section-title">
                                    <i class="bi bi-graph-up text-cerulean"></i>Estadísticas
                                </h3>
                                
                                <div class="stats-grid">
                                    <div class="stat-box">
                                        <div class="value">{{ $exhibition->timeSlots->count() ?? 0 }}</div>
                                        <div class="label">Franjas Horarias</div>
                                    </div>
                                    <div class="stat-box">
                                        <div class="value">{{ $exhibition->species->count() ?? 0 }}</div>
                                        <div class="label">Especies</div>
                                    </div>
                                    <div class="stat-box">
                                        <div class="value">{{ $exhibition->reviews->count() ?? 0 }}</div>
                                        <div class="label">Reseñas</div>
                                    </div>
                                </div>

                                @if($exhibition->created_at)
                                    <div class="mt-4 p-3 bg-light rounded">
                                        <div class="detail-row mb-2">
                                            <div class="detail-label">
                                                <i class="bi bi-calendar-plus"></i> Creada
                                            </div>
                                            <div class="detail-value">{{ $exhibition->created_at->format('d/m/Y H:i') }}</div>
                                        </div>
                                        <div class="detail-row mb-0">
                                            <div class="detail-label">
                                                <i class="bi bi-calendar-pencil"></i> Actualizada
                                            </div>
                                            <div class="detail-value">{{ $exhibition->updated_at->format('d/m/Y H:i') }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Descripción Larga Completa -->
                        @if($exhibition->long_description)
                            <div class="mt-5">
                                <h3 class="section-title">
                                    <i class="bi bi-journal-text text-cerulean"></i>Descripción Completa
                                </h3>
                                <div class="p-4 bg-light rounded" style="white-space: pre-wrap;">
                                    {{ $exhibition->long_description }}
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection