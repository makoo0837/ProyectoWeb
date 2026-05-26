@extends('layouts.app')

@section('title', 'Preguntas Frecuentes - Acuario Kaiyo')

@push('styles')
<style>
    .faq-hero {
        background: linear-gradient(135deg, rgba(10,17,40,.88), rgba(0,31,84,.80)),
            url('https://images.unsplash.com/photo-1548438294-1ad5d5f4f063?q=80&w=1920&auto=format&fit=crop');
        background-size: cover; background-position: center;
        min-height: 280px; display: flex; align-items: center; color: #fff;
    }
    .faq-category-btn {
        border: 2px solid rgba(3,64,120,.2);
        border-radius: 2rem;
        padding: .45rem 1.1rem;
        font-size: .85rem;
        font-weight: 600;
        color: var(--prussian);
        background: #fff;
        cursor: pointer;
        transition: all .18s;
    }
    .faq-category-btn.active,
    .faq-category-btn:hover {
        background: var(--yale);
        border-color: var(--yale);
        color: #fff;
    }
    .accordion-item {
        border: 1px solid rgba(3,64,120,.1) !important;
        border-radius: .75rem !important;
        margin-bottom: .75rem;
        overflow: hidden;
    }
    .accordion-button {
        font-weight: 600;
        color: var(--prussian) !important;
        background: #fff !important;
        box-shadow: none !important;
        padding: 1rem 1.25rem;
    }
    .accordion-button:not(.collapsed) {
        color: var(--yale) !important;
        background: rgba(3,64,120,.04) !important;
        border-bottom: 1px solid rgba(3,64,120,.1);
    }
    .accordion-button::after {
        filter: invert(20%) sepia(90%) saturate(500%) hue-rotate(190deg);
    }
    .accordion-body {
        color: #555;
        line-height: 1.7;
        font-size: .925rem;
    }
    .category-icon {
        width: 48px; height: 48px; border-radius: .75rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: .75rem;
    }
    .search-box { max-width: 500px; }
    .faq-group { display: none; }
    .faq-group.active { display: block; }
    .no-results { display: none; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="faq-hero">
    <div class="container text-center py-4">
        <span class="badge mb-3" style="background:rgba(18,130,162,.3); color:var(--cerulean); font-size:.85rem; padding:.5rem 1rem; border-radius:2rem;">
            <i class="bi bi-question-circle me-1"></i> Ayuda
        </span>
        <h1 class="display-5 fw-bold mb-3">Preguntas Frecuentes</h1>
        <p class="lead mb-4 mx-auto" style="max-width:520px; opacity:.9;">
            Encuentra respuestas rápidas a las dudas más comunes sobre tu visita.
        </p>
        {{-- Buscador --}}
        <div class="search-box mx-auto">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="faqSearch" class="form-control border-0"
                       placeholder="Buscar pregunta…" oninput="filterFaq(this.value)">
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background:linear-gradient(135deg,rgba(10,17,40,.02),rgba(3,64,120,.05));">
<div class="container">

    {{-- Filtros de categoría --}}
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5" id="categoryBtns">
        <button class="faq-category-btn active" onclick="showCategory('all', this)">
            <i class="bi bi-grid me-1"></i> Todas
        </button>
        <button class="faq-category-btn" onclick="showCategory('general', this)">
            <i class="bi bi-info-circle me-1"></i> General
        </button>
        <button class="faq-category-btn" onclick="showCategory('reservas', this)">
            <i class="bi bi-calendar-check me-1"></i> Reservas y Tickets
        </button>
        <button class="faq-category-btn" onclick="showCategory('animales', this)">
            <i class="bi bi-fish me-1"></i> Animales
        </button>
        <button class="faq-category-btn" onclick="showCategory('instalaciones', this)">
            <i class="bi bi-building me-1"></i> Instalaciones
        </button>
    </div>

    @php
    $faqs = [
        'general' => [
            'label' => 'General',
            'icon'  => 'bi-info-circle-fill',
            'color' => 'rgba(3,64,120,.1)',
            'tint'  => 'var(--yale)',
            'items' => [
                ['q' => '¿Dónde está ubicado el Acuario Kaiyo?',
                 'a' => 'Estamos en Av. del Océano 1200, Col. Marina. Puedes llegar en metro (Línea 3, estación Acuario), en autobús (rutas 14, 27 y 58) o en vehículo propio con estacionamiento gratuito.'],
                ['q' => '¿Cuáles son los horarios de atención?',
                 'a' => 'Abrimos de martes a viernes de 9:00 a 18:00 h, sábados de 8:00 a 20:00 h y domingos de 9:00 a 17:00 h. Los lunes permanecemos cerrados. En días festivos el horario es de 10:00 a 16:00 h.'],
                ['q' => '¿Cuánto tiempo lleva visitar el acuario completo?',
                 'a' => 'Una visita completa suele tomar entre 2 y 4 horas dependiendo de la exhibición elegida y del ritmo del grupo. Cada exhibición tiene una duración estimada indicada en la descripción.'],
                ['q' => '¿Puedo volver a entrar si salgo?',
                 'a' => 'No. El ticket es válido para una única entrada sin derecho a reingreso. Si necesitas salir temporalmente consulta en recepción para gestionar una excepción.'],
                ['q' => '¿Se permite fotografiar?',
                 'a' => 'Sí, la fotografía personal sin flash está permitida en todas las áreas. Para fotografía profesional o comercial es necesario un permiso previo. Consulta a nuestro equipo.'],
            ],
        ],
        'reservas' => [
            'label' => 'Reservas y Tickets',
            'icon'  => 'bi-ticket-perforated-fill',
            'color' => 'rgba(18,130,162,.1)',
            'tint'  => 'var(--cerulean)',
            'items' => [
                ['q' => '¿Cómo reservo una visita?',
                 'a' => 'Selecciona la exhibición que quieras visitar, elige la fecha y el horario disponible, indica la cantidad de entradas por tipo (adulto, niño, adulto mayor) e introduce tus datos. El pago es inmediato y recibirás tus códigos QR al instante.'],
                ['q' => '¿Puedo reservar sin crear una cuenta?',
                 'a' => 'Sí. Puedes completar la reserva como invitado introduciendo tu nombre, correo y teléfono. Sin embargo, crear una cuenta te permite consultar y gestionar tus reservas desde "Mis Reservas" en cualquier momento.'],
                ['q' => '¿Qué pasa si pierdo mi código QR?',
                 'a' => 'Si tienes cuenta, puedes acceder a "Mis Reservas" y volver a ver tu código QR o el código alfanumérico de admisión. Si reservaste como invitado, puedes encontrar el código QR en el correo de confirmación que recibiste.'],
                ['q' => '¿Puedo cancelar mi reserva?',
                 'a' => 'Sí. Las reservas en estado "Confirmada" o "Pendiente" pueden cancelarse desde "Mis Reservas" en tu perfil, siempre que el horario no haya pasado. Al cancelar, el lugar se libera automáticamente para otros visitantes.'],
                ['q' => '¿Con cuánta anticipación debo reservar?',
                 'a' => 'Puedes reservar hasta el mismo día mientras haya lugares disponibles. Para fechas especiales o fines de semana te recomendamos reservar con al menos 2 días de anticipación.'],
                ['q' => '¿Qué formas de pago aceptan?',
                 'a' => 'Actualmente el sistema procesa pagos con tarjeta de crédito y débito. El pago es seguro y se confirma de inmediato.'],
                ['q' => '¿Los niños menores de 3 años pagan entrada?',
                 'a' => 'No. Los menores de 3 años entran gratuitamente sin necesidad de reservar ticket. Solo debes informarlo en recepción al llegar.'],
            ],
        ],
        'animales' => [
            'label' => 'Animales',
            'icon'  => 'bi-fish-fill',
            'color' => 'rgba(25,135,84,.1)',
            'tint'  => '#198754',
            'items' => [
                ['q' => '¿Cuántas especies hay en el acuario?',
                 'a' => 'Contamos con más de 500 especies entre peces, invertebrados marinos, reptiles acuáticos, cetáceos y flora marina, distribuidas en nuestras doce exhibiciones temáticas.'],
                ['q' => '¿Se puede tocar a los animales?',
                 'a' => 'Solo en las zonas de contacto designadas y bajo supervisión de nuestro personal. Tocar animales fuera de estas áreas está prohibido para proteger tanto a los animales como a los visitantes.'],
                ['q' => '¿El acuario tiene tiburones?',
                 'a' => 'Sí. Nuestra exhibición principal cuenta con un túnel subacuático de 30 metros donde podrás ver tiburones, rayas y otras especies pelágicas nadando a tu alrededor.'],
                ['q' => '¿Cómo cuidan el bienestar de los animales?',
                 'a' => 'Contamos con un equipo veterinario disponible las 24 horas. Todos los animales viven en hábitats diseñados para replicar sus condiciones naturales. Participamos además en programas internacionales de reproducción y conservación de especies amenazadas.'],
                ['q' => '¿Tienen actividades de alimentación que pueda ver?',
                 'a' => 'Sí. Consulta el programa diario en recepción o en las pantallas del acuario. Las sesiones de alimentación se realizan a horas fijas y son gratuitas para todos los visitantes con entrada.'],
            ],
        ],
        'instalaciones' => [
            'label' => 'Instalaciones',
            'icon'  => 'bi-building-fill',
            'color' => 'rgba(253,126,20,.1)',
            'tint'  => '#fd7e14',
            'items' => [
                ['q' => '¿Hay cafetería o restaurante?',
                 'a' => 'Sí. Contamos con una cafetería en planta baja y un restaurante temático marino en el segundo piso con vistas al tanque principal. Ambos están abiertos en el horario de visita.'],
                ['q' => '¿Hay tienda de recuerdos?',
                 'a' => 'Sí. Nuestra tienda oficial ofrece souvenirs, libros de biología marina, juguetes educativos y artículos exclusivos del Acuario Kaiyo.'],
                ['q' => '¿El acuario es accesible para personas con movilidad reducida?',
                 'a' => 'Sí. Todas nuestras instalaciones cuentan con rampas, ascensores, baños adaptados y sillas de ruedas disponibles en recepción sin costo. Consulta la sección de Accesibilidad para más detalles.'],
                ['q' => '¿Hay guardería o servicios para familias con bebés?',
                 'a' => 'Sí. Disponemos de sala de lactancia, cambiadores en todos los pisos y carritos para bebés disponibles en recepción. Los niños en carriola entran sin restricción a todas las áreas.'],
                ['q' => '¿Se admiten grupos escolares?',
                 'a' => 'Sí y contamos con programas educativos especiales para grupos escolares. Debes coordinar tu visita con al menos 5 días de anticipación contactando a educacion@acuariokaiyo.test.'],
                ['q' => '¿Hay wifi disponible?',
                 'a' => 'Sí. Ofrecemos wifi gratuito en todas las áreas comunes: cafetería, tienda y salas de espera. En el interior de las exhibiciones la cobertura puede variar.'],
            ],
        ],
    ];
    @endphp

    {{-- ¿No encontré respuesta? --}}
    <div class="no-results text-center py-5 text-muted" id="noResults">
        <i class="bi bi-search fs-1 d-block mb-3 opacity-40"></i>
        No se encontraron preguntas que coincidan con tu búsqueda.
        <a href="mailto:hola@acuariokaiyo.test" class="d-block mt-2 text-yale">
            Escríbenos directamente <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    {{-- Grupos de preguntas --}}
    @foreach($faqs as $key => $group)
        <div class="faq-group {{ $loop->first ? 'active' : '' }}" data-group="{{ $key }}" id="group-{{ $key }}">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="category-icon" style="background:{{ $group['color'] }}; color:{{ $group['tint'] }};">
                    <i class="bi {{ $group['icon'] }}"></i>
                </div>
                <h4 class="fw-bold text-prussian mb-0">{{ $group['label'] }}</h4>
            </div>
            <div class="accordion" id="accordion-{{ $key }}">
                @foreach($group['items'] as $idx => $item)
                    <div class="accordion-item faq-item" data-q="{{ strtolower($item['q']) }} {{ strtolower($item['a']) }}">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq-{{ $key }}-{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                {{ $item['q'] }}
                            </button>
                        </h2>
                        <div id="faq-{{ $key }}-{{ $idx }}"
                             class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                             data-bs-parent="#accordion-{{ $key }}">
                            <div class="accordion-body">
                                {{ $item['a'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    {{-- CTA contacto --}}
    <div class="mt-5 p-4 rounded-3 text-center"
         style="background:linear-gradient(135deg,var(--prussian),var(--deep-navy)); color:#fff;">
        <h5 class="fw-bold mb-2">¿No encontraste tu respuesta?</h5>
        <p class="mb-3 opacity-85 small">Nuestro equipo de atención al visitante está disponible para ayudarte.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="mailto:hola@acuariokaiyo.test" class="btn btn-accent btn-sm px-4">
                <i class="bi bi-envelope me-1"></i> Escribirnos
            </a>
            <a href="{{ route('visitor-info') }}" class="btn btn-outline-light btn-sm px-4">
                <i class="bi bi-info-circle me-1"></i> Información de contacto
            </a>
        </div>
    </div>

</div>
</section>

@endsection

@push('scripts')
<script>
    function showCategory(key, btn) {
        document.querySelectorAll('.faq-category-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('faqSearch').value = '';
        document.getElementById('noResults').style.display = 'none';

        document.querySelectorAll('.faq-group').forEach(g => {
            g.classList.toggle('active', key === 'all' || g.dataset.group === key);
        });
    }

    function filterFaq(term) {
        const q = term.trim().toLowerCase();

        // Si no hay búsqueda, mostrar la categoría activa
        if (!q) {
            const activeBtn = document.querySelector('.faq-category-btn.active');
            const key = activeBtn ? activeBtn.getAttribute('onclick').match(/'([^']+)'/)?.[1] ?? 'all' : 'all';
            document.querySelectorAll('.faq-group').forEach(g => {
                g.classList.toggle('active', key === 'all' || g.dataset.group === key);
            });
            document.querySelectorAll('.faq-item').forEach(i => i.style.display = '');
            document.getElementById('noResults').style.display = 'none';
            return;
        }

        // Mostrar todos los grupos en modo búsqueda
        document.querySelectorAll('.faq-group').forEach(g => g.classList.add('active'));

        let found = 0;
        document.querySelectorAll('.faq-item').forEach(item => {
            const match = item.dataset.q.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) found++;
        });

        document.getElementById('noResults').style.display = found === 0 ? 'block' : 'none';
    }
</script>
@endpush
