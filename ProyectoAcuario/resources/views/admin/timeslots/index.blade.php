@extends('layouts.app')

@section('title', 'Gestión de Franjas Horarias - Admin')

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .admin-sidebar { background: linear-gradient(180deg, var(--prussian), var(--deep-navy)); border-radius: 1rem; padding: 1.5rem; position: sticky; top: 100px; height: fit-content; }
    .admin-sidebar .nav-link { color: rgba(254,252,251,0.85); padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 0.25rem; transition: all 0.2s; }
    .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background: rgba(18,130,162,0.25); color: var(--white); border-left: 3px solid var(--cerulean); }
    .admin-sidebar .nav-link i { width: 22px; text-align: center; margin-right: 0.5rem; }
    .sidebar-brand { color: var(--white); font-weight: 700; font-size: 1.25rem; padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid rgba(18,130,162,0.3); display: flex; align-items: center; gap: 0.5rem; }
    
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    .table-ocean thead th { background: rgba(3,64,120,0.06); border-bottom: 2px solid var(--cerulean); font-weight: 600; color: var(--prussian); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; padding: 1rem 0.75rem; }
    .table-ocean tbody td { padding: 1rem 0.75rem; vertical-align: middle; border-bottom: 1px solid rgba(3,64,120,0.08); }
    .table-ocean tbody tr:hover { background: rgba(18,130,162,0.06); }
    
    @media (max-width: 991px) { .admin-sidebar { position: static; margin-bottom: 2rem; } }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4 text-prussian">
    <div class="container-fluid">
        <div class="row g-4">
            
            <aside class="col-lg-3 col-xl-2">
                <div class="admin-sidebar">
                    <div class="sidebar-brand"><i class="bi bi-shield-lock-fill text-cerulean"></i> Admin Panel</div>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        <a class="nav-link" href="{{ route('admin.exhibitions.index') }}"><i class="bi bi-water"></i> Exhibiciones</a>
                        <a class="nav-link active" href="{{ route('admin.species.index') }}"><i class="bi bi-fish"></i> Especies</a>
                        <a class="nav-link" href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar-check"></i> Reservas</a>
                        <a class="nav-link active" href="{{ route('admin.timeslots.index') }}"><i class="bi bi-clock"></i> Franjas Horarias</a>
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
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Franjas Horarias</h2>
                        <p class="text-muted mb-0">Controla los pases por hora y las capacidades de las exhibiciones</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-yale btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBulk">
                            <i class="bi bi-lightning-charge me-1"></i> Generación Masiva
                        </button>
                        <a href="{{ route('admin.timeslots.create') }}" class="btn btn-accent btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Nueva Franja
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="background: rgba(25,135,84,0.1); border-left: 4px solid #198754;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="collapse mb-4" id="collapseBulk">
                    <div class="card card-ocean p-4 bg-light">
                        <h5 class="fw-bold text-yale mb-3"><i class="bi bi-magic me-2"></i>Generador de Horarios por Lote</h5>
                        <form action="{{ route('admin.timeslots.generate-bulk') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Seleccionar Exhibición</label>
                                <select name="exhibition_id" class="form-select form-select-sm" required>
                                    @foreach($exhibitions ?? [] as $exhibition)
                                        <option value="{{ $exhibition->id }}">{{ $exhibition->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Hora Inicio</label>
                                <input type="time" name="start_time" class="form-control form-control-sm" value="09:00" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Hora Fin</label>
                                <input type="time" name="end_time" class="form-control form-control-sm" value="18:00" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Intervalo (Minutos)</label>
                                <input type="number" name="interval" class="form-control form-control-sm" value="60" min="15" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Capacidad por Turno</label>
                                <input type="number" name="capacity" class="form-control form-control-sm" value="50" min="1" required>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-accent px-4">Generar Cronograma</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Exhibición</th>
                                        <th>Hora de Entrada</th>
                                        <th>Capacidad Máxima</th>
                                        <th>Tickets Vendidos</th>
                                        <th>Disponibilidad</th>
                                        <th>Estado Técnico</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($timeSlots as $slot)
                                        <tr>
                                            <td class="fw-semibold">{{ $slot->exhibition->name ?? 'Global / General' }}</td>
                                            <td class="fw-bold text-yale">
                                                <i class="bi bi-clock me-1 text-cerulean"></i>{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}
                                            </td>
                                            <td>{{ $slot->capacity ?? 'Ilimitada' }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border px-2">
                                                    {{ $slot->tickets_sold ?? 0 }} vendidos
                                                </span>
                                            </td>
                                            <td>
                                                @if($slot->status === 'available')
                                                    <span class="badge bg-success-subtle text-success px-2">Disponible</span>
                                                @else
                                                    <span class="badge bg-danger-subtle text-danger px-2">Lleno / Agotado</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($slot->is_active)
                                                    <span class="text-success small fw-bold"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Activo</span>
                                                @else
                                                    <span class="text-muted small fw-bold"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Cerrado</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    @if($slot->is_active)
                                                        <form action="{{ route('admin.timeslots.close', $slot) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-xs btn-outline-warning" title="Pausar/Cerrar ventas en esta hora">
                                                                <i class="bi bi-lock"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('admin.timeslots.open', $slot) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-xs btn-outline-success" title="Reabrir ventas">
                                                                <i class="bi bi-unlock"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <a href="{{ route('admin.timeslots.edit', $slot) }}" class="btn btn-xs btn-outline-secondary"><i class="bi bi-pencil"></i></a>

                                                    <form action="{{ route('admin.timeslots.destroy', $slot) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este bloque?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-clock-history fs-1 d-block mb-3 opacity-50"></i>
                                                Aún no se configuran franjas horarias operativas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>
@endsection