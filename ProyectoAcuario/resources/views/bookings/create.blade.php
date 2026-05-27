@extends('layouts.app')

@section('title', 'Reserva tus Entradas')

@push('styles')
<style>
    .booking-hero {
        background: linear-gradient(135deg, var(--prussian) 0%, var(--deep-navy) 100%);
        color: var(--white);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .booking-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: linear-gradient(to top, rgba(254,252,251,1), rgba(254,252,251,0));
        pointer-events: none;
    }
    .card-booking {
        border: none;
        border-radius: 1.25rem;
        box-shadow: 0 10px 30px rgba(10,17,40,0.08);
        background: var(--white);
    }
    .form-step-title {
        color: var(--prussian);
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .form-step-number {
        background: rgba(18,130,162,0.1);
        color: var(--cerulean);
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .price-summary-box {
        background: rgba(3,64,120,0.03);
        border: 1px dashed rgba(3,64,120,0.2);
        border-radius: 0.75rem;
    }
</style>
@endpush

@section('content')
<section class="booking-hero text-center mb-5">
    <div class="container position-relative" style="z-index: 2;">
        <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill mb-2 text-uppercase tracking-wider fw-bold">Pases de Acceso</span>
        <h1 class="display-4 fw-extrabold mb-2">Planifica tu Aventura Marina</h1>
        <p class="lead opacity-75 max-w-2xl mx-auto">Reserva tus entradas anticipadas para asegurar tu lugar en los túneles submarinos y exhibiciones biológicas.</p>
    </div>
</section>

<div class="container mb-5 text-prussian">
    <div class="row g-4 justify-content-center">
        
        <div class="col-lg-7">
            <div class="card card-booking p-4 p-md-5">
                
                {{-- Modifica la ruta según tu archivo de rutas pública, ej: bookings.store --}}
                <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                    @csrf

                    <div class="form-step mb-4">
                        <div class="form-step-title">
                            <span class="form-step-number">1</span> Selección de Experiencia
                        </div>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">¿Qué exhibición deseas visitar?</label>
                                <select name="exhibition_id" id="exhibitionSelect" class="form-select shadow-sm" required>
                                    <option value="">-- Elige una exhibición --</option>
                                    @foreach($exhibitions ?? [] as $exhibition)
                                        <option value="{{ $exhibition->id }}" data-price="{{ $exhibition->price ?? 15.00 }}">
                                            {{ $exhibition->name }} — ${{ number_format($exhibition->price ?? 15.00, 2) }} USD
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Horario de Ingreso (Franja Horaria)</label>
                                <select name="time_slot_id" id="timeSlotSelect" class="form-select shadow-sm" required disabled>
                                    <option value="">-- Selecciona primero la exhibición --</option>
                                </select>
                                <div class="form-text text-muted small">Controlamos el aforo por hora para garantizar una visita cómoda y segura.</div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="form-step mb-4">
                        <div class="form-step-title">
                            <span class="form-step-number">2</span> Número de Visitantes
                        </div>
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-6">
                                <label class="form-label small fw-bold mb-0">Cantidad de Pases / Tickets</label>
                                <p class="text-muted small mb-0">Máximo 10 pases por transacción</p>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" id="btnMinus"><i class="bi bi-dash"></i></button>
                                    <input type="number" name="ticket_count" id="ticketCount" class="form-control text-center fw-bold shadow-sm" value="1" min="1" max="10" readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="btnPlus"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="form-step mb-4">
                        <div class="form-step-title">
                            <span class="form-step-number">3</span> Titular de la Reserva
                        </div>
                        <p class="text-muted small mb-3">Los tickets digitales y el código QR de acceso se enviarán a esta dirección de correo.</p>
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Nombre Completo</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                    <input type="text" name="visitor_name" class="form-control border-start-0" placeholder="Ej: Juan Pérez" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Correo Electrónico</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="visitor_email" class="form-control border-start-0" placeholder="juan.perez@example.com" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-accent w-100 py-3 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-credit-card-2-front me-2"></i> Continuar con la Reserva
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-booking p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold text-yale mb-3"><i class="bi bi-receipt me-2 text-cerulean"></i>Resumen del Ticket</h5>
                
                <div class="price-summary-box p-3 mb-4">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Precio Base (por persona):</span>
                        <span class="fw-bold" id="summaryBasePrice">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Cantidad de pases:</span>
                        <span class="fw-bold" id="summaryCount">x1</span>
                    </div>
                    <hr class="my-2 border-secondary opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-prussian">Total Estimado:</span>
                        <span class="fs-4 fw-extrabold text-cerulean" id="summaryTotal">$0.00</span>
                    </div>
                </div>

                <div class="small text-muted">
                    <div class="d-flex gap-2 mb-2">
                        <i class="bi bi-info-circle text-cerulean flex-shrink-0 mt-0.5"></i>
                        <span>Presenta el código QR impreso o en tu móvil en los torniquetes de entrada.</span>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bi bi-shield-check text-success flex-shrink-0 mt-0.5"></i>
                        <span>Garantía de aforo controlado para una experiencia segura.</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const exhibitionSelect = document.getElementById('exhibitionSelect');
        const timeSlotSelect = document.getElementById('timeSlotSelect');
        const ticketCountInput = document.getElementById('ticketCount');
        const btnMinus = document.getElementById('btnMinus');
        const btnPlus = document.getElementById('btnPlus');

        const summaryBasePrice = document.getElementById('summaryBasePrice');
        const summaryCount = document.getElementById('summaryCount');
        const summaryTotal = document.getElementById('summaryTotal');

        let basePrice = 0;

        // 1. CARGA DINÁMICA DE TIME SLOTS BASADO EN LA EXHIBICIÓN SELECCIONADA
        exhibitionSelect.addEventListener('change', function () {
            const exhibitionId = this.value;
            const selectedOption = this.options[this.selectedIndex];
            
            if (!exhibitionId) {
                timeSlotSelect.innerHTML = '<option value="">-- Selecciona primero la exhibición --</option>';
                timeSlotSelect.disabled = true;
                basePrice = 0;
                updateSummary();
                return;
            }

            basePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            updateSummary();

            // Petición AJAX limpia a tu API para traer las franjas horarias libres
            fetch(`/api/exhibitions/${exhibitionId}/timeslots`)
                .then(response => response.json())
                .then(slots => {
                    timeSlotSelect.innerHTML = '<option value="">-- Elige un horario de entrada --</option>';
                    if (slots.length === 0) {
                        timeSlotSelect.innerHTML = '<option value="">No hay horarios disponibles para esta fecha</option>';
                    } else {
                        slots.forEach(slot => {
                            // Validamos que tenga cupo disponible y esté activo
                            if(slot.is_active && (slot.capacity > (slot.tickets_sold || 0))) {
                                const availableCups = slot.capacity - (slot.tickets_sold || 0);
                                const timeFormatted = slot.start_time.substring(0, 5); // Formato HH:MM
                                timeSlotSelect.innerHTML += `<option value="${slot.id}">${timeFormatted} (${availableCups} cupos libres)</option>`;
                            }
                        });
                    }
                    timeSlotSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error cargando franjas:', error);
                    timeSlotSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
                });
        });

        // 2. CONTROLADOR DE CANTIDAD DE TICKETS (+ / -)
        btnPlus.addEventListener('click', () => {
            let val = parseInt(ticketCountInput.value);
            if (val < 10) {
                ticketCountInput.value = val + 1;
                updateSummary();
            }
        });

        btnMinus.addEventListener('click', () => {
            let val = parseInt(ticketCountInput.value);
            if (val > 1) {
                ticketCountInput.value = val - 1;
                updateSummary();
            }
        });

        // 3. ACTUALIZACIÓN DINÁMICA DEL RESUMEN DE COMPRA
        function updateSummary() {
            const count = parseInt(ticketCountInput.value) || 1;
            const total = basePrice * count;

            summaryBasePrice.innerText = `$${basePrice.toFixed(2)}`;
            summaryCount.innerText = `x${count}`;
            summaryTotal.innerText = `$${total.toFixed(2)}`;
        }
    });
</script>
@endpush