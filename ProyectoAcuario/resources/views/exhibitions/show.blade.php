@extends('layouts.app')

@section('title', $exhibition->name . ' - Acuario Kaiyo')

@push('styles')
<style>
    .time-slot {
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s ease;
    }
    .time-slot:hover {
        border-color: var(--cerulean);
        transform: translateY(-2px);
    }
    .time-slot.selected {
        border-color: var(--yale);
        background-color: rgba(3, 64, 120, 0.05);
    }
    .time-slot.full {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #f8f9fa !important;
    }
    .ticket-counter .btn {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .ticket-counter input {
        width: 50px;
        text-align: center;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 4px;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('exhibitions.index') }}">Exhibiciones</a></li>
            <li class="breadcrumb-item active">{{ $exhibition->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Columna Izquierda: Imagen + Info -->
        <div class="col-lg-7">
            <!-- Imagen Principal -->
            <div class="rounded-3 overflow-hidden mb-4" style="height: 400px;">
                @if($exhibition->image_main)
                    <img src="{{ asset('storage/' . $exhibition->image_main) }}" 
                         class="w-100 h-100" 
                         style="object-fit: cover;" 
                         alt="{{ $exhibition->name }}">
                @else
                    <div class="bg-gradient-ocean w-100 h-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-water display-1 text-white"></i>
                    </div>
                @endif
            </div>

            <!-- Título y Descripción -->
            <h1 class="fw-bold text-prussian mb-3">{{ $exhibition->name }}</h1>
            <p class="lead text-muted">{{ $exhibition->description }}</p>
            <div class="text-prussian">{{ $exhibition->long_description }}</div>

            <!-- Especies (si existen) -->
            @if($exhibition->species->isNotEmpty())
                <div class="mt-5">
                    <h4 class="fw-bold text-prussian mb-3"><i class="bi bi-fish me-2 text-cerulean"></i>Especies en esta exhibición</h4>
                    <div class="row g-3">
                        @foreach($exhibition->species->take(4) as $species)
                            <div class="col-6 col-md-3">
                                <div class="card text-center h-100">
                                    @if($species->image)
                                        <img src="{{ asset('storage/' . $species->image) }}" 
                                             class="card-img-top" 
                                             alt="{{ $species->common_name }}"
                                             style="height: 100px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 100px;">
                                            <i class="bi bi-fish text-cerulean"></i>
                                        </div>
                                    @endif
                                    <div class="card-body p-2">
                                        <small class="fw-semibold text-prussian">{{ $species->common_name }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Columna Derecha: Formulario de Reserva -->
        <div class="col-lg-5">
            <div class="card shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-yale text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Reservar Visita</h5>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger border-0 small mb-3"
                             style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf

                        <!-- Time Slot ID (se llena con JS) -->
                        <input type="hidden" name="time_slot_id" id="time_slot_id" value="{{ old('time_slot_id') }}">

                        <!-- Selección de Fecha -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">1. Selecciona una fecha</label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_picker"
                                   min="{{ date('Y-m-d') }}"
                                   max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                                   required>
                        </div>

                        <!-- Selección de Horario (se carga con AJAX) -->
                        <div class="mb-4" id="time_slots_container" style="display: none;">
                            <label class="form-label fw-semibold">2. Elige tu horario</label>
                            <div class="d-flex flex-wrap gap-2" id="time_slots_list">
                                <!-- Se llena con JS -->
                            </div>
                            <div id="loading_slots" class="text-center d-none">
                                <div class="spinner-border text-yale" role="status"></div>
                            </div>
                        </div>

                        <!-- Cantidad de Tickets -->
                        <div class="mb-4" id="tickets_section" style="display: none;">
                            <label class="form-label fw-semibold">3. Cantidad de entradas</label>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2 ticket-counter">
                                <label class="mb-0">Adultos (12+ años)</label>
                                <div class="input-group input-group-sm" style="width: 140px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('adult', -1)">−</button>
                                    <input type="number" name="quantity_adult" value="0" min="0" max="10" id="qty_adult" class="form-control text-center" readonly>
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('adult', 1)">+</button>
                                </div>
                            </div>
                            <small class="text-muted d-block mb-2">${{ number_format($exhibition->price_adult, 2) }} c/u</small>

                            <div class="d-flex justify-content-between align-items-center mb-2 ticket-counter">
                                <label class="mb-0">Niños (3-11 años)</label>
                                <div class="input-group input-group-sm" style="width: 140px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('child', -1)">−</button>
                                    <input type="number" name="quantity_child" value="0" min="0" max="10" id="qty_child" class="form-control text-center" readonly>
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('child', 1)">+</button>
                                </div>
                            </div>
                            <small class="text-muted d-block mb-2">${{ number_format($exhibition->price_child, 2) }} c/u</small>

                            <div class="d-flex justify-content-between align-items-center mb-3 ticket-counter">
                                <label class="mb-0">Adultos Mayores (65+)</label>
                                <div class="input-group input-group-sm" style="width: 140px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('senior', -1)">−</button>
                                    <input type="number" name="quantity_senior" value="0" min="0" max="10" id="qty_senior" class="form-control text-center" readonly>
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQty('senior', 1)">+</button>
                                </div>
                            </div>
                            <small class="text-muted d-block mb-3">${{ number_format($exhibition->price_senior, 2) }} c/u</small>
                        </div>

                        <!-- Datos del Visitante -->
                        <div id="visitor_data" style="display: none;">
                            <hr>
                            <label class="form-label fw-semibold">4. Tus datos</label>
                            <input type="text" name="visitor_name" class="form-control mb-2"
                                   placeholder="Nombre completo *"
                                   value="{{ old('visitor_name', auth()->user()?->name) }}" required>
                            <input type="email" name="visitor_email" class="form-control mb-2"
                                   placeholder="Correo electrónico *"
                                   value="{{ old('visitor_email', auth()->user()?->email) }}" required>
                            <input type="tel" name="visitor_phone" class="form-control mb-3"
                                   placeholder="Teléfono (opcional)"
                                   value="{{ old('visitor_phone') }}">
                        </div>

                        <!-- Total y Botón -->
                        <div id="checkout_section" style="display: none;">
                            <hr>
                            <div class="d-flex justify-content-between fw-bold mb-3">
                                <span>Total:</span>
                                <span class="text-yale fs-5" id="total_amount">$0.00</span>
                            </div>
                            <button type="submit" class="btn btn-accent w-100 btn-lg" id="submit_btn" disabled>
                                <i class="bi bi-cart-check me-2"></i>Confirmar Reserva
                            </button>
                            <small class="text-muted d-block text-center mt-2">
                                <i class="bi bi-shield-check me-1"></i>
                                Pago simulado • Cancelación gratuita
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Precios desde Blade a JS
    const prices = {
        adult: {{ $exhibition->price_adult }},
        child: {{ $exhibition->price_child }},
        senior: {{ $exhibition->price_senior }}
    };

    let selectedSlotId = null;

    // Actualizar cantidad de tickets
    function updateQty(type, change) {
        const input = document.getElementById(`qty_${type}`);
        let value = parseInt(input.value) + change;
        if (value < 0) value = 0;
        if (value > 10) value = 10;
        input.value = value;
        calculateTotal();
        toggleCheckout();
    }

    // Calcular total
    function calculateTotal() {
        const adult = parseInt(document.getElementById('qty_adult').value) || 0;
        const child = parseInt(document.getElementById('qty_child').value) || 0;
        const senior = parseInt(document.getElementById('qty_senior').value) || 0;
        
        const total = (adult * prices.adult) + (child * prices.child) + (senior * prices.senior);
        document.getElementById('total_amount').textContent = '$' + total.toFixed(2);
        return total;
    }

    // Mostrar/ocultar sección de checkout
    function toggleCheckout() {
        const total = calculateTotal();
        const hasTickets = total > 0;
        const hasSlot = selectedSlotId !== null;
        
        document.getElementById('checkout_section').style.display = (hasTickets && hasSlot) ? 'block' : 'none';
        document.getElementById('submit_btn').disabled = !(hasTickets && hasSlot);
    }

    // Cargar horarios cuando cambia la fecha
    document.getElementById('date_picker').addEventListener('change', function() {
        const date = this.value;
        const slug = '{{ $exhibition->slug }}';
        
        document.getElementById('time_slots_container').style.display = 'block';
        document.getElementById('loading_slots').classList.remove('d-none');
        document.getElementById('time_slots_list').innerHTML = '';
        document.getElementById('tickets_section').style.display = 'none';
        document.getElementById('visitor_data').style.display = 'none';
        document.getElementById('checkout_section').style.display = 'none';
        selectedSlotId = null;

        fetch(`/exhibitions/${slug}/timeslots?date=${date}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('loading_slots').classList.add('d-none');
                const container = document.getElementById('time_slots_list');
                const slots = data.slots ?? [];

                if (slots.length === 0) {
                    container.innerHTML = '<p class="text-muted small">No hay horarios disponibles para esta fecha.</p>';
                    return;
                }

                slots.forEach(slot => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `btn btn-outline-yale time-slot ${slot.is_full ? 'full' : ''}`;
                    btn.innerHTML = `<small class="d-block fw-semibold">${slot.time}</small><small class="text-muted">${slot.available} lugares</small>`;
                    btn.disabled = slot.is_full;
                    
                    btn.onclick = () => {
                        document.querySelectorAll('.time-slot').forEach(b => b.classList.remove('selected'));
                        btn.classList.add('selected');
                        selectedSlotId = slot.id;
                        document.getElementById('time_slot_id').value = slot.id;
                        document.getElementById('tickets_section').style.display = 'block';
                        document.getElementById('visitor_data').style.display = 'block';
                        toggleCheckout();
                    };
                    
                    container.appendChild(btn);
                });
            })
            .catch(err => {
                console.error('Error cargando horarios:', err);
                document.getElementById('loading_slots').classList.add('d-none');
                document.getElementById('time_slots_list').innerHTML = '<p class="text-danger small">Error al cargar horarios.</p>';
            });
    });

    // Validar form antes de enviar
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const total = calculateTotal();
        if (total === 0) {
            e.preventDefault();
            alert('Por favor selecciona al menos una entrada.');
        }
        if (!selectedSlotId) {
            e.preventDefault();
            alert('Por favor selecciona un horario.');
        }
    });
</script>
@endpush