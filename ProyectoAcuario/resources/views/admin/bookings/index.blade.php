@extends('layouts.app')

@section('title', 'Gestión de Reservas - Admin')

@push('styles')
<style>
    /* Estilos del panel de administración integrados */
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
    
    .status-badge { padding: 0.4em 0.8em; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.25rem; }
    .status-confirmed { background: rgba(25,135,84,0.15); color: #198754; }
    .status-completed { background: rgba(13,110,253,0.15); color: #0d6efd; }
    .status-pending { background: rgba(255,193,7,0.15); color: #b58100; }
    .status-cancelled { background: rgba(220,53,69,0.15); color: #dc3545; }
    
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
                        <a class="nav-link" href="{{ route('admin.exhibitions.index') }}"><i class="bi bi-water"></i> Exhibiciones</a>
                        <a class="nav-link active" href="{{ route('admin.species.index') }}"><i class="bi bi-fish"></i> Especies</a>
                        <a class="nav-link active" href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar-check"></i> Reservas</a>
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

            <main class="col-lg-9 col-xl-10 text-prussian">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Control de Reservas</h2>
                        <p class="text-muted mb-0">Gestión global de visitantes, tickets y estados de transacción</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="background: rgba(25,135,84,0.1); border-left: 4px solid #198754;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card card-ocean mb-4 p-3 bg-light">
                    <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-2">
                        <div class="col-12 col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Código, nombre o email..." value="{{ request('search') }}">
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">-- Estado Reserva --</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="payment_status" class="form-select form-select-sm">
                                <option value="">-- Estado Pago --</option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Pagado</option>
                                <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Reembolsado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 d-flex gap-1">
                            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" title="Desde fecha de compra">
                            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" title="Hasta fecha de compra">
                        </div>
                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-outline-yale flex-grow-1"><i class="bi bi-funnel"></i></button>
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </form>
                </div>

                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Código / Código Web</th>
                                        <th>Visitante Principal</th>
                                        <th>Tickets</th>
                                        <th>Total</th>
                                        <th>Estado Pago</th>
                                        <th>Estado Reserva</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $b)
                                        <tr>
                                            <td class="fw-bold text-yale">#{{ $b->booking_code }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $b->visitor_name }}</div>
                                                <small class="text-muted">{{ $b->visitor_email }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="bi bi-ticket-perforated me-1 text-cerulean"></i>{{ $b->tickets->count() }} pases
                                                </span>
                                            </td>
                                            <td class="fw-bold">${{ number_format($b->total_price ?? 0, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $b->payment_status === 'paid' ? 'success' : ($b->payment_status === 'pending' ? 'warning text-dark' : 'danger') }} rounded-pill text-capitalize">
                                                    {{ $b->payment_status }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($b->status === 'confirmed')
                                                    <span class="status-badge status-confirmed"><i class="bi bi-check-circle-fill"></i> Confirmada</span>
                                                @elseif($b->status === 'completed')
                                                    <span class="status-badge status-completed"><i class="bi bi-patch-check-fill"></i> Completada</span>
                                                @elseif($b->status === 'pending')
                                                    <span class="status-badge status-pending"><i class="bi bi-hourglass-split"></i> Pendiente</span>
                                                @else
                                                    <span class="status-badge status-cancelled"><i class="bi bi-x-circle-fill"></i> Cancelada</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary" title="Ver Detalles">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-50"></i>
                                                No se encontraron reservas con los criterios seleccionados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($bookings->hasPages())
                        <div class="card-footer bg-white border-0 pt-3">
                            {{ $bookings->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>
</div>
@endsection