@extends('layouts.app')

@section('title', 'Información para Visitantes - Acuario Kaiyo')

@push('styles')
<style>
    .info-hero {
        background: linear-gradient(135deg, rgba(10,17,40,.88), rgba(3,64,120,.75)),
            url('https://images.unsplash.com/photo-1504173010664-32509107de04?q=80&w=1920&auto=format&fit=crop');
        background-size: cover; background-position: center;
        min-height: 300px; display: flex; align-items: center; color: #fff;
    }
    .info-section-card {
        border: 1px solid rgba(3,64,120,.1);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 4px 20px rgba(10,17,40,.06);
        overflow: hidden;
    }
    .info-section-card .sec-header {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        color: #fff;
        padding: 1rem 1.5rem;
        display: flex; align-items: center; gap: .75rem;
    }
    .hours-row { border-bottom: 1px solid rgba(3,64,120,.07); padding: .6rem 0; }
    .hours-row:last-child { border-bottom: none; }
    .price-tag {
        background: rgba(3,64,120,.06);
        border-radius: .75rem;
        padding: 1rem;
        border: 1px solid rgba(3,64,120,.1);
        text-align: center;
    }
    .price-tag .amount { font-size: 1.75rem; font-weight: 800; color: var(--yale); }
    .price-tag .type   { font-size: .8rem; color: #6c757d; }
    .rule-item {
        display: flex; align-items: flex-start; gap: .75rem;
        padding: .6rem 0;
        border-bottom: 1px solid rgba(3,64,120,.06);
    }
    .rule-item:last-child { border-bottom: none; }
    .rule-item i { color: var(--cerulean); flex-shrink: 0; margin-top: 2px; }
    .tip-pill {
        background: rgba(18,130,162,.07);
        border-left: 3px solid var(--cerulean);
        border-radius: 0 .5rem .5rem 0;
        padding: .75rem 1rem;
        display: flex; align-items: flex-start; gap: .6rem;
        margin-bottom: .5rem;
    }
    .tip-pill i { color: var(--cerulean); flex-shrink: 0; margin-top: 2px; }
    .map-wrapper {
        border-radius: .75rem;
        overflow: hidden;
        border: 1px solid rgba(3,64,120,.15);
        height: 260px;
    }
    .map-wrapper iframe { width: 100%; height: 100%; border: 0; display: block; }
    .contact-item {
        display: flex; align-items: center; gap: 1rem;
        padding: .75rem 0; border-bottom: 1px solid rgba(3,64,120,.07);
    }
    .contact-item:last-child { border-bottom: none; }
    .contact-item .ci-icon {
        width: 40px; height: 40px; border-radius: .6rem;
        background: rgba(3,64,120,.08); display: flex; align-items: center;
        justify-content: center; color: var(--yale); font-size: 1.1rem; flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="info-hero">
    <div class="container text-center py-4">
        <span class="badge mb-3" style="background:rgba(18,130,162,.3); color:var(--cerulean); font-size:.85rem; padding:.5rem 1rem; border-radius:2rem;">
            <i class="bi bi-info-circle me-1"></i> Antes de tu visita
        </span>
        <h1 class="display-5 fw-bold mb-3">Información para Visitantes</h1>
        <p class="lead mb-0 mx-auto" style="max-width:560px; opacity:.9;">
            Todo lo que necesitas saber para planear tu visita perfecta al Acuario Kaiyo.
        </p>
    </div>
</section>

<section class="py-5" style="background:linear-gradient(135deg,rgba(10,17,40,.02),rgba(3,64,120,.05));">
<div class="container">

    <div class="row g-4">

        {{-- ---- HORARIOS ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-clock fs-5"></i>
                    <span class="fw-semibold">Horarios de Apertura</span>
                </div>
                <div class="p-4">
                    @php
                        $schedule = [
                            ['days' => 'Lunes',              'hours' => 'Cerrado',          'closed' => true],
                            ['days' => 'Martes – Viernes',   'hours' => '9:00 – 18:00',     'closed' => false],
                            ['days' => 'Sábado',             'hours' => '8:00 – 20:00',     'closed' => false],
                            ['days' => 'Domingo',            'hours' => '9:00 – 17:00',     'closed' => false],
                            ['days' => 'Días festivos',      'hours' => '10:00 – 16:00',    'closed' => false],
                        ];
                    @endphp
                    @foreach($schedule as $row)
                        <div class="hours-row d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-prussian">{{ $row['days'] }}</span>
                            @if($row['closed'])
                                <span class="badge" style="background:rgba(220,53,69,.12);color:#dc3545;font-size:.75rem;">Cerrado</span>
                            @else
                                <span class="text-yale fw-bold small">{{ $row['hours'] }}</span>
                            @endif
                        </div>
                    @endforeach

                    <div class="mt-3 p-3 rounded" style="background:rgba(18,130,162,.07); border-left:3px solid var(--cerulean);">
                        <small class="text-prussian"><i class="bi bi-info-circle me-1 text-cerulean"></i>
                        La última entrada se permite 1 hora antes del cierre. Los horarios pueden variar en temporada alta.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- ---- PRECIOS ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-ticket-perforated fs-5"></i>
                    <span class="fw-semibold">Precios de Entrada</span>
                </div>
                <div class="p-4">
                    <p class="text-muted small mb-3">Los precios varían según la exhibición. Los siguientes son rangos orientativos.</p>
                    <div class="row g-2 mb-3">
                        @foreach([
                            ['type' => 'Adulto',       'range' => '$10 – $25',  'note' => '12 años o más'],
                            ['type' => 'Niño',         'range' => '$5 – $15',   'note' => '3 a 11 años'],
                            ['type' => 'Adulto Mayor', 'range' => '$7 – $18',   'note' => '65 años o más'],
                            ['type' => 'Menor de 3',   'range' => 'Gratis',     'note' => 'Sin cargo'],
                        ] as $p)
                            <div class="col-6">
                                <div class="price-tag">
                                    <div class="amount">{{ $p['range'] }}</div>
                                    <div class="fw-semibold text-prussian small">{{ $p['type'] }}</div>
                                    <div class="type">{{ $p['note'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('exhibitions.index') }}" class="btn btn-accent w-100">
                        <i class="bi bi-calendar-check me-1"></i> Ver precios exactos y reservar
                    </a>
                </div>
            </div>
        </div>

        {{-- ---- CÓMO LLEGAR ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-geo-alt fs-5"></i>
                    <span class="fw-semibold">Cómo Llegar</span>
                </div>
                <div class="p-4">
                    {{-- Mapa OpenStreetMap – ubicación de referencia: Acuario de Veracruz --}}
                    <div class="map-wrapper mb-4">
                        <iframe
                            src="https://www.openstreetmap.org/export/embed.html?bbox=-96.1415%2C19.1980%2C-96.1295%2C19.2080&amp;layer=mapnik&amp;marker=19.2030%2C-96.1355"
                            loading="lazy"
                            title="Ubicación Acuario Kaiyo – referencia: Acuario de Veracruz, México">
                        </iframe>
                    </div>
                    <div class="contact-item">
                        <div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <div class="fw-semibold small text-prussian">Dirección</div>
                            <small class="text-muted">Blvd. M. Ávila Camacho s/n, Boca del Río, Veracruz, México</small>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="ci-icon"><i class="bi bi-bus-front-fill"></i></div>
                        <div>
                            <div class="fw-semibold small text-prussian">Transporte público</div>
                            <small class="text-muted">Rutas de autobús 4, 12 y servicios directos desde la terminal</small>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="ci-icon"><i class="bi bi-car-front-fill"></i></div>
                        <div>
                            <div class="fw-semibold small text-prussian">Estacionamiento</div>
                            <small class="text-muted">Estacionamiento en instalaciones, capacidad para 300 vehículos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ---- ACCESIBILIDAD ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-person-wheelchair fs-5"></i>
                    <span class="fw-semibold">Accesibilidad</span>
                </div>
                <div class="p-4">
                    @foreach([
                        ['icon' => 'bi-door-open',        'text' => 'Rampas de acceso en todas las entradas y exhibiciones'],
                        ['icon' => 'bi-person-wheelchair','text' => 'Sillas de ruedas disponibles sin costo en recepción'],
                        ['icon' => 'bi-elevator',         'text' => 'Ascensores en todas las plantas del edificio'],
                        ['icon' => 'bi-ear',              'text' => 'Bucle de inducción magnética en salas de proyección'],
                        ['icon' => 'bi-eye-slash',        'text' => 'Exhibiciones táctiles para visitantes con discapacidad visual'],
                        ['icon' => 'bi-baby',             'text' => 'Sala de lactancia y cambiadores en todos los pisos'],
                        ['icon' => 'bi-p-circle',         'text' => 'Plazas de estacionamiento reservadas para personas con discapacidad'],
                    ] as $item)
                        <div class="rule-item">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <small class="text-muted">{{ $item['text'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ---- QUÉ TRAER ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-bag-check fs-5"></i>
                    <span class="fw-semibold">Qué Traer</span>
                </div>
                <div class="p-4">
                    @foreach([
                        ['icon' => 'bi-phone',          'tip' => 'Tu código QR de reserva (en pantalla o impreso)'],
                        ['icon' => 'bi-person-badge',   'tip' => 'Identificación oficial para descuentos de adulto mayor o estudiante'],
                        ['icon' => 'bi-camera',         'tip' => 'Cámara fotográfica (sin flash en zonas indicadas)'],
                        ['icon' => 'bi-droplet',        'tip' => 'Botella de agua reutilizable (bebidas con tapa permitidas)'],
                        ['icon' => 'bi-jacket',         'tip' => 'Ropa ligera; algunas salas tienen temperatura controlada baja'],
                        ['icon' => 'bi-bag',            'tip' => 'Bolsas y mochilas pequeñas; consigna disponible para artículos grandes'],
                    ] as $item)
                        <div class="tip-pill">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <small class="text-muted">{{ $item['tip'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ---- NORMAS ---- --}}
        <div class="col-lg-6">
            <div class="info-section-card h-100">
                <div class="sec-header">
                    <i class="bi bi-clipboard-check fs-5"></i>
                    <span class="fw-semibold">Normas de Conducta</span>
                </div>
                <div class="p-4">
                    @foreach([
                        ['ok' => false, 'text' => 'No tocar los animales salvo en zonas de contacto designadas'],
                        ['ok' => false, 'text' => 'No alimentar a los animales sin supervisión del personal'],
                        ['ok' => false, 'text' => 'No usar flash fotográfico en acuarios oscuros o cerca de los animales'],
                        ['ok' => false, 'text' => 'No introducir alimentos al interior de las salas'],
                        ['ok' => false, 'text' => 'No correr, gritar ni hacer ruidos que perturben a los animales'],
                        ['ok' => true,  'text' => 'Mascotas de servicio debidamente identificadas son bienvenidas'],
                        ['ok' => true,  'text' => 'Fotografía personal sin flash está permitida en todas las zonas'],
                        ['ok' => true,  'text' => 'Visitas grupales con previa coordinación con recepción'],
                    ] as $rule)
                        <div class="rule-item">
                            <i class="bi {{ $rule['ok'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}"></i>
                            <small class="text-muted">{{ $rule['text'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ---- CONTACTO ---- --}}
        <div class="col-12">
            <div class="info-section-card">
                <div class="sec-header">
                    <i class="bi bi-headset fs-5"></i>
                    <span class="fw-semibold">Contacto y Atención al Visitante</span>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        @foreach([
                            ['icon' => 'bi-telephone-fill',  'label' => 'Teléfono',          'value' => '+52 (55) 1234-5678',         'href' => 'tel:+525512345678'],
                            ['icon' => 'bi-envelope-fill',   'label' => 'Correo general',     'value' => 'hola@acuariokaiyo.test',     'href' => 'mailto:hola@acuariokaiyo.test'],
                            ['icon' => 'bi-headset',         'label' => 'Soporte reservas',   'value' => 'soporte@acuariokaiyo.test',  'href' => 'mailto:soporte@acuariokaiyo.test'],
                            ['icon' => 'bi-instagram',       'label' => 'Instagram',          'value' => '@acuariokaiyo',              'href' => '#'],
                        ] as $c)
                            <div class="col-md-3">
                                <div class="contact-item">
                                    <div class="ci-icon"><i class="bi {{ $c['icon'] }}"></i></div>
                                    <div>
                                        <div class="fw-semibold small text-prussian">{{ $c['label'] }}</div>
                                        <a href="{{ $c['href'] }}" class="text-cerulean small">{{ $c['value'] }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</section>

{{-- CTA --}}
<section class="py-4" style="background:linear-gradient(135deg,var(--prussian),var(--deep-navy));">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3 text-white">
        <div>
            <h5 class="fw-bold mb-1">¿Todo claro? ¡Reserva tu visita!</h5>
            <small class="opacity-75">Asegura tu lugar con anticipación y elige tu horario favorito.</small>
        </div>
        <a href="{{ route('exhibitions.index') }}" class="btn btn-accent px-4">
            <i class="bi bi-calendar-check me-2"></i>Reservar ahora
        </a>
    </div>
</section>

@endsection
