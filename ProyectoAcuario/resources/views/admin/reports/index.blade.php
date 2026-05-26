@extends('layouts.app')

@section('title', 'Reportes - Panel Admin')

@push('styles')
<style>
    .stat-card {
        border: none;
        border-radius: 1rem;
        background: var(--white);
        box-shadow: 0 4px 20px rgba(10, 17, 40, 0.08);
    }
    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
    }
    .stat-icon.blue   { background: linear-gradient(135deg, var(--yale), var(--cerulean)); color: white; }
    .stat-icon.green  { background: linear-gradient(135deg, #198754, #20c997); color: white; }
    .stat-icon.orange { background: linear-gradient(135deg, #fd7e14, #ffc107); color: white; }
    .stat-icon.purple { background: linear-gradient(135deg, #6f42c1, #a78bfa); color: white; }
    .stat-value { font-size: 1.65rem; font-weight: 700; color: var(--prussian); line-height: 1.2; }
    .stat-label { color: var(--deep-navy); font-size: 0.82rem; opacity: .8; }

    /* Conservation status dots */
    .dot-lc  { background: #198754; }
    .dot-nt  { background: #8abe3a; }
    .dot-vu  { background: #ffc107; }
    .dot-en  { background: #fd7e14; }
    .dot-cr  { background: #dc3545; }
    .dot-nc  { background: #6c757d; }
    .status-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Chart container */
    .chart-wrapper { position: relative; height: 220px; }

    /* Exhibition row bars */
    .ex-bar { height: 6px; border-radius: 3px; background: rgba(3,64,120,.08); overflow: hidden; }
    .ex-bar-fill { height: 100%; background: linear-gradient(90deg, var(--yale), var(--cerulean)); border-radius: 3px; }

    /* Print styles */
    @media print {
        .admin-sidebar, .no-print { display: none !important; }
        .col-lg-9, .col-xl-10 { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
        .row.g-4 > .col-lg-3 { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
        .admin-wrapper { background: white !important; }
        body { font-size: 12px; }
        h2 { font-size: 1.4rem !important; }
    }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
<div class="container-fluid">
<div class="row g-4">

    @include('admin.partials.sidebar')

    <main class="col-lg-9 col-xl-10">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-prussian mb-1">
                    <i class="bi bi-file-earmark-bar-graph me-2 text-cerulean"></i>Reportes
                </h2>
                <p class="text-muted mb-0">
                    Período: <strong>{{ \Carbon\Carbon::parse($from)->format('d/m/Y') }}</strong>
                    — <strong>{{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</strong>
                </p>
            </div>
            <div class="d-flex gap-2 no-print">
                <a href="{{ route('admin.reports.download', ['from' => $from, 'to' => $to]) }}"
                   class="btn btn-success">
                    <i class="bi bi-download me-2"></i>Descargar CSV
                </a>
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-2"></i>Imprimir
                </button>
            </div>
        </div>

        {{-- Date range filter --}}
        <div class="card card-ocean mb-4 no-print">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                    <div class="col-sm-4 col-lg-3">
                        <label class="form-label small fw-semibold text-prussian mb-1">Desde</label>
                        <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4 col-lg-3">
                        <label class="form-label small fw-semibold text-prussian mb-1">Hasta</label>
                        <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <button type="submit" class="btn btn-yale btn-sm w-100">
                            <i class="bi bi-funnel me-1"></i>Filtrar
                        </button>
                    </div>
                    <div class="col-auto d-flex gap-2 flex-wrap">
                        @foreach([
                            ['label' => 'Hoy',      'from' => now()->toDateString(),                      'to' => now()->toDateString()],
                            ['label' => 'Semana',   'from' => now()->startOfWeek()->toDateString(),        'to' => now()->toDateString()],
                            ['label' => 'Este mes', 'from' => now()->startOfMonth()->toDateString(),       'to' => now()->toDateString()],
                            ['label' => 'Mes anterior','from'=> now()->subMonth()->startOfMonth()->toDateString(),'to'=>now()->subMonth()->endOfMonth()->toDateString()],
                            ['label' => 'Año',      'from' => now()->startOfYear()->toDateString(),        'to' => now()->toDateString()],
                        ] as $preset)
                            <a href="{{ route('admin.reports.index', ['from' => $preset['from'], 'to' => $preset['to']]) }}"
                               class="btn btn-sm {{ $from === $preset['from'] && $to === $preset['to'] ? 'btn-yale' : 'btn-outline-secondary' }}">
                                {{ $preset['label'] }}
                            </a>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon blue"><i class="bi bi-calendar-check"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($totalBookings) }}</div>
                            <div class="stat-label">Reservas</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon orange"><i class="bi bi-currency-dollar"></i></div>
                        <div>
                            <div class="stat-value">${{ number_format($totalRevenue, 0) }}</div>
                            <div class="stat-label">Ingresos</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon green"><i class="bi bi-ticket-perforated"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($totalTickets) }}</div>
                            <div class="stat-label">Tickets vendidos</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon purple"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($totalVisitors) }}</div>
                            <div class="stat-label">Visitantes (QR)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bookings by status + Exhibition performance --}}
        <div class="row g-4 mb-4">

            {{-- Reservas por estado --}}
            <div class="col-lg-5">
                <div class="card card-ocean h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-semibold text-prussian">
                            <i class="bi bi-pie-chart me-2 text-cerulean"></i>Reservas por Estado
                        </h6>
                    </div>
                    <div class="card-body">
                        @php
                            $statusConfig = [
                                'confirmed' => ['label' => 'Confirmadas', 'class' => 'status-confirmed'],
                                'completed' => ['label' => 'Completadas', 'class' => 'status-completed'],
                                'pending'   => ['label' => 'Pendientes',  'class' => 'status-pending'],
                                'cancelled' => ['label' => 'Canceladas',  'class' => 'status-cancelled'],
                            ];
                        @endphp
                        @forelse($statusConfig as $key => $cfg)
                            @php $row = $bookingsByStatus->get($key); $count = $row ? $row->count : 0; @endphp
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="status-badge {{ $cfg['class'] }}">{{ $cfg['label'] }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="fw-bold">{{ $count }}</span>
                                    @if($totalBookings > 0)
                                        <div style="width:80px; height:6px; background:rgba(3,64,120,.08); border-radius:3px; overflow:hidden;">
                                            <div style="width:{{ round($count/$totalBookings*100) }}%; height:100%; background:var(--cerulean); border-radius:3px;"></div>
                                        </div>
                                        <small class="text-muted" style="width:32px; text-align:right;">{{ round($count/$totalBookings*100) }}%</small>
                                    @endif
                                </div>
                            </div>
                        @empty
                        @endforelse

                        @if($totalBookings === 0)
                            <p class="text-muted text-center py-3 small">Sin reservas en el período</p>
                        @else
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Total ingresos pagados</span>
                                <span class="fw-bold text-yale">${{ number_format($totalRevenue, 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Exhibiciones --}}
            <div class="col-lg-7">
                <div class="card card-ocean h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-semibold text-prussian">
                            <i class="bi bi-water me-2 text-cerulean"></i>Rendimiento por Exhibición
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        @if($exhibitionStats->isEmpty())
                            <p class="text-muted text-center py-4 small">Sin datos de exhibiciones en el período</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-ocean mb-0">
                                    <thead>
                                        <tr>
                                            <th>Exhibición</th>
                                            <th class="text-center">Franjas</th>
                                            <th class="text-center">Tickets</th>
                                            <th class="text-end">Ingresos</th>
                                            <th class="text-center">Visitantes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($exhibitionStats as $ex)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold small">{{ $ex['name'] }}</span>
                                                    @if(!$ex['active'])
                                                        <span class="badge badge-inactive ms-1" style="font-size:.65rem;">Inactiva</span>
                                                    @endif
                                                </td>
                                                <td class="text-center small">{{ $ex['slots'] }}</td>
                                                <td class="text-center small">{{ $ex['tickets'] }}</td>
                                                <td class="text-end fw-semibold small text-yale">${{ number_format($ex['revenue'], 2) }}</td>
                                                <td class="text-center small">{{ $ex['visitors'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr style="background:rgba(3,64,120,.04);">
                                            <td class="fw-semibold small">Total</td>
                                            <td class="text-center small fw-semibold">{{ $exhibitionStats->sum('slots') }}</td>
                                            <td class="text-center small fw-semibold">{{ $exhibitionStats->sum('tickets') }}</td>
                                            <td class="text-end small fw-semibold text-yale">${{ number_format($exhibitionStats->sum('revenue'), 2) }}</td>
                                            <td class="text-center small fw-semibold">{{ $exhibitionStats->sum('visitors') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Daily trend chart --}}
        <div class="card card-ocean mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold text-prussian">
                    <i class="bi bi-graph-up me-2 text-cerulean"></i>Tendencia Diaria de Reservas
                </h6>
                <small class="text-muted">{{ $dailyTrend->count() }} día(s) con actividad</small>
            </div>
            <div class="card-body">
                @if($dailyTrend->isEmpty())
                    <p class="text-muted text-center py-3 small">Sin datos para el período seleccionado</p>
                @else
                    <div class="chart-wrapper">
                        <canvas id="trendChart"></canvas>
                    </div>
                @endif
            </div>
        </div>

        {{-- Species by conservation status --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card card-ocean h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-semibold text-prussian">
                            <i class="bi bi-fish me-2 text-cerulean"></i>Especies en Catálogo
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="fw-bold text-prussian" style="font-size:2rem;">{{ $totalSpecies }}</span>
                            <div class="small text-muted">especies registradas</div>
                        </div>
                        @php
                            $statusDotMap = [
                                'Preocupación Menor' => 'dot-lc',
                                'Casi Amenazada'     => 'dot-nt',
                                'Vulnerable'         => 'dot-vu',
                                'En Peligro'         => 'dot-en',
                                'Peligro Crítico'    => 'dot-cr',
                            ];
                        @endphp
                        @foreach($speciesByStatus as $sp)
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="status-dot {{ $statusDotMap[$sp->conservation_status] ?? 'dot-nc' }}"></span>
                                    <small>{{ $sp->conservation_status ?: 'Sin clasificar' }}</small>
                                </div>
                                <span class="fw-semibold small">{{ $sp->count }}</span>
                            </div>
                        @endforeach
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted d-flex align-items-center gap-1">
                                <i class="bi bi-info-circle"></i>
                                Total clientes registrados: <strong>{{ $totalCustomers }}</strong>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Booking detail table --}}
            <div class="col-lg-8">
                <div class="card card-ocean h-100">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold text-prussian">
                            <i class="bi bi-list-check me-2 text-cerulean"></i>Detalle de Reservas
                            <span class="badge bg-secondary ms-2" style="font-size:.7rem;">{{ $recentBookings->count() }}</span>
                        </h6>
                        @if($recentBookings->count() >= 100)
                            <small class="text-muted">Mostrando últimas 100</small>
                        @endif
                    </div>
                    <div class="card-body p-0" style="max-height:400px; overflow-y:auto;">
                        @if($recentBookings->isEmpty())
                            <p class="text-muted text-center py-4 small">Sin reservas en el período</p>
                        @else
                            <table class="table table-ocean mb-0" style="font-size:.82rem;">
                                <thead style="position:sticky; top:0; z-index:1;">
                                    <tr>
                                        <th>Código</th>
                                        <th>Visitante</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $b)
                                        <tr>
                                            <td><code style="font-size:.75rem;">{{ $b->booking_code }}</code></td>
                                            <td>
                                                <div class="fw-semibold" style="max-width:120px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $b->visitor_name }}</div>
                                                <div class="text-muted" style="font-size:.7rem; max-width:120px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $b->visitor_email }}</div>
                                            </td>
                                            <td class="text-muted">{{ $b->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="status-badge status-{{ $b->status }}">
                                                    {{ ['pending'=>'Pendiente','confirmed'=>'Confirmada','completed'=>'Completada','cancelled'=>'Cancelada'][$b->status] ?? $b->status }}
                                                </span>
                                            </td>
                                            <td class="text-end fw-semibold">${{ number_format($b->total_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer note --}}
        <div class="text-muted small text-end mb-3">
            <i class="bi bi-clock me-1"></i>
            Reporte generado el {{ now()->format('d/m/Y \a \l\a\s H:i') }}
        </div>

    </main>
</div>
</div>
</div>
@endsection

@push('scripts')
@if($dailyTrend->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels   = @json($dailyTrend->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')));
    const counts   = @json($dailyTrend->pluck('count'));
    const revenues = @json($dailyTrend->pluck('revenue')->map(fn($v) => round($v, 2)));

    const ctx = document.getElementById('trendChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Reservas',
                    data: counts,
                    backgroundColor: 'rgba(3,64,120,0.7)',
                    borderColor: 'rgba(3,64,120,1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    yAxisID: 'y',
                },
                {
                    label: 'Ingresos ($)',
                    data: revenues,
                    type: 'line',
                    borderColor: 'rgba(18,130,162,1)',
                    backgroundColor: 'rgba(18,130,162,0.1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y2',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { font: { size: 12 }, boxWidth: 14 } },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            if (ctx.dataset.yAxisID === 'y2') return ' $' + ctx.parsed.y.toFixed(2);
                            return ' ' + ctx.parsed.y + ' reservas';
                        }
                    }
                }
            },
            scales: {
                y:  { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,.05)' } },
                y2: { beginAtZero: true, position: 'right', ticks: { callback: (v) => '$'+v, font: { size: 11 } }, grid: { display: false } },
                x:  { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });
})();
</script>
@endif
@endpush
