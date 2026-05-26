@extends('layouts.app')

@section('title', 'Reserva ' . $booking->booking_code . ' - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                {{-- Header --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <div>
                        <h2 class="fw-bold mb-1">Reserva <span class="text-cerulean">{{ $booking->booking_code }}</span></h2>
                        <p class="text-muted mb-0">Creada el {{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @if($booking->status === 'pending')
                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg me-1"></i> Confirmar
                                </button>
                            </form>
                        @endif

                        @if($booking->status === 'confirmed')
                            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-patch-check me-1"></i> Marcar completada
                                </button>
                            </form>
                        @endif

                        @if(!in_array($booking->status, ['cancelled', 'completed']))
                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                  onsubmit="return confirm('¿Cancelar esta reserva? Se liberarán los cupos.');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-x-circle me-1"></i> Cancelar reserva
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert border-0 shadow-sm mb-4"
                         style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="row g-4">

                    {{-- Columna izquierda: datos + edición --}}
                    <div class="col-lg-5">

                        {{-- Datos del visitante --}}
                        <div class="card card-ocean p-4 mb-4">
                            <h5 class="fw-bold mb-3 text-yale">
                                <i class="bi bi-person-badge-fill me-2 text-cerulean"></i>Visitante
                            </h5>
                            <dl class="mb-0 row g-1">
                                <dt class="col-4 text-muted small">Nombre</dt>
                                <dd class="col-8 fw-semibold mb-2">{{ $booking->visitor_name }}</dd>

                                <dt class="col-4 text-muted small">Email</dt>
                                <dd class="col-8 mb-2">{{ $booking->visitor_email }}</dd>

                                @if($booking->visitor_phone)
                                <dt class="col-4 text-muted small">Teléfono</dt>
                                <dd class="col-8 mb-2">{{ $booking->visitor_phone }}</dd>
                                @endif

                                @if($booking->user)
                                <dt class="col-4 text-muted small">Cuenta</dt>
                                <dd class="col-8 mb-2">{{ $booking->user->name }}</dd>
                                @endif
                            </dl>

                            @if($booking->notes)
                                <div class="mt-3 p-2 bg-light rounded small">
                                    <strong>Notas:</strong> {{ $booking->notes }}
                                </div>
                            @endif
                        </div>

                        {{-- Formulario de edición de estados --}}
                        <div class="card card-ocean p-4">
                            <h5 class="fw-bold mb-3 text-yale">
                                <i class="bi bi-pencil-square me-2 text-cerulean"></i>Modificar estados
                            </h5>
                            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                                @csrf @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Estado de la reserva</label>
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending"   {{ $booking->status === 'pending'   ? 'selected' : '' }}>⏳ Pendiente</option>
                                        <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>🟢 Confirmada</option>
                                        <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>🔵 Completada</option>
                                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>🔴 Cancelada</option>
                                    </select>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Estado de pago</label>
                                        <select name="payment_status" class="form-select form-select-sm">
                                            <option value="pending"  {{ $booking->payment_status === 'pending'  ? 'selected' : '' }}>⏳ Pendiente</option>
                                            <option value="paid"     {{ $booking->payment_status === 'paid'     ? 'selected' : '' }}>💵 Pagado</option>
                                            <option value="refunded" {{ $booking->payment_status === 'refunded' ? 'selected' : '' }}>🔄 Reembolsado</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Método de pago</label>
                                        <select name="payment_method" class="form-select form-select-sm">
                                            <option value="">-- Sin definir --</option>
                                            <option value="cash"     {{ $booking->payment_method === 'cash'     ? 'selected' : '' }}>Efectivo</option>
                                            <option value="card"     {{ $booking->payment_method === 'card'     ? 'selected' : '' }}>Tarjeta</option>
                                            <option value="transfer" {{ $booking->payment_method === 'transfer' ? 'selected' : '' }}>Transferencia</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Notas internas</label>
                                    <textarea name="notes" rows="2" class="form-control form-control-sm"
                                              placeholder="Observaciones…">{{ old('notes', $booking->notes) }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-sm btn-accent w-100">
                                    <i class="bi bi-save me-1"></i> Guardar cambios
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Columna derecha: tickets --}}
                    <div class="col-lg-7">
                        <div class="card card-ocean h-100">
                            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0 text-yale">
                                    <i class="bi bi-ticket-detailed-fill me-2 text-cerulean"></i>
                                    Tickets ({{ $booking->tickets->count() }})
                                </h5>
                                <span class="fs-5 fw-bold text-success">
                                    ${{ number_format($booking->total_amount, 2) }}
                                </span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-ocean mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Exhibición</th>
                                                <th>Fecha / Hora</th>
                                                <th>Precio</th>
                                                <th>Usado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($booking->tickets as $ticket)
                                                <tr>
                                                    <td>
                                                        <span class="badge bg-light text-dark border text-capitalize">
                                                            {{ $ticket->ticket_type }}
                                                        </span>
                                                    </td>
                                                    <td class="small fw-semibold">
                                                        {{ $ticket->timeSlot?->exhibition?->name ?? '—' }}
                                                    </td>
                                                    <td class="small">
                                                        @if($ticket->timeSlot)
                                                            <div>{{ \Carbon\Carbon::parse($ticket->timeSlot->date)->format('d/m/Y') }}</div>
                                                            <div class="text-cerulean fw-semibold">
                                                                {{ substr($ticket->timeSlot->time_start, 0, 5) }}
                                                                – {{ substr($ticket->timeSlot->time_end, 0, 5) }}
                                                            </div>
                                                        @else
                                                            <span class="text-muted">Sin horario</span>
                                                        @endif
                                                    </td>
                                                    <td class="fw-semibold">${{ number_format($ticket->price_paid, 2) }}</td>
                                                    <td>
                                                        @if($ticket->is_used)
                                                            <span class="status-badge status-completed">
                                                                <i class="bi bi-check2-circle"></i> Sí
                                                            </span>
                                                        @else
                                                            <span class="status-badge status-pending">
                                                                <i class="bi bi-hourglass-split"></i> No
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4 text-muted">
                                                        <i class="bi bi-ticket d-block fs-2 mb-2 opacity-40"></i>
                                                        No hay tickets vinculados a esta reserva.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>
</div>
@endsection
