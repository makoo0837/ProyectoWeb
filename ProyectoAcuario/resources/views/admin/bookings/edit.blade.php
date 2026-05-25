@extends('layouts.app')

@section('title', 'Modificar Reserva #' . $booking->id)

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4 text-prussian">
    <div class="container">
        
        <div class="mb-4">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-2"></i>Volver al listado
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-ocean p-4 p-md-5">
                    <h3 class="fw-bold mb-2 text-yale">Modificar Registro de Reserva</h3>
                    <p class="text-muted mb-4">Utiliza este formulario para reprogramaciones de visitas o conciliación manual de pagos.</p>
                    
                    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">Estado del Pago / Reserva</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>⏳ Pendiente de Pago</option>
                                <option value="paid" {{ $booking->status === 'paid' || $booking->status === 'completed' ? 'selected' : '' }}>🟢 Completado / Pagado</option>
                                <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>🔴 Cancelado / Reembolsado</option>
                            </select>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="visit_date" class="form-label fw-bold">Fecha de Visita</label>
                                <input type="date" class="form-control" id="visit_date" name="visit_date" value="{{ $booking->visit_date }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="time_slot_id" class="form-label fw-bold">Franja Horaria</label>
                                <select class="form-select" id="time_slot_id" name="time_slot_id" required>
                                    @foreach($timeSlots as $slot)
                                        <option value="{{ $slot->id }}" {{ $booking->time_slot_id == $slot->id ? 'selected' : '' }}>
                                            {{ $slot->start_time }} (Cupos: {{ $slot->capacity ?? 'Max' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded mb-4">
                            <div class="small text-muted"><i class="bi bi-info-circle me-1"></i> Nota de seguridad:</div>
                            <small class="text-muted d-block">Para cambiar las cantidades de visitantes (Boletos) se aconseja cancelar esta operación y generar una nueva para evitar desajustes en la pasarela de pagos.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Cancelar</a>
                            <button type="submit" class="btn btn-accent px-4">
                                <i class="bi bi-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection