@extends('layouts.app')

@section('title', 'Aprende sobre el Océano - Acuario Kaiyo')

@push('styles')
<style>
    .learn-hero {
        background: linear-gradient(135deg, rgba(10,17,40,.90), rgba(3,64,120,.75)),
            url('https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?q=80&w=1920&auto=format&fit=crop');
        background-size: cover; background-position: center;
        min-height: 360px; display: flex; align-items: center; color: #fff;
    }
    /* Tarjetas de datos curiosos */
    .fact-card {
        border: 1px solid rgba(3,64,120,.1);
        border-radius: 1rem;
        background: #fff;
        padding: 1.5rem;
        height: 100%;
        transition: transform .2s, box-shadow .2s;
        box-shadow: 0 2px 12px rgba(10,17,40,.06);
    }
    .fact-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 28px rgba(10,17,40,.1);
    }
    .fact-icon {
        width: 52px; height: 52px; border-radius: .875rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: 1rem; flex-shrink: 0;
    }
    /* IUCN badges */
    .iucn-lc  { background: rgba(98,189,59,.15);  color: #3a8a1a; }
    .iucn-nt  { background: rgba(140,186,82,.15); color: #5c7a1a; }
    .iucn-vu  { background: rgba(255,183,0,.15);  color: #8a6000; }
    .iucn-en  { background: rgba(255,106,0,.15);  color: #8a3200; }
    .iucn-cr  { background: rgba(220,53,69,.15);  color: #8a0012; }
    .iucn-badge {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .3rem .7rem; border-radius: 2rem;
        font-size: .72rem; font-weight: 700; letter-spacing: .4px;
    }
    .iucn-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    /* Tarjetas de especies */
    .species-card {
        border: 1px solid rgba(3,64,120,.1);
        border-radius: 1rem; background: #fff; overflow: hidden;
        box-shadow: 0 2px 12px rgba(10,17,40,.06);
        transition: transform .2s, box-shadow .2s;
        height: 100%;
    }
    .species-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(10,17,40,.1); }
    .species-img { height: 160px; object-fit: cover; width: 100%; }
    .species-placeholder {
        height: 160px; background: linear-gradient(135deg, rgba(10,17,40,.06), rgba(3,64,120,.1));
        display: flex; align-items: center; justify-content: center;
    }
    /* Filtros */
    .filter-btn {
        border: 2px solid rgba(3,64,120,.18);
        border-radius: 2rem; padding: .35rem 1rem;
        font-size: .82rem; font-weight: 600;
        background: #fff; color: var(--prussian); cursor: pointer;
        transition: all .18s;
    }
    .filter-btn.active, .filter-btn:hover {
        background: var(--yale); border-color: var(--yale); color: #fff;
    }
    /* Buscador */
    #speciesSearch { max-width: 340px; }
    .section-divider {
        height: 4px; border-radius: 2px;
        background: linear-gradient(90deg, var(--yale), var(--cerulean));
        width: 60px; margin: .5rem auto 1.5rem;
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="learn-hero">
    <div class="container text-center py-5">
        <span class="badge mb-3" style="background:rgba(18,130,162,.3); color:var(--cerulean); font-size:.85rem; padding:.5rem 1rem; border-radius:2rem;">
            <i class="bi bi-water me-1"></i> Educación marina
        </span>
        <h1 class="display-5 fw-bold mb-3">Aprende sobre el Océano</h1>
        <p class="lead mb-4 mx-auto" style="max-width:580px; opacity:.9;">
            Descubre datos fascinantes del océano y conoce de cerca a las especies que habitan nuestros tanques.
        </p>
        <a href="#especies" class="btn btn-accent btn-lg px-5">
            <i class="bi bi-fish me-2"></i>Explorar especies
        </a>
    </div>
</section>

{{-- ========================= DATOS CURIOSOS ========================= --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="fw-bold text-prussian">Datos Fascinantes del Océano</h2>
            <div class="section-divider"></div>
            <p class="text-muted">El océano cubre el 71% de la Tierra y alberga el 94% de la vida del planeta</p>
        </div>

        <div class="row g-3 mt-3">
            @php
            $facts = [
                ['icon'=>'bi-droplet-fill',      'bg'=>'rgba(18,130,162,.12)',  'color'=>'var(--cerulean)',
                 'title'=>'Profundidad máxima',
                 'num'=>'11 034 m',
                 'text'=>'La Fosa de las Marianas, en el Pacífico, es el punto más profundo conocido del océano. Si el Everest se sumergiera ahí, aún quedarían más de 2 km de agua encima.'],
                ['icon'=>'bi-thermometer-sun',   'bg'=>'rgba(253,126,20,.1)',   'color'=>'#fd7e14',
                 'title'=>'Temperatura promedio',
                 'num'=>'3.5 °C',
                 'text'=>'El 90 % del océano se encuentra en la zona abisal, donde la temperatura ronda los 2–4 °C y reina una oscuridad absoluta.'],
                ['icon'=>'bi-lungs-fill',        'bg'=>'rgba(25,135,84,.1)',    'color'=>'#198754',
                 'title'=>'Oxígeno producido',
                 'num'=>'~50 %',
                 'text'=>'El fitoplancton marino produce aproximadamente la mitad del oxígeno que respiramos, más que todos los bosques terrestres juntos.'],
                ['icon'=>'bi-soundwave',         'bg'=>'rgba(3,64,120,.1)',     'color'=>'var(--yale)',
                 'title'=>'Velocidad del sonido',
                 'num'=>'1 500 m/s',
                 'text'=>'El sonido viaja casi 4.5 veces más rápido bajo el agua que en el aire, lo que permite a las ballenas comunicarse a miles de kilómetros de distancia.'],
                ['icon'=>'bi-water',             'bg'=>'rgba(18,130,162,.1)',   'color'=>'var(--cerulean)',
                 'title'=>'Olas más altas',
                 'num'=>'524 m',
                 'text'=>'En 1958 un megatsunami en Lituya Bay, Alaska, generó la ola más alta jamás registrada: 524 metros, talando árboles a esa altura en las laderas.'],
                ['icon'=>'bi-globe-americas',    'bg'=>'rgba(108,117,125,.1)',  'color'=>'#6c757d',
                 'title'=>'Sin explorar',
                 'num'=>'>80 %',
                 'text'=>'Más del 80 % del fondo oceánico permanece sin cartografiar con detalle. Conocemos mejor la superficie de la Luna y de Marte que el lecho marino.'],
                ['icon'=>'bi-fish',              'bg'=>'rgba(3,64,120,.1)',     'color'=>'var(--yale)',
                 'title'=>'Especies estimadas',
                 'num'=>'+700 000',
                 'text'=>'Se calcula que el océano alberga más de 700 000 especies, aunque los científicos creen que aún quedan cientos de miles por descubrir en las profundidades.'],
                ['icon'=>'bi-recycle',           'bg'=>'rgba(32,201,151,.1)',   'color'=>'#20c997',
                 'title'=>'Ciclo del agua',
                 'num'=>'97 %',
                 'text'=>'El 97 % del agua del planeta está en los océanos. Sin el ciclo hidrológico que los océanos impulsan, la vida terrestre tal como la conocemos sería imposible.'],
                ['icon'=>'bi-shield-fill-check', 'bg'=>'rgba(220,53,69,.1)',    'color'=>'#dc3545',
                 'title'=>'Amenaza humana',
                 'num'=>'8 Mt/año',
                 'text'=>'Se vierten aproximadamente 8 millones de toneladas de plástico al océano cada año. Sin acción, en 2050 habría más plástico que peces en peso en el mar.'],
            ];
            @endphp

            @foreach($facts as $f)
                <div class="col-md-6 col-lg-4">
                    <div class="fact-card d-flex gap-3">
                        <div class="fact-icon" style="background:{{ $f['bg'] }}; color:{{ $f['color'] }};">
                            <i class="bi {{ $f['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <span class="fw-bold fs-5" style="color:{{ $f['color'] }};">{{ $f['num'] }}</span>
                                <span class="fw-semibold small text-prussian">{{ $f['title'] }}</span>
                            </div>
                            <p class="text-muted small mb-0" style="line-height:1.55;">{{ $f['text'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================= ESTADOS DE CONSERVACIÓN ========================= --}}
<section class="py-4" style="background:linear-gradient(135deg,rgba(10,17,40,.03),rgba(3,64,120,.07));">
    <div class="container">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-prussian mb-1">Estados de Conservación UICN</h4>
            <p class="text-muted small">La Unión Internacional para la Conservación de la Naturaleza clasifica el riesgo de extinción de cada especie</p>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            @foreach([
                ['code'=>'LC', 'label'=>'Preocupación Menor',  'class'=>'iucn-lc', 'dot'=>'#62bd3b', 'desc'=>'Especie abundante y de bajo riesgo'],
                ['code'=>'NT', 'label'=>'Casi Amenazada',       'class'=>'iucn-nt', 'dot'=>'#8cba52', 'desc'=>'Podría ser amenazada en el futuro cercano'],
                ['code'=>'VU', 'label'=>'Vulnerable',           'class'=>'iucn-vu', 'dot'=>'#ffb700', 'desc'=>'Alto riesgo de extinción en estado silvestre'],
                ['code'=>'EN', 'label'=>'En Peligro',           'class'=>'iucn-en', 'dot'=>'#ff6a00', 'desc'=>'Muy alto riesgo de extinción en estado silvestre'],
                ['code'=>'CR', 'label'=>'Peligro Crítico',      'class'=>'iucn-cr', 'dot'=>'#dc3545', 'desc'=>'Riesgo extremadamente alto de extinción'],
            ] as $c)
                <div class="text-center" style="min-width:130px;">
                    <span class="iucn-badge {{ $c['class'] }} d-inline-flex mb-1">
                        <span class="iucn-dot" style="background:{{ $c['dot'] }};"></span>
                        {{ $c['code'] }} · {{ $c['label'] }}
                    </span>
                    <div class="text-muted" style="font-size:.7rem;">{{ $c['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================= ESPECIES ========================= --}}
<section class="py-5 bg-white" id="especies">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="fw-bold text-prussian">Especies en Nuestros Tanques</h2>
            <div class="section-divider"></div>
            <p class="text-muted">Conoce a los habitantes del Acuario Kaiyo</p>
        </div>

        @if($species->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-fish fs-1 d-block mb-3 opacity-30"></i>
                Aún no hay especies registradas en el sistema.
            </div>
        @else
            {{-- Barra de búsqueda y filtros --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div class="d-flex flex-wrap gap-2" id="statusFilters">
                    <button class="filter-btn active" data-filter="all">Todas ({{ $species->count() }})</button>
                    @foreach([
                        'Preocupación Menor' => 'iucn-lc',
                        'Casi Amenazada'     => 'iucn-nt',
                        'Vulnerable'         => 'iucn-vu',
                        'En Peligro'         => 'iucn-en',
                        'Peligro Crítico'    => 'iucn-cr',
                    ] as $status => $cls)
                        @php $cnt = $species->where('conservation_status', $status)->count(); @endphp
                        @if($cnt > 0)
                            <button class="filter-btn" data-filter="{{ $status }}">
                                {{ $status }} ({{ $cnt }})
                            </button>
                        @endif
                    @endforeach
                </div>
                <div id="speciesSearch">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0"
                               placeholder="Buscar especie…"
                               oninput="filterSpecies(this.value)">
                    </div>
                </div>
            </div>

            <div id="speciesGrid" class="row g-3">
                @foreach($species as $sp)
                    <div class="col-sm-6 col-md-4 col-lg-3 species-item"
                         data-name="{{ strtolower($sp->common_name) }} {{ strtolower($sp->scientific_name) }}"
                         data-status="{{ $sp->conservation_status }}">
                        <div class="species-card">
                            @if($sp->image)
                                <img src="{{ asset('storage/' . $sp->image) }}"
                                     class="species-img"
                                     alt="{{ $sp->common_name }}">
                            @else
                                <div class="species-placeholder">
                                    <i class="bi bi-fish fs-1 text-yale opacity-40"></i>
                                </div>
                            @endif

                            <div class="p-3">
                                {{-- Estado de conservación --}}
                                @php
                                    $iucnMap = [
                                        'Preocupación Menor' => ['cls'=>'iucn-lc','dot'=>'#62bd3b','code'=>'LC'],
                                        'Casi Amenazada'     => ['cls'=>'iucn-nt','dot'=>'#8cba52','code'=>'NT'],
                                        'Vulnerable'         => ['cls'=>'iucn-vu','dot'=>'#ffb700','code'=>'VU'],
                                        'En Peligro'         => ['cls'=>'iucn-en','dot'=>'#ff6a00','code'=>'EN'],
                                        'Peligro Crítico'    => ['cls'=>'iucn-cr','dot'=>'#dc3545','code'=>'CR'],
                                    ];
                                    $iucn = $iucnMap[$sp->conservation_status] ?? null;
                                @endphp
                                @if($iucn)
                                    <span class="iucn-badge {{ $iucn['cls'] }} mb-2">
                                        <span class="iucn-dot" style="background:{{ $iucn['dot'] }};"></span>
                                        {{ $iucn['code'] }}
                                    </span>
                                @endif

                                <h6 class="fw-bold text-prussian mb-0 text-truncate">{{ $sp->common_name }}</h6>
                                <small class="text-muted fst-italic d-block mb-2 text-truncate">{{ $sp->scientific_name }}</small>

                                @if($sp->description)
                                    <p class="text-muted small mb-2"
                                       style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;line-height:1.4;">
                                        {{ $sp->description }}
                                    </p>
                                @endif

                                @if($sp->exhibition)
                                    <div class="d-flex align-items-center gap-1 mt-2">
                                        <i class="bi bi-water text-cerulean" style="font-size:.8rem;"></i>
                                        <small class="text-muted">{{ $sp->exhibition->name }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="noSpeciesMsg" class="text-center py-5 text-muted d-none">
                <i class="bi bi-search fs-1 d-block mb-3 opacity-30"></i>
                No se encontraron especies con ese criterio.
            </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="py-5" style="background:linear-gradient(135deg,var(--prussian),var(--deep-navy));">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3 text-white">
        <div>
            <h4 class="fw-bold mb-1">¿Quieres conocerlas en persona?</h4>
            <p class="mb-0 opacity-80 small">Reserva tu visita y observa estas especies en sus hábitats del acuario</p>
        </div>
        <a href="{{ route('exhibitions.index') }}" class="btn btn-accent px-5">
            <i class="bi bi-calendar-check me-2"></i>Reservar visita
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    let activeFilter = 'all';
    let activeSearch = '';

    function applyFilters() {
        let visible = 0;
        document.querySelectorAll('.species-item').forEach(el => {
            const matchFilter = activeFilter === 'all' || el.dataset.status === activeFilter;
            const matchSearch = !activeSearch || el.dataset.name.includes(activeSearch);
            const show = matchFilter && matchSearch;
            el.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('noSpeciesMsg').classList.toggle('d-none', visible > 0);
    }

    // Filtros por estado
    document.querySelectorAll('#statusFilters .filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#statusFilters .filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            applyFilters();
        });
    });

    // Búsqueda por nombre
    window.filterSpecies = function (val) {
        activeSearch = val.trim().toLowerCase();
        applyFilters();
    };
})();
</script>
@endpush
