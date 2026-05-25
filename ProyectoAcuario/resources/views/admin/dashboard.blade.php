@extends('layouts.app')

@section('title', 'Panel de Administración - Acuario Kaiyo')

@push('styles')
<style>
    /* ===== ADMIN DASHBOARD - Estilos específicos ===== */
    .admin-sidebar {
        background: linear-gradient(180deg, var(--prussian), var(--deep-navy));
        min-height: calc(100vh - 76px);
        border-right: 1px solid rgba(18, 130, 162, 0.3);
    }
    
    .admin-sidebar .nav-link {
        color: rgba(254, 252, 251, 0.85);
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        margin-bottom: 0.25rem;
        transition: all 0.2s ease;
    }
    
    .admin-sidebar .nav-link:hover,
    .admin-sidebar .nav-link.active {
        background: rgba(18, 130, 162, 0.2);
        color: var(--white);
        border-left: 3px solid var(--cerulean);
    }
    
    .admin-sidebar .nav-link i {
        width: 20px;
        text-align: center;
        margin-right: 0.5rem;
    }
    
    /* Stats Cards */
    .stat-card {
        border: none;
        border-radius: 1rem;
        background: var(--white);
        box-shadow: 0 4px 20px rgba(10, 17, 40, 0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(10, 17, 40, 0.12);
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .stat-icon.blue { background: linear-gradient(135deg, var(--yale), var(--cerulean)); color: white; }
    .stat-icon.green { background: linear-gradient(135deg, #198754, #20c997); color: white; }
    .stat-icon.orange { background: linear-gradient(135deg, #fd7e14, #ffc107); color: white; }
    .stat-icon.purple { background: linear-gradient(135deg, #6f42c1, #a78bfa); color: white; }
    
    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--prussian);
    }
    .stat-label {
        color: var(--deep-navy);
        font-size: 0.875rem;
        opacity: 0.8;
    }
    .stat-trend {
        font-size: 0.75rem;
    }
    .stat-trend.up { color: #198754; }
    .stat-trend.down { color: #dc3545; }
    
    /* Tables */
    .table-ocean thead th {
        background-color: rgba(3, 64, 120, 0.05);
        border-bottom: 2px solid var(--cerulean);
        font-weight: 600;
        color: var(--prussian);
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-ocean tbody tr {
        transition: background-color 0.2s;
    }
    .table-ocean tbody tr:hover {
        background-color: rgba(18, 130, 162, 0.05);
    }
    
    .badge-status {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
        font-weight: 500;
    }
    .badge-confirmed { background: rgba(25, 135, 84, 0.15); color: #198754; }
    .badge-pending { background: rgba(255, 193, 7, 0.15); color: #856404; }
    .badge-cancelled { background: rgba(220, 53, 69, 0.15); color: #dc3545; }
    .badge-paid { background: rgba(3, 64, 120, 0.15); color: var(--yale); }
    
    /* Progress bars */
    .progress-ocean {
        height: 8px;
        border-radius: 4px;
        background-color: rgba(3, 64, 120, 0.1);
        overflow: hidden;
    }
    .progress-ocean .progress-bar {
        background: linear-gradient(90deg, var(--yale), var(--cerulean));
    }
    
    /* Quick actions */
    .quick-action {
        border: 2px dashed rgba(3, 64, 120, 0.2);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.2s;
        color: var(--prussian);
        text-decoration: none;
        display: block;
    }
    .quick-action:hover {
        border-color: var(--cerulean);
        background: rgba(18, 130, 162, 0.05);
        color: var(--yale);
        transform: translateY(-2px);
    }
    .quick-action i {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.75rem;
        color: var(--cerulean);
    }
    
    /* Responsive sidebar toggle */
    @media (max-width: 991px) {
        .admin-sidebar {
            min-height: auto;
            border-right: none;
            border-bottom: 1px solid rgba(18, 130, 162, 0.3);
            padding-bottom: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        
        <!-- Sidebar (Desktop) -->
        <aside class="col-lg-3 col-xl-2 d-none d-lg-block">
            <div class="admin-sidebar p-3 rounded-3">
                <div class="d-flex align-items-center gap-2 mb-4 px-2">
                    <i class="bi bi-shield-lock-fill text-cerulean fs-5"></i>
                    <span class="fw-bold text-white">Panel Admin</span>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="{{ route('admin.exhibitions.index') }}">
                        <i class="bi bi-water"></i> Exhibiciones
                    </a>
                    <a class="nav-link" href="{{ route('admin.species.index') }}">
                        <i class="bi bi-calendar-check"></i> Especies Marinas
                    </a>
                    <a class="nav-link" href="{{ route('admin.bookings.index') }}">
                        <i class="bi bi-calendar-check"></i> Reservas
                    </a>
                    <a class="nav-link" href="{{ route('admin.timeslots.index') }}">
                        <i class="bi bi-clock"></i> Franjas Horarias
                    </a>
                    <hr class="my-2 border-secondary opacity-25">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">
                        <i class="bi bi-eye"></i> Ver Sitio
                    </a>
                    <a class="nav-link text-danger" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
                    </a>
                </nav>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-lg-9 col-xl-10">
            
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-prussian mb-1">Dashboard</h2>
                    <p class="text-muted mb-0">Resumen de actividad del acuario</p>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-yale px-3 py-2">
                        <i class="bi bi-person-fill me-1"></i>
                        {{ auth()->user()->name }}
                    </span>
                    <span class="badge bg-cerulean px-3 py-2">
                        <i class="bi bi-shield-fill me-1"></i>
                        Administrador
                    </span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <!-- Reservas Hoy -->
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon blue">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ $stats['bookings_today'] ?? 0 }}</div>
                                <div class="stat-label">Reservas hoy</div>
                                <small class="stat-trend up">
                                    <i class="bi bi-arrow-up"></i> +12% vs ayer
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tickets Vendidos -->
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon green">
                                <i class="bi bi-ticket-perforated"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ $stats['tickets_sold_today'] ?? 0 }}</div>
                                <div class="stat-label">Tickets hoy</div>
                                <small class="stat-trend up">
                                    <i class="bi bi-arrow-up"></i> +8% vs ayer
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ingresos -->
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon orange">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div>
                                <div class="stat-value">${{ number_format($stats['revenue_today'] ?? 0, 2) }}</div>
                                <div class="stat-label">Ingresos hoy</div>
                                <small class="stat-trend up">
                                    <i class="bi bi-arrow-up"></i> +15% vs ayer
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visitantes -->
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon purple">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <div class="stat-value">{{ $stats['visitors_today'] ?? 0 }}</div>
                                <div class="stat-label">Visitantes hoy</div>
                                <small class="stat-trend down">
                                    <i class="bi bi-arrow-down"></i> -3% vs ayer
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats del Mes -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold text-prussian">Resumen del Mes</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="fs-4 fw-bold text-yale">{{ $stats['bookings_month'] ?? 0 }}</div>
                            <small class="text-muted">Reservas totales</small>
                        </div>
                        <div class="col-md-4 border-start border-end">
                            <div class="fs-4 fw-bold text-cerulean">${{ number_format($stats['revenue_month'] ?? 0, 2) }}</div>
                            <small class="text-muted">Ingresos del mes</small>
                        </div>
                        <div class="col-md-4">
                            <div class="fs-4 fw-bold text-prussian">{{ $stats['total_customers'] ?? 0 }}</div>
                            <small class="text-muted">Clientes registrados</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Reservas Recientes -->
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold text-prussian">Reservas Recientes</h5>
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-yale">
                                Ver todas <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-ocean mb-0">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Cliente</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentBookings ?? [] as $booking)
                                            <tr>
                                                <td>
                                                    <code class="small">{{ $booking->booking_code }}</code>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold small">{{ $booking->visitor_name }}</div>
                                                    <small class="text-muted">{{ $booking->visitor_email }}</small>
                                                </td>
                                                <td class="fw-semibold">${{ number_format($booking->total_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge badge-status badge-{{ $booking->status }}">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.bookings.show', $booking) }}" 
                                                       class="btn btn-sm btn-outline-secondary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                                    No hay reservas recientes
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ocupación por Exhibición -->
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-semibold text-prussian">Ocupación Hoy</h5>
                        </div>
                        <div class="card-body">
                            @forelse($exhibitionsOccupancy ?? [] as $exhibition)
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold small text-prussian">{{ $exhibition->name }}</span>
                                        <small class="text-muted">
                                            {{ $exhibition->total_slots - $exhibition->available_slots }}/{{ $exhibition->total_slots }} slots
                                        </small>
                                    </div>
                                    @php
                                        $percent = $exhibition->total_slots > 0 
                                            ? round((($exhibition->total_slots - $exhibition->available_slots) / $exhibition->total_slots) * 100) 
                                            : 0;
                                    @endphp
                                    <div class="progress-ocean">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: {{ $percent }}%" 
                                             aria-valuenow="{{ $percent }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $percent }}% ocupado</small>
                                </div>
                            @empty
                                <p class="text-muted text-center py-4">
                                    <i class="bi bi-info-circle me-1"></i>
                                    No hay datos de ocupación disponibles
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-4">
                <h5 class="fw-semibold text-prussian mb-3">Acciones Rápidas</h5>
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <a href="{{ route('admin.exhibitions.create') }}" class="quick-action">
                            <i class="bi bi-plus-circle"></i>
                            <span class="fw-semibold small">Nueva Exhibición</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="{{ route('admin.timeslots.create') }}" class="quick-action">
                            <i class="bi bi-clock-history"></i>
                            <span class="fw-semibold small">Crear Franja</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="{{ route('admin.bookings.index') }}?status=pending" class="quick-action">
                            <i class="bi bi-hourglass-split"></i>
                            <span class="fw-semibold small">Reservas Pendientes</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="{{ route('staff.validator') }}" class="quick-action">
                            <i class="bi bi-qr-code-scan"></i>
                            <span class="fw-semibold small">Validar QR</span>
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Highlight active nav link based on current route
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        document.querySelectorAll('.admin-sidebar .nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>
@endpush