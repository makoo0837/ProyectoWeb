@extends('layouts.app')

@section('title', 'Reserva Confirmada - #' . $booking->booking_code)

@push('styles')
<style>
    /* ===== BOOKING CONFIRMATION - Estilos específicos ===== */
    .confirmation-header {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        color: var(--white);
        border-radius: 1rem;
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .confirmation-header::before {
        content: "";
        position: absolute;
        top: -50%; right: -10%;
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(18,130,162,0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .booking-code {
        font-family: 'Courier New', monospace;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 3px;
        background: rgba(254, 252, 251, 0.15);
        padding: 0.5rem 1.5rem;
        border-radius: 0.5rem;
        display: inline-block;
        margin: 1rem 0;
        border: 2px dashed var(--cerulean);
    }
    
    /* Ticket Cards */
    .ticket-card {
        border: 2px solid rgba(3, 64, 120, 0.15);
        border-radius: 1rem;
        background: var(--white);
        margin-bottom: 1.5rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(10, 17, 40, 0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .ticket-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(10, 17, 40, 0.12);
    }
    
    .ticket-header {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        color: var(--white);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .ticket-body {
        padding: 1.5rem;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1.5rem;
        align-items: center;
    }
    
    .ticket-info h6 {
        color: var(--prussian);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .ticket-info p {
        margin: 0.25rem 0;
        color: var(--deep-navy);
        opacity: 0.9;
    }
    
    .ticket-qr {
        text-align: center;
    }
    .ticket-qr img,
    .ticket-qr .qr-placeholder {
        width: 120px;
        height: 120px;
        border: 3px solid var(--cerulean);
        border-radius: 0.75rem;
        background: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ticket-qr .qr-placeholder {
        font-size: 2rem;
        color: var(--yale);
    }
    
    .ticket-footer {
        background: rgba(3, 64, 120, 0.03);
        padding: 0.75rem 1.5rem;
        border-top: 1px dashed rgba(3, 64, 120, 0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.875rem;
    }
    
    /* Status Badge */
    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-confirmed {
        background: rgba(25, 135, 84, 0.15);
        color: #198754;
    }
    .status-pending {
        background: rgba(255, 193, 7, 0.15);
        color: #856404;
    }
    
    /* Print Styles */
    @media print {
        .no-print { display: none !important; }
        .ticket-card { break-inside: avoid; page-break-inside: avoid; }
        body { background: white !important; }
        .confirmation-header { 
            background: #0A1128 !important; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .ticket-body { grid-template-columns: 1fr; text-align: center; }
        .ticket-qr { margin: 0 auto; }
        .ticket-footer { flex-direction: column; gap: 0.5rem; text-align: center; }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    
    <!-- Header de Confirmación -->
    <div class="confirmation-header text-center">
        <div class="position-relative z-1">
            <i class="bi bi-check-circle-fill text-cerulean fs-1 mb-3"></i>
            <h2 class="fw-bold mb-2">¡Reserva Confirmada! 🎉</h2>
            <p class="lead mb-3 opacity-90">Gracias por visitar Acuario Kaiyo</p>
            
            <div class="booking-code">{{ $booking->booking_code }}</div>
            
            <span class="status-badge status-confirmed">
                <i class="bi bi-check2 me-1"></i>{{ ucfirst($booking->status) }}
            </span>
        </div>
    </div>

    <!-- Información del Visitante -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-semibold text-prussian">
                <i class="bi bi-person-fill me-2 text-yale"></i>Información del Visitante
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nombre</small>
                    <span class="fw-semibold">{{ $booking->visitor_name }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Correo</small>
                    <span class="fw-semibold">{{ $booking->visitor_email }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Teléfono</small>
                    <span class="fw-semibold">{{ $booking->visitor_phone ?? 'No registrado' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Fecha de Reserva</small>
                    <span class="fw-semibold">{{ $booking->booked_at?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Método de Pago</small>
                    <span class="fw-semibold text-capitalize">{{ $booking->payment_method }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Estado de Pago</small>
                    <span class="fw-semibold text-capitalize badge bg-yale">{{ $booking->payment_status }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tickets -->
    <h4 class="fw-bold text-prussian mb-3">
        <i class="bi bi-ticket-perforated-fill me-2 text-cerulean"></i>Tus Entradas
    </h4>

    @forelse($booking->tickets as $ticket)
        <div class="ticket-card">
            <!-- Header del Ticket -->
            <div class="ticket-header">
                <div>
                    <h6 class="mb-0">{{ $ticket->timeSlot->exhibition->name }}</h6>
                    <small class="opacity-90">{{ ucfirst($ticket->ticket_type) }}</small>
                </div>
                <span class="badge bg-white text-yale fw-semibold">
                    ${{ number_format($ticket->price_paid, 2) }}
                </span>
            </div>
            
            <!-- Body del Ticket -->
            <div class="ticket-body">
                <div class="ticket-info">
                    <h6><i class="bi bi-calendar-event me-2 text-yale"></i>Fecha y Hora</h6>
                    <p class="fw-semibold">
                        {{ $ticket->timeSlot->date?->format('d/m/Y') }} • 
                        {{ \Carbon\Carbon::parse($ticket->timeSlot->time_start)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($ticket->timeSlot->time_end)->format('H:i') }}
                    </p>
                    
                    <h6 class="mt-3"><i class="bi bi-info-circle me-2 text-yale"></i>Detalles</h6>
                    <p class="mb-0">
                        Duración: {{ $ticket->timeSlot->exhibition->duration_minutes }} min • 
                        Capacidad: {{ $ticket->timeSlot->exhibition->capacity_max }} personas
                    </p>
                </div>
                
                <div class="ticket-qr">
                    @if($ticket->qr_code)
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($ticket->qr_code) }}"
                             alt="QR Code"
                             class="img-fluid">
                    @else
                        <div class="qr-placeholder">
                            <i class="bi bi-qr-code"></i>
                        </div>
                    @endif

                    {{-- Código de admisión completo --}}
                    <div class="mt-2 text-center" style="max-width: 140px;">
                        <small class="text-muted d-block mb-1" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:.5px;">
                            Código de admisión
                        </small>
                        <code class="d-block text-break"
                              style="font-size:0.6rem; background:rgba(3,64,120,0.06); padding:4px 6px; border-radius:4px; cursor:pointer; word-break:break-all;"
                              title="Clic para copiar"
                              onclick="copyCode(this, '{{ $ticket->qr_code }}')">
                            {{ $ticket->qr_code }}
                        </code>
                        <small class="text-muted copy-hint" style="font-size:0.6rem;">Clic para copiar</small>
                    </div>
                </div>
            </div>
            
            <!-- Footer del Ticket -->
            <div class="ticket-footer">
                <span><i class="bi bi-shield-check me-1 text-cerulean"></i>Válido para entrada única</span>
                <span class="text-muted">ID: {{ Str::limit($ticket->id, 8) }}</span>
            </div>
        </div>
    @empty
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            No se encontraron tickets para esta reserva.
        </div>
    @endforelse

    <!-- Resumen de Pago -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-semibold text-prussian">
                <i class="bi bi-receipt me-2 text-yale"></i>Resumen de Pago
            </h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">Subtotal:</span>
                <span>${{ number_format($booking->total_amount, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">Impuestos:</span>
                <span>Incluidos</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-5 text-prussian">Total Pagado:</span>
                <span class="fw-bold fs-4 text-yale">${{ number_format($booking->total_amount, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Acciones -->
    <div class="d-flex flex-wrap gap-3 mb-5 no-print">
        <button onclick="window.print()" class="btn btn-accent">
            <i class="bi bi-printer me-2"></i>Imprimir Entradas
        </button>
        <a href="{{ route('home') }}" class="btn btn-outline-yale">
            <i class="bi bi-house me-2"></i>Volver al Inicio
        </a>
        @auth
            @if(auth()->user()->role === 'customer')
                <a href="{{ route('customer.bookings') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-grid me-2"></i>Mis Reservas
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-grid me-2"></i>Panel Admin
                </a>
            @endif
        @endauth
    </div>

    <!-- Instrucciones -->
    <div class="alert alert-info border-0" style="background: rgba(18, 130, 162, 0.1);">
        <h6 class="fw-semibold text-prussian mb-2">
            <i class="bi bi-lightbulb me-2"></i>Consejos para tu visita
        </h6>
        <ul class="mb-0 small">
            <li>Llega 15 minutos antes de tu franja horaria para validar tu entrada.</li>
            <li>Presenta este código QR en la entrada del acuario (impreso o en tu móvil).</li>
            <li>Cada ticket es válido para una sola entrada y no es transferible.</li>
            <li>Para cambios o cancelaciones, contacta a <strong>soporte@acuario.test</strong>.</li>
        </ul>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function copyCode(el, code) {
        navigator.clipboard.writeText(code).then(() => {
            const hint = el.nextElementSibling;
            const orig = hint.textContent;
            hint.textContent = '¡Copiado!';
            hint.style.color = '#198754';
            setTimeout(() => { hint.textContent = orig; hint.style.color = ''; }, 2000);
        });
    }
    
    // Copiar código de reserva al portapapeles
    document.querySelector('.booking-code')?.addEventListener('click', function() {
        const code = this.textContent.trim();
        navigator.clipboard.writeText(code).then(() => {
            const original = this.textContent;
            this.textContent = '¡Copiado! 📋';
            setTimeout(() => this.textContent = original, 2000);
        });
    });
</script>
@endpush