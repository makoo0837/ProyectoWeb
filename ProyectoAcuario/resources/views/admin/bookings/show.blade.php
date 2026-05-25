@extends('layouts.app')

@section('title', 'Reserva #' . $booking->booking_code)

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    .ticket-item { border-left: 3px solid var(--cerulean); background: rgba(3,64,120,0.02); border-radius: 0.5rem; margin-bottom: 0.75rem; padding: 1rem; }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4 text-prussian">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-2"></i>Volver al Listado
            </a>
            
            <div class="d-flex gap-2">
                @if($booking->status === 'pending')
                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Confirmar</button>
                    </form>
                @endif
                
                @if($booking->status === 'confirmed')
                    <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-patch-check me-1"></i>Completar Visita</button>
                    </form>
                @endif

                @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta reserva? Se liberarán los cupos ocupados.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Cancelar Reserva</button>
                    </form>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4" style="background: rgba(25,135,84,0.1); border-left: 4px solid #198754;">
                <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card card-ocean p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-yale"><i class="bi bi-person-badge-fill me-2 text-cerulean"></i>Datos del Comprante</h5>
                    <div class="mb-2"><strong>Nombre:</strong> {{ $booking->visitor_name }}</div>
                    <div class="mb-2"><strong>Email:</strong> {{ $booking->visitor_email }}</div>
                    <div class="mb-2"><strong>Código único:</strong> <span class="badge bg-dark px-2">{{ $booking->booking_code }}</span></div>
                    @if($booking->notes)
                        <div class="mt-3 p-2 bg-light rounded small"><strong>Notas:</strong> {{ $booking->notes }}</div>
                    @endif
                </div>

                <div class="card card-ocean p-4">
                    <h5 class="fw-bold mb-3 text-yale"><i class="bi bi-pencil-square me-2 text-cerulean"></i>Modificar Estados</h5>
                    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Estado del Registro</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>⏳ Pendiente</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>🟢 Confirmada</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>🔵 Completada</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>🔴 Cancelada</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Estado Pago</label>
                                <select name="payment_status" class="form-select form-select-sm">
                                    <option value="pending" {{ $booking->payment_status == 'pending' ? 'selected' : '' }}>⏳ Pendiente</option>
                                    <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>💵 Pagado</option>
                                    <option value="refunded" {{ $booking->payment_status == 'refunded' ? 'selected' : '' }}>🔄 Reembolsado</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Método de Pago</label>
                                <select name="payment_method" class="form-select form-select-sm">
                                    <option value="">-- No Definido --</option>
                                    <option value="cash" {{ $booking->payment_method == 'cash' ? 'selected' : '' }}>Efectivo</option>
                                    <option value="card" {{ $booking->payment_method == 'card' ? 'selected' : '' }}>Tarjeta</option>
                                    <option value="transfer" {{ $booking->payment_method == 'transfer' ? 'selected' : '' }}>Transferencia</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Observaciones / Notas Internas</label>
                            <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Añadir comentarios..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-sm btn-accent w-100"><i class="bi bi-save me-1"></i> Guardar Cambios</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-ocean p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0 text-yale"><i class="bi bi-ticket-detailed-fill me-2 text-cerulean"></i>Pases de Entrada</h5>
                        <span class="fs-4 fw-bold text-success">${{ number_format($booking->total_price ?? 0, 2) }}</span>
                    </div>

                    <div class="overflow-auto" style="max-height: 400px;">
                        @forelse($booking->tickets as $ticket)
                            <div class="ticket-item">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-prussian">Ticket #{{ $ticket->id }}</span>
                                    <span class="badge bg-yale text-capitalize small">{{ $ticket->type ?? 'General' }}</span>
                                </div>
                                <div class="small text-muted mb-1">
                                    <strong>Exhibición:</strong> {{ $ticket->timeSlot?->exhibition?->name ?? 'No especificada' }}
                                </div>
                                <div class="small text-muted">
                                    <strong>Horario asignado:</strong> <i class="bi bi-clock me-1 text-cerulean"></i>{{ $ticket->timeSlot?->start_time ?? 'Sin horario fijado' }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-info-circle d-block mb-2"></i> Esta reserva no posee tickets vinculados.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection