@extends('layouts.app')

@section('title', 'Nuestra Misión - Acuario Kaiyo')

@push('styles')
<style>
    .about-hero {
        background: linear-gradient(135deg, rgba(10,17,40,0.88), rgba(0,31,84,0.80)),
            url('https://images.unsplash.com/photo-1559827291-72ee739d0d9a?q=80&w=1920&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        min-height: 380px;
        display: flex;
        align-items: center;
        color: #fff;
    }
    .mission-card {
        border: none;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 4px 24px rgba(10,17,40,0.08);
        transition: transform .2s;
    }
    .mission-card:hover { transform: translateY(-4px); }
    .icon-box {
        width: 64px; height: 64px;
        border-radius: 1rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }
    .stat-block {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        border-radius: 1rem;
        color: #fff;
        padding: 2rem 1rem;
        text-align: center;
    }
    .stat-block .num { font-size: 2.5rem; font-weight: 800; color: var(--cerulean); }
    .stat-block .desc { font-size: .85rem; opacity: .85; margin-top: .25rem; }
    .value-pill {
        border-left: 4px solid var(--cerulean);
        background: rgba(18,130,162,.06);
        border-radius: 0 .75rem .75rem 0;
        padding: 1rem 1.25rem;
    }
    .team-card img, .team-card .avatar-placeholder {
        width: 80px; height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(3,64,120,.15);
    }
    .team-card .avatar-placeholder {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        color: #fff;
        font-size: 1.8rem;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="about-hero">
    <div class="container text-center py-5">
        <span class="badge mb-3" style="background:rgba(18,130,162,.3); color:var(--cerulean); font-size:.85rem; padding:.5rem 1rem; border-radius:2rem;">
            <i class="bi bi-water me-1"></i> Acuario Kaiyo
        </span>
        <h1 class="display-5 fw-bold mb-3">Nuestra Misión</h1>
        <p class="lead mb-0 mx-auto" style="max-width:600px; opacity:.9;">
            Conectar a las personas con el mundo marino para inspirar amor, respeto y compromiso con la conservación de los océanos.
        </p>
    </div>
</section>

{{-- MISIÓN / VISIÓN --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mission-card p-4 h-100">
                    <div class="icon-box" style="background:rgba(3,64,120,.1);">
                        <i class="bi bi-bullseye text-yale"></i>
                    </div>
                    <h3 class="fw-bold text-prussian mb-3">Misión</h3>
                    <p class="text-muted mb-0">
                        Somos un espacio educativo y de conservación que acerca a visitantes de todas las edades a la biodiversidad marina. A través de exhibiciones interactivas, programas científicos y alianzas con organizaciones de conservación, trabajamos para proteger los ecosistemas acuáticos del planeta.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mission-card p-4 h-100">
                    <div class="icon-box" style="background:rgba(18,130,162,.1);">
                        <i class="bi bi-eye text-cerulean"></i>
                    </div>
                    <h3 class="fw-bold text-prussian mb-3">Visión</h3>
                    <p class="text-muted mb-0">
                        Ser el acuario de referencia en educación marina y conservación, reconocido por su impacto científico, su compromiso con el bienestar animal y su capacidad de transformar visitantes en defensores activos del océano.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ESTADÍSTICAS --}}
<section class="py-5" style="background:linear-gradient(135deg,rgba(10,17,40,.03),rgba(3,64,120,.07));">
    <div class="container">
        <div class="row g-3 text-center">
            @foreach([
                ['num' => '+500', 'desc' => 'Especies marinas', 'icon' => 'bi-fish'],
                ['num' => '12',   'desc' => 'Exhibiciones activas', 'icon' => 'bi-water'],
                ['num' => '+50K', 'desc' => 'Visitantes al año', 'icon' => 'bi-people'],
                ['num' => '15',   'desc' => 'Años de historia', 'icon' => 'bi-award'],
            ] as $stat)
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <i class="bi {{ $stat['icon'] }} fs-3 d-block mb-2 opacity-75"></i>
                        <div class="num">{{ $stat['num'] }}</div>
                        <div class="desc">{{ $stat['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- HISTORIA --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="text-cerulean fw-semibold small text-uppercase letter-spacing-1">Nuestra historia</span>
                <h2 class="fw-bold text-prussian mt-1 mb-4">Desde 2009 cuidando el océano</h2>
                <p class="text-muted mb-3">
                    Acuario Kaiyo nació de la pasión de un grupo de biólogos marinos que soñaban con un espacio donde la ciencia y la educación se encontraran con el asombro. En 2009 abrimos nuestras puertas con sólo tres exhibiciones y menos de cien especies.
                </p>
                <p class="text-muted mb-4">
                    Hoy, más de una década después, contamos con más de 500 especies distribuidas en doce exhibiciones temáticas, un laboratorio de reproducción de especies en peligro y un programa de voluntariado que involucra a cientos de personas cada año.
                </p>
                <a href="{{ route('exhibitions.index') }}" class="btn btn-accent px-4">
                    <i class="bi bi-water me-2"></i>Conocer nuestras exhibiciones
                </a>
            </div>
            <div class="col-lg-6">
                <div class="rounded-3 overflow-hidden shadow-sm" style="height:340px; background:linear-gradient(135deg,var(--prussian),var(--yale)); display:flex; align-items:center; justify-content:center;">
                    <div class="text-center text-white opacity-50">
                        <i class="bi bi-image display-1"></i>
                        <p class="mt-2 small">Foto histórica del acuario</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VALORES --}}
<section class="py-5" style="background:linear-gradient(135deg,rgba(10,17,40,.03),rgba(3,64,120,.07));">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-prussian">Nuestros Valores</h2>
            <p class="text-muted">Los principios que guían cada decisión que tomamos</p>
        </div>
        <div class="row g-3">
            @foreach([
                ['icon' => 'bi-heart-fill',          'color' => '#e74c6f', 'bg' => 'rgba(231,76,111,.1)',  'title' => 'Pasión',         'desc' => 'Amamos profundamente la vida marina y eso se refleja en cada rincón del acuario.'],
                ['icon' => 'bi-book-fill',            'color' => '#034078', 'bg' => 'rgba(3,64,120,.1)',   'title' => 'Educación',      'desc' => 'Creemos que el conocimiento es la mejor herramienta para proteger el planeta.'],
                ['icon' => 'bi-shield-check-fill',    'color' => '#198754', 'bg' => 'rgba(25,135,84,.1)',  'title' => 'Conservación',   'desc' => 'Cada programa y exhibición está diseñado para contribuir a la protección de especies.'],
                ['icon' => 'bi-people-fill',          'color' => '#1282A2', 'bg' => 'rgba(18,130,162,.1)', 'title' => 'Comunidad',      'desc' => 'Trabajamos junto a científicos, voluntarios y visitantes para crear un impacto real.'],
                ['icon' => 'bi-recycle',              'color' => '#20c997', 'bg' => 'rgba(32,201,151,.1)', 'title' => 'Sostenibilidad', 'desc' => 'Operamos con prácticas responsables para minimizar nuestro impacto ambiental.'],
                ['icon' => 'bi-lightbulb-fill',       'color' => '#fd7e14', 'bg' => 'rgba(253,126,20,.1)', 'title' => 'Innovación',     'desc' => 'Buscamos constantemente nuevas formas de mejorar la experiencia y el bienestar animal.'],
            ] as $v)
                <div class="col-md-4">
                    <div class="value-pill h-100 d-flex gap-3">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle"
                             style="width:44px;height:44px;background:{{ $v['bg'] }}; color:{{ $v['color'] }}; font-size:1.25rem;">
                            <i class="bi {{ $v['icon'] }}"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-prussian mb-1">{{ $v['title'] }}</h6>
                            <p class="text-muted small mb-0">{{ $v['desc'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- EQUIPO --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-prussian">Nuestro Equipo</h2>
            <p class="text-muted">Las personas detrás de Acuario Kaiyo</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach([
                ['name' => 'Dra. Laura Mendoza',   'role' => 'Directora Científica',     'initial' => 'L'],
                ['name' => 'Biol. Carlos Ruiz',    'role' => 'Curador de Exhibiciones',  'initial' => 'C'],
                ['name' => 'Ing. Sofía Torres',    'role' => 'Directora de Operaciones', 'initial' => 'S'],
                ['name' => 'Dr. Martín Ávila',     'role' => 'Veterinario Jefe',         'initial' => 'M'],
            ] as $member)
                <div class="col-6 col-md-3 text-center team-card">
                    <div class="avatar-placeholder mx-auto mb-3">{{ $member['initial'] }}</div>
                    <h6 class="fw-bold text-prussian mb-0">{{ $member['name'] }}</h6>
                    <small class="text-muted">{{ $member['role'] }}</small>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5" style="background:linear-gradient(135deg,var(--prussian),var(--deep-navy));">
    <div class="container text-center text-white">
        <h3 class="fw-bold mb-3">¿Listo para sumergirte en el océano?</h3>
        <p class="mb-4 opacity-85">Reserva tu visita y vive la experiencia Kaiyo</p>
        <a href="{{ route('exhibitions.index') }}" class="btn btn-lg btn-accent px-5">
            <i class="bi bi-calendar-check me-2"></i>Reservar visita
        </a>
    </div>
</section>

@endsection
