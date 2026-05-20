@extends('layouts.app')
@section('title', 'Reservar Entradas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reserve.css') }}">
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8 text-center">
            <h2 class="fw-bold">Reserva tu Visita</h2>
            <p class="text-muted">Completa los datos para asegurar tu entrada</p>
            <div class="d-flex justify-content-center gap-3 mt-3">
                <span class="badge bg-accent px-3 py-2">1. Horario</span>
                <span class="badge bg-secondary px-3 py-2">2. Entradas</span>
                <span class="badge bg-secondary px-3 py-2">3. Datos</span>
            </div>
        </div>
    </div>

    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
        @csrf
        <div class="row g-4">
            <!-- Columna Izquierda: Selección -->
            <div class="col-lg-7">
                <!-- Paso 1: Fecha y Horario -->
                <div class="card border-0 shadow-sm mb-4 p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-calendar-event me-2"></i>1. Fecha y Horario</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fecha de visita</label>
                            <input type="date" class="form-control" name="date" id="visitDate" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Horario disponible</label>
                            <div class="d-flex flex-wrap gap-2 mt-1" id="slotsContainer">
                                <small class="text-muted">Selecciona una fecha</small>
                            </div>
                            <input type="hidden" name="time_slot_id" id="selectedSlot" required>
                        </div>
                    </div>
                </div>

                <!-- Paso 2: Entradas -->
                <div class="card border-0 shadow-sm mb-4 p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2"></i>2. Tipo de Entradas</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tipo</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="ticketTable"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Paso 3: Datos -->
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-person me-2"></i>3. Datos del Visitante</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" class="form-control" name="visitor_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" name="visitor_email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" name="visitor_phone">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notas o requerimientos (opcional)</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Ej: silla de ruedas, visita escolar..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Resumen Fijo -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 sticky-lg-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Resumen</h5>
                    <div id="summaryBox" class="mb-3">
                        <p class="text-muted small">Selecciona fecha, horario y entradas.</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total</span>
                        <span id="totalAmount">$0.00</span>
                    </div>
                    <button type="submit" class="btn btn-accent w-100 btn-lg" id="submitBtn" disabled>
                        Confirmar Reserva
                    </button>
                    <p class="text-muted small text-center mt-3 mb-0">
                        <i class="bi bi-shield-check me-1"></i>Pago simulado. Entrada digital enviada al correo.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/reserve.js') }}"></script>
@endpush