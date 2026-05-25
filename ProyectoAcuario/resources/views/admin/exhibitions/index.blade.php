@extends('layouts.app')

@section('title', 'Gestión de Exhibiciones - Admin')

@push('styles')
<style>
    /* Reutiliza estilos del dashboard + extras para tabla */
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .admin-sidebar { background: linear-gradient(180deg, var(--prussian), var(--deep-navy)); border-radius: 1rem; padding: 1.5rem; position: sticky; top: 100px; height: fit-content; }
    .admin-sidebar .nav-link { color: rgba(254,252,251,0.85); padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 0.25rem; transition: all 0.2s; }
    .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background: rgba(18,130,162,0.25); color: var(--white); border-left: 3px solid var(--cerulean); }
    .admin-sidebar .nav-link i { width: 22px; text-align: center; margin-right: 0.5rem; }
    .sidebar-brand { color: var(--white); font-weight: 700; font-size: 1.25rem; padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid rgba(18,130,162,0.3); display: flex; align-items: center; gap: 0.5rem; }
    
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    .card-ocean .card-header { background: var(--white); border-bottom: 1px solid rgba(3,64,120,0.1); padding: 1rem 1.5rem; }
    .table-ocean thead th { background: rgba(3,64,120,0.06); border-bottom: 2px solid var(--cerulean); font-weight: 600; color: var(--prussian); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; padding: 1rem 0.75rem; }
    .table-ocean tbody td { padding: 1rem 0.75rem; vertical-align: middle; border-bottom: 1px solid rgba(3,64,120,0.08); }
    .table-ocean tbody tr:hover { background: rgba(18,130,162,0.06); }
    
    .badge-active { background: rgba(25,135,84,0.15); color: #198754; padding: 0.4em 0.8em; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }
    .badge-inactive { background: rgba(108,117,125,0.15); color: #6c757d; padding: 0.4em 0.8em; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }
    
    .exhibition-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem; border: 1px solid rgba(3,64,120,0.1); }
    .exhibition-placeholder { width: 50px; height: 50px; background: rgba(3,64,120,0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: var(--yale); }
    
    @media (max-width: 991px) { .admin-sidebar { position: static; margin-bottom: 2rem; } }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">
            
            <aside class="col-lg-3 col-xl-2">
                <div class="admin-sidebar">
                    <div class="sidebar-brand"><i class="bi bi-shield-lock-fill text-cerulean"></i> Admin Panel</div>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        <a class="nav-link active" href="{{ route('admin.exhibitions.index') }}"><i class="bi bi-water"></i> Exhibiciones</a>
                        <a class="nav-link active" href="{{ route('admin.species.index') }}"><i class="bi bi-fish"></i> Especies</a>
                        <a class="nav-link" href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar-check"></i> Reservas</a>
                        <a class="nav-link" href="{{ route('admin.timeslots.index') }}"><i class="bi bi-clock"></i> Franjas Horarias</a>
                        <hr class="my-3 border-secondary opacity-20">
                        <a class="nav-link" href="{{ route('staff.validator') }}" target="_blank"><i class="bi bi-qr-code-scan"></i> Validador QR</a>
                        <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-eye"></i> Ver Sitio</a>
                        <hr class="my-3 border-secondary opacity-20">
                        <a class="nav-link text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-left"></i> Cerrar Sesión</a>
                    </nav>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
            </aside>

            <main class="col-lg-9 col-xl-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div>
                        <h2 class="fw-bold text-prussian mb-1">Gestión de Exhibiciones</h2>
                        <p class="text-muted mb-0">Administra los tanques, precios y disponibilidad</p>
                    </div>
                    <a href="{{ route('admin.exhibitions.create') }}" class="btn btn-accent">
                        <i class="bi bi-plus-lg me-2"></i>Nueva Exhibición
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="background: rgba(25,135,84,0.1); border-left: 4px solid #198754;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Exhibición</th>
                                        <th>Capacidad</th>
                                        <th>Precios (Adulto/Niño)</th>
                                        <th>Duración</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($exhibitions as $ex)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($ex->image_main)
                                                        <img src="{{ asset('storage/' . $ex->image_main) }}" class="exhibition-thumb" alt="{{ $ex->name }}">
                                                    @else
                                                        <div class="exhibition-placeholder"><i class="bi bi-water"></i></div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-semibold text-prussian">{{ $ex->name }}</div>
                                                        <small class="text-muted">{{ $ex->slug }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-yale">{{ $ex->capacity_max }}</span> personas</td>
                                            <td>
                                                <div class="small">${{ number_format($ex->price_adult, 2) }}</div>
                                                <div class="small text-muted">${{ number_format($ex->price_child, 2) }}</div>
                                            </td>
                                            <td>{{ $ex->duration_minutes }} min</td>
                                            <td>
                                                @if($ex->is_active)
                                                    <span class="badge-active"><i class="bi bi-check-circle me-1"></i>Activa</span>
                                                @else
                                                    <span class="badge-inactive"><i class="bi bi-x-circle me-1"></i>Inactiva</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.exhibitions.show', $ex) }}" class="btn btn-outline-secondary" title="Ver">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.exhibitions.edit', $ex) }}" class="btn btn-outline-yale" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    
                                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $ex->id }}" title="Desactivar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="deleteModal{{ $ex->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $ex->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow" style="border-radius: 1rem;">
                                                    <div class="modal-header bg-danger text-white border-0" style="border-radius: 1rem 1rem 0 0;">
                                                        <h5 class="modal-title fw-bold" id="deleteModalLabel{{ $ex->id }}">
                                                            <i class="bi bi-exclamation-triangle-fill me-2"></i> ¿Desactivar exhibición?
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-center">
                                                        <p class="fs-5 fw-bold text-prussian mb-2">Vas a desactivar: "{{ $ex->name }}"</p>
                                                        <p class="text-muted small mb-0">
                                                            Esta acción ocultará el tanque del sitio web público y pausará el agendamiento de nuevas reservas. Puedes revertir esto editando el registro.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer bg-light border-0 justify-content-center" style="border-radius: 0 0 1rem 1rem;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Cancelar</button>
                                                        
                                                        <form action="{{ route('admin.exhibitions.destroy', $ex) }}" method="POST" class="d-inline">
                                                            @csrf 
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">
                                                                Confirmar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                                No hay exhibiciones registradas aún.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($exhibitions->hasPages())
                        <div class="card-footer bg-white border-0 pt-3">
                            {{ $exhibitions->links() }}
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection