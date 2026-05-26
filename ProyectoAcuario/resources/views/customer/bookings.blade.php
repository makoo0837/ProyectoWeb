@extends('layouts.app')

@section('title', 'Mis Reservas - Acuario Kaiyo')

@push('styles')
<style>
    /* ===== CUSTOMER BOOKINGS - Estilos específicos ===== */
    .bookings-wrapper {
        min-height: calc(100vh - 76px);
        background: linear-gradient(135deg, 
            rgba(10, 17, 40, 0.03) 0%, 
            rgba(3, 64, 120, 0.08) 50%,
            rgba(18, 130, 162, 0.05) 100%);
    }
    
    .booking-card {
        border: 2px solid rgba(3, 64, 120, 0.1);
        border-radius: 1rem;
        background: var(--white);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .booking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(10, 17, 40, 0.12);
    }
    
    .booking-header {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        color: var(--white);
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .booking-code {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: 2px;
        background: rgba(254, 252, 251, 0.15);
        padding: 0.4rem 1rem;
        border-radius: 0.5rem;
        border: 2px dashed var(--cerulean);
    }
    
    .booking-body {
        padding: 1.5rem;
    }
    
    .ticket-item {
        background: rgba(3, 64, 120, 0.03);
        border-left: 4px solid var(--cerulean);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .ticket-item:last-child { margin-bottom: 0; }
    
    .ticket-info h6 {
        color: var(--prussian);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .ticket-detail {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0.35rem 0;
        font-size: 0.9rem;
    }
    .ticket-detail i {
        color: var(--yale);
        width: 18px;
    }
    
    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-confirmed { background: rgba(25, 135, 84, 0.15); color: #198754; }
    .status-pending { background: rgba(255, 193, 7, 0.15); color: #856404; }
    .status-cancelled { background: rgba(220, 53, 69, 0.15); color: #dc3545; }
    .status-completed { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--white);
        border-radius: 1rem;
        border: 2px dashed rgba(3, 64, 120, 0.2);
    }
    .empty-state i {
        font-size: 4rem;
        color: var(--cerulean);
        opacity: 0.5;
        margin-bottom: 1rem;
    }
    
    .btn-qr {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        border: none;
        color: var(--white);
        font-weight: 600;
    }
    .btn-qr:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(3, 64, 120, 0.3);
        color: var(--white);
    }
    
    /* Pagination */
    .pagination .page-link {
        color: var(--yale);
        border-color: rgba(3, 64, 120, 0.2);
    }
    .pagination .page-item.active .page-link {
        background: var(--yale);
        border-color: var(--yale);
    }
    .pagination .page-link:hover {
        background: rgba(3, 64, 120, 0.1);
        border-color: var(--cerulean);
    }
</style>
@endpush

@section('content')
<div class="bookings-wrapper py-5">
    <div class="container">
        
        <!-- Header -->
        <div class="mb-4">
            <h2 class="fw-bold text-prussian mb-2">
                <i class="bi bi-calendar-check me-2 text-cerulean"></i>Mis Reservas
            </h2>
            <p class="text-muted mb-0">Consulta y gestiona tus reservas de visitas al acuario</p>
        </div>

        @if(session('success'))
            <div class="alert alert-dismissible border-0 shadow-sm mb-4"
                 style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-dismissible border-0 shadow-sm mb-4"
                 style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Reservas -->
        @forelse($bookings as $booking)
            <div class="booking-card">
                <!-- Header de la Reserva -->
                <div class="booking-header">
                    <div>
                        <div class="mb-2">
                            <span class="badge bg-white text-yale me-2">
                                <i class="bi bi-hash me-1"></i>{{ $booking->booking_code }}
                            </span>
                            <span class="status-badge status-{{ $booking->status }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        <small class="opacity-90">
                            <i class="bi bi-calendar-event me-1"></i>
                            Reservado el {{ $booking->booked_at?->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="fs-4 fw-bold mb-1">${{ number_format($booking->total_amount, 2) }}</div>
                        <small class="opacity-90">Total pagado</small>
                    </div>
                </div>
                
                <!-- Body de la Reserva -->
                <div class="booking-body">
                    <!-- Tickets -->
                    <h6 class="fw-semibold text-prussian mb-3">
                        <i class="bi bi-ticket-perforated me-2 text-yale"></i>Entradas
                    </h6>
                    
                    @foreach($booking->tickets as $ticket)
                        <div class="ticket-item">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <h6 class="mb-2 text-prussian">{{ $ticket->timeSlot->exhibition->name }}</h6>
                                    
                                    <div class="ticket-detail">
                                        <i class="bi bi-calendar3"></i>
                                        <span><strong>Fecha:</strong> {{ $ticket->timeSlot->date?->format('d/m/Y') }}</span>
                                    </div>
                                    
                                    <div class="ticket-detail">
                                        <i class="bi bi-clock"></i>
                                        <span><strong>Horario:</strong> 
                                            {{ \Carbon\Carbon::parse($ticket->timeSlot->time_start)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($ticket->timeSlot->time_end)->format('H:i') }}
                                        </span>
                                    </div>
                                    
                                    <div class="ticket-detail">
                                        <i class="bi bi-person"></i>
                                        <span><strong>Tipo:</strong> {{ ucfirst($ticket->ticket_type) }}</span>
                                    </div>
                                    
                                    <div class="ticket-detail">
                                        <i class="bi bi-clock-history"></i>
                                        <span><strong>Duración:</strong> {{ $ticket->timeSlot->exhibition->duration_minutes }} minutos</span>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 text-center">
                                    <div class="mb-2">
                                        @if($ticket->qr_code)
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($ticket->qr_code) }}"
                                                 alt="QR"
                                                 class="img-fluid rounded"
                                                 style="max-width: 120px;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 120px; height: 120px;">
                                                <i class="bi bi-qr-code fs-1 text-muted"></i>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Código de admisión completo --}}
                                    <div class="text-center">
                                        <small class="text-muted d-block mb-1" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:.5px;">
                                            Código de admisión
                                        </small>
                                        <code class="d-block text-break"
                                              style="font-size:0.6rem; background:rgba(3,64,120,0.06); padding:4px 6px; border-radius:4px; cursor:pointer; word-break:break-all; max-width:130px; margin:0 auto;"
                                              title="Clic para copiar"
                                              onclick="copyCode(this, '{{ $ticket->qr_code }}')">
                                            {{ $ticket->qr_code }}
                                        </code>
                                        <small class="text-muted copy-hint" style="font-size:0.6rem;">Clic para copiar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Acciones -->
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button onclick="window.print()" class="btn btn-qr">
                            <i class="bi bi-printer me-2"></i>Imprimir Entradas
                        </button>

                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-yale">
                            <i class="bi bi-eye me-2"></i>Ver Detalles
                        </a>

                        @if($booking->canBeCancelled())
                            <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST"
                                  onsubmit="return confirm('¿Cancelar la reserva {{ $booking->booking_code }}? Esta acción no se puede deshacer.');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-x-circle me-2"></i>Cancelar Reserva
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <!-- Estado Vacío -->
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <h4 class="fw-bold text-prussian mb-2">No tienes reservas</h4>
                <p class="text-muted mb-4">Parece que aún no has reservado tu visita al acuario</p>
                <a href="{{ route('exhibitions.index') }}" class="btn btn-accent btn-lg">
                    <i class="bi bi-water me-2"></i>Explorar Exhibiciones
                </a>
            </div>
        @endforelse

        <!-- Paginación -->
        @if($bookings->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        @endif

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
</script>
@endpush

