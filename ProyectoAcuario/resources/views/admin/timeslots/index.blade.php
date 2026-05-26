@extends('layouts.app')

@section('title', 'Gestión de Franjas Horarias - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Franjas Horarias</h2>
                        <p class="text-muted mb-0">Controla los turnos de acceso y las capacidades de cada exhibición</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-yale btn-sm" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseBulk">
                            <i class="bi bi-lightning-charge me-1"></i> Generación Masiva
                        </button>
                        <a href="{{ route('admin.timeslots.create') }}" class="btn btn-accent btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Nueva Franja
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-dismissible border-0 shadow-sm mb-4"
                         style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert border-0 shadow-sm mb-4"
                         style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                {{-- Generación masiva (colapsable) --}}
                <div class="collapse mb-4" id="collapseBulk">
                    <div class="card card-ocean p-4">
                        <h5 class="fw-bold text-yale mb-3">
                            <i class="bi bi-magic me-2 text-cerulean"></i>Generador de Horarios por Lote
                        </h5>
                        <form action="{{ route('admin.timeslots.generate-bulk') }}" method="POST" class="row g-3" id="bulkForm">
                            @csrf

                            {{-- Modo de generación --}}
                            <div class="col-12">
                                <label class="form-label small fw-bold mb-1">Modo de generación</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="generation_mode"
                                               id="modeRange" value="range" checked>
                                        <label class="form-check-label small" for="modeRange">
                                            <i class="bi bi-clock-history me-1"></i>Por rango horario
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="generation_mode"
                                               id="modeCount" value="count">
                                        <label class="form-check-label small" for="modeCount">
                                            <i class="bi bi-list-ol me-1"></i>Por cantidad de franjas
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Exhibición</label>
                                <select name="exhibition_id" class="form-select form-select-sm" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach($exhibitions as $ex)
                                        <option value="{{ $ex->id }}">{{ $ex->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Desde</label>
                                <input type="date" name="date_from" class="form-control form-control-sm"
                                       value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Hasta</label>
                                <input type="date" name="date_to" class="form-control form-control-sm"
                                       value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Hora inicio</label>
                                <input type="time" name="time_start" class="form-control form-control-sm"
                                       value="09:00" required>
                            </div>

                            {{-- Campo: Hora fin (modo rango) --}}
                            <div class="col-6 col-md-2" id="fieldTimeEnd">
                                <label class="form-label small fw-bold">Fin del día</label>
                                <input type="time" name="time_end" class="form-control form-control-sm"
                                       value="18:00">
                            </div>

                            {{-- Campo: Cantidad (modo count) --}}
                            <div class="col-6 col-md-2 d-none" id="fieldSlotCount">
                                <label class="form-label small fw-bold">Nº de franjas</label>
                                <input type="number" name="slot_count" class="form-control form-control-sm"
                                       value="8" min="1" max="100"
                                       placeholder="Ej: 8">
                                <div class="form-text" id="slotCountPreview"></div>
                            </div>

                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-bold">Intervalo (min)</label>
                                <input type="number" name="interval" id="bulkInterval"
                                       class="form-control form-control-sm"
                                       value="60" min="15" max="480" required>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-accent px-4">
                                    <i class="bi bi-magic me-1"></i> Generar Cronograma
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Filtros --}}
                <div class="card card-ocean mb-3 p-3">
                    <form action="{{ route('admin.timeslots.index') }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Exhibición</label>
                            <select name="exhibition_id" class="form-select form-select-sm">
                                <option value="">Todas las exhibiciones</option>
                                @foreach($exhibitions as $ex)
                                    <option value="{{ $ex->id }}" {{ request('exhibition_id') == $ex->id ? 'selected' : '' }}>
                                        {{ $ex->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Fecha</label>
                            <input type="date" name="date" class="form-control form-control-sm"
                                   value="{{ request('date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Estado</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Todos los estados</option>
                                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Disponible</option>
                                <option value="full"      {{ request('status') === 'full'      ? 'selected' : '' }}>Lleno</option>
                                <option value="closed"    {{ request('status') === 'closed'    ? 'selected' : '' }}>Cerrado</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-outline-yale flex-grow-1">
                                <i class="bi bi-funnel"></i>
                            </button>
                            <a href="{{ route('admin.timeslots.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Tabla --}}
                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Exhibición</th>
                                        <th>Fecha</th>
                                        <th>Horario</th>
                                        <th>Vendidos / Cap.</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($timeSlots as $slot)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $slot->exhibition->name ?? '—' }}
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($slot->date)->format('d/m/Y') }}
                                            </td>
                                            <td class="fw-bold text-yale">
                                                <i class="bi bi-clock me-1 text-cerulean"></i>
                                                {{ substr($slot->time_start, 0, 5) }} – {{ substr($slot->time_end, 0, 5) }}
                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ $slot->tickets_sold }}</span>
                                                <span class="text-muted">/ {{ $slot->exhibition->capacity_max ?? '∞' }}</span>
                                            </td>
                                            <td>
                                                @if($slot->status === 'available')
                                                    <span class="status-badge status-available">
                                                        <i class="bi bi-check-circle-fill"></i> Disponible
                                                    </span>
                                                @elseif($slot->status === 'full')
                                                    <span class="status-badge status-full">
                                                        <i class="bi bi-exclamation-circle-fill"></i> Lleno
                                                    </span>
                                                @else
                                                    <span class="status-badge status-closed">
                                                        <i class="bi bi-lock-fill"></i> Cerrado
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <a href="{{ route('admin.timeslots.show', $slot) }}"
                                                       class="btn btn-sm btn-outline-secondary" title="Ver detalle">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    @if($slot->status !== 'closed')
                                                        <form action="{{ route('admin.timeslots.close', $slot) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Cerrar franja">
                                                                <i class="bi bi-lock"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('admin.timeslots.open', $slot) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Abrir franja">
                                                                <i class="bi bi-unlock"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <a href="{{ route('admin.timeslots.edit', $slot) }}"
                                                       class="btn btn-sm btn-outline-yale" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.timeslots.destroy', $slot) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('¿Eliminar esta franja? Solo es posible si no tiene tickets vendidos.');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-clock-history fs-1 d-block mb-3 opacity-40"></i>
                                                No hay franjas horarias configuradas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($timeSlots->hasPages())
                        <div class="card-footer bg-white border-0 py-3">
                            {{ $timeSlots->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const modeRange  = document.getElementById('modeRange');
    const modeCount  = document.getElementById('modeCount');
    const fieldEnd   = document.getElementById('fieldTimeEnd');
    const fieldCount = document.getElementById('fieldSlotCount');
    const timeEndInput  = fieldEnd.querySelector('input');
    const slotCountInput = fieldCount.querySelector('input');
    const intervalInput  = document.getElementById('bulkInterval');
    const preview        = document.getElementById('slotCountPreview');
    const timeStartInput = document.querySelector('input[name="time_start"]');

    function switchMode() {
        const isCount = modeCount.checked;
        fieldEnd.classList.toggle('d-none', isCount);
        fieldCount.classList.toggle('d-none', !isCount);
        timeEndInput.required  = !isCount;
        slotCountInput.required = isCount;
        if (isCount) updatePreview();
    }

    function updatePreview() {
        const start    = timeStartInput.value;
        const count    = parseInt(slotCountInput.value, 10);
        const interval = parseInt(intervalInput.value, 10);
        if (!start || isNaN(count) || isNaN(interval)) { preview.textContent = ''; return; }

        const [h, m]  = start.split(':').map(Number);
        const totalMin = h * 60 + m + count * interval;
        const endH = String(Math.floor(totalMin / 60) % 24).padStart(2, '0');
        const endM = String(totalMin % 60).padStart(2, '0');
        preview.textContent = `Hasta ~${endH}:${endM}`;
    }

    modeRange.addEventListener('change', switchMode);
    modeCount.addEventListener('change', switchMode);
    slotCountInput.addEventListener('input', updatePreview);
    intervalInput.addEventListener('input', updatePreview);
    timeStartInput.addEventListener('input', updatePreview);
})();
</script>
@endpush
