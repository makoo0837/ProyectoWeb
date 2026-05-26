@extends('layouts.app')

@section('title', 'Franja Horaria - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Detalle de Franja Horaria</h2>
                        <p class="text-muted mb-0">
                            {{ $timeSlot->exhibition->name }} &mdash;
                            {{ \Carbon\Carbon::parse($timeSlot->date)->format('d/m/Y') }}
                            &mdash; {{ substr($timeSlot->time_start, 0, 5) }} – {{ substr($timeSlot->time_end, 0, 5) }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.timeslots.edit', $timeSlot) }}" class="btn btn-accent btn-sm">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>
                        <a href="{{ route('admin.timeslots.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert border-0 shadow-sm mb-4" style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="row g-4">
                    {{-- Resumen --}}
                    <div class="col-lg-4">
                        <div class="card card-ocean p-4 h-100">
                            <h5 class="fw-bold mb-4 text-yale">
                                <i class="bi bi-clock-fill me-2 text-cerulean"></i>Información
                            </h5>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="text-muted small">Exhibición</div>
                                <div class="fw-semibold">{{ $timeSlot->exhibition->name }}</div>
                            </div>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="text-muted small">Fecha</div>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($timeSlot->date)->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="text-muted small">Horario</div>
                                <div class="fw-semibold">
                                    {{ substr($timeSlot->time_start, 0, 5) }} – {{ substr($timeSlot->time_end, 0, 5) }}
                                </div>
                            </div>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="text-muted small">Estado</div>
                                @if($timeSlot->status === 'available')
                                    <span class="status-badge status-available"><i class="bi bi-check-circle-fill"></i> Disponible</span>
                                @elseif($timeSlot->status === 'full')
                                    <span class="status-badge status-full"><i class="bi bi-exclamation-circle-fill"></i> Lleno</span>
                                @else
                                    <span class="status-badge status-closed"><i class="bi bi-lock-fill"></i> Cerrado</span>
                                @endif
                            </div>

                            <div class="row text-center g-2 mt-1">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="fs-4 fw-bold text-cerulean">{{ $timeSlot->tickets_sold }}</div>
                                        <small class="text-muted">Vendidos</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="fs-4 fw-bold text-yale">{{ $timeSlot->exhibition->capacity_max }}</div>
                                        <small class="text-muted">Capacidad</small>
                                    </div>
                                </div>
                            </div>

                            @php
                                $pct = $timeSlot->exhibition->capacity_max > 0
                                    ? round($timeSlot->tickets_sold / $timeSlot->exhibition->capacity_max * 100)
                                    : 0;
                            @endphp
                            <div class="mt-3">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Ocupación</span><span>{{ $pct }}%</span>
                                </div>
                                <div class="progress" style="height:8px; border-radius:4px; background:rgba(3,64,120,0.1);">
                                    <div class="progress-bar" role="progressbar"
                                         style="width:{{ $pct }}%; background: linear-gradient(90deg, var(--yale), var(--cerulean));">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                @if($timeSlot->status !== 'closed')
                                    <form action="{{ route('admin.timeslots.close', $timeSlot) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <button class="btn btn-outline-warning btn-sm w-100">
                                            <i class="bi bi-lock me-1"></i> Cerrar
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.timeslots.open', $timeSlot) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <button class="btn btn-outline-success btn-sm w-100">
                                            <i class="bi bi-unlock me-1"></i> Abrir
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tickets vendidos --}}
                    <div class="col-lg-8">
                        <div class="card card-ocean h-100">
                            <div class="card-header bg-white border-0 py-3 px-4">
                                <h5 class="fw-bold mb-0 text-yale">
                                    <i class="bi bi-ticket-perforated-fill me-2 text-cerulean"></i>
                                    Tickets en esta franja ({{ $timeSlot->tickets->count() }})
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-ocean mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Tipo</th>
                                                <th>Precio pagado</th>
                                                <th>Reserva</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($timeSlot->tickets as $ticket)
                                                <tr>
                                                    <td class="text-muted small">{{ $ticket->id }}</td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border text-capitalize">
                                                            {{ $ticket->ticket_type }}
                                                        </span>
                                                    </td>
                                                    <td class="fw-semibold">${{ number_format($ticket->price_paid, 2) }}</td>
                                                    <td>
                                                        @if($ticket->booking)
                                                            <a href="{{ route('admin.bookings.show', $ticket->booking) }}"
                                                               class="text-yale fw-semibold small">
                                                                {{ $ticket->booking->booking_code }}
                                                            </a>
                                                            <div class="text-muted small">{{ $ticket->booking->visitor_name }}</div>
                                                        @else
                                                            <span class="text-muted small">Sin reserva</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($ticket->is_used)
                                                            <span class="status-badge status-completed">
                                                                <i class="bi bi-check2-circle"></i> Usado
                                                            </span>
                                                        @else
                                                            <span class="status-badge status-pending">
                                                                <i class="bi bi-hourglass-split"></i> Pendiente
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-5 text-muted">
                                                        <i class="bi bi-ticket fs-2 d-block mb-2 opacity-40"></i>
                                                        No hay tickets vendidos en esta franja.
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
