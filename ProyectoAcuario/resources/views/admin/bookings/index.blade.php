@extends('layouts.app')

@section('title', 'Gestión de Reservas - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Control de Reservas</h2>
                        <p class="text-muted mb-0">Gestión de visitantes, tickets y estados de pago</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-dismissible border-0 shadow-sm mb-4"
                         style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Filtros --}}
                <div class="card card-ocean mb-3 p-3">
                    <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-12 col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Código, nombre o email…" value="{{ request('search') }}">
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">-- Estado reserva --</option>
                                <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pendiente</option>
                                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="payment_status" class="form-select form-select-sm">
                                <option value="">-- Estado pago --</option>
                                <option value="pending"  {{ request('payment_status') === 'pending'  ? 'selected' : '' }}>Pendiente</option>
                                <option value="paid"     {{ request('payment_status') === 'paid'     ? 'selected' : '' }}>Pagado</option>
                                <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Reembolsado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 d-flex gap-1">
                            <input type="date" name="date_from" class="form-control form-control-sm"
                                   value="{{ request('date_from') }}" title="Desde">
                            <input type="date" name="date_to" class="form-control form-control-sm"
                                   value="{{ request('date_to') }}" title="Hasta">
                        </div>
                        <div class="col-12 col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-outline-yale flex-grow-1">
                                <i class="bi bi-funnel"></i>
                            </button>
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Visitante</th>
                                        <th>Tickets</th>
                                        <th>Total</th>
                                        <th>Pago</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $b)
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-yale">{{ $b->booking_code }}</span>
                                                <div class="text-muted small">
                                                    {{ $b->created_at->format('d/m/Y') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $b->visitor_name }}</div>
                                                <small class="text-muted">{{ $b->visitor_email }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="bi bi-ticket-perforated me-1 text-cerulean"></i>
                                                    {{ $b->tickets->count() }} pases
                                                </span>
                                            </td>
                                            <td class="fw-bold">${{ number_format($b->total_amount, 2) }}</td>
                                            <td>
                                                @if($b->payment_status === 'paid')
                                                    <span class="status-badge status-available">Pagado</span>
                                                @elseif($b->payment_status === 'pending')
                                                    <span class="status-badge status-pending">Pendiente</span>
                                                @else
                                                    <span class="status-badge status-closed">Reembolsado</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($b->status === 'confirmed')
                                                    <span class="status-badge status-confirmed">
                                                        <i class="bi bi-check-circle-fill"></i> Confirmada
                                                    </span>
                                                @elseif($b->status === 'completed')
                                                    <span class="status-badge status-completed">
                                                        <i class="bi bi-patch-check-fill"></i> Completada
                                                    </span>
                                                @elseif($b->status === 'pending')
                                                    <span class="status-badge status-pending">
                                                        <i class="bi bi-hourglass-split"></i> Pendiente
                                                    </span>
                                                @else
                                                    <span class="status-badge status-cancelled">
                                                        <i class="bi bi-x-circle-fill"></i> Cancelada
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.bookings.show', $b) }}"
                                                   class="btn btn-sm btn-outline-secondary" title="Ver detalles">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-40"></i>
                                                No se encontraron reservas con los criterios seleccionados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($bookings->hasPages())
                        <div class="card-footer bg-white border-0 py-3">
                            {{ $bookings->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>
</div>
@endsection
