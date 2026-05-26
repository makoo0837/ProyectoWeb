@extends('layouts.app')

@section('title', 'Mi Perfil - Acuario Kaiyo')

@push('styles')
<style>
    .profile-wrapper {
        min-height: calc(100vh - 76px);
        background: linear-gradient(135deg,
            rgba(10,17,40,0.03) 0%,
            rgba(3,64,120,0.08) 50%,
            rgba(18,130,162,0.05) 100%);
    }
    .avatar-circle {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        color: #fff;
        font-size: 2.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 16px rgba(3,64,120,0.3);
    }
    .profile-card {
        border: 2px solid rgba(3,64,120,0.1);
        border-radius: 1rem;
        background: var(--white);
        box-shadow: 0 4px 20px rgba(10,17,40,0.07);
    }
    .profile-card .card-header-custom {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        color: var(--white);
        border-radius: 0.875rem 0.875rem 0 0;
        padding: 1.25rem 1.5rem;
    }
    .stat-pill {
        background: rgba(3,64,120,0.07);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        text-align: center;
        border: 1px solid rgba(3,64,120,0.1);
    }
    .stat-pill .value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--yale);
    }
    .stat-pill .label {
        font-size: 0.75rem;
        color: #6c757d;
    }
    .nav-profile .nav-link {
        color: var(--prussian);
        border-radius: 0.5rem;
        padding: 0.6rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.9rem;
        transition: all 0.18s;
    }
    .nav-profile .nav-link:hover,
    .nav-profile .nav-link.active {
        background: rgba(3,64,120,0.08);
        color: var(--yale);
    }
    .section-title {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6c757d;
        font-weight: 600;
        margin: 1rem 0 0.4rem;
    }
    /* Medidor de fortaleza de contraseña */
    .strength-bar {
        height: 4px;
        border-radius: 2px;
        transition: width 0.3s, background 0.3s;
    }
</style>
@endpush

@section('content')
<div class="profile-wrapper py-5">
<div class="container">

    @if(session('success'))
        <div class="alert alert-dismissible border-0 shadow-sm mb-4"
             style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
            <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ======= COLUMNA IZQUIERDA: resumen + navegación ======= --}}
        <div class="col-lg-3">

            {{-- Tarjeta resumen --}}
            <div class="profile-card mb-3 text-center p-4">
                <div class="avatar-circle mx-auto mb-3">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-prussian mb-0">{{ $user->name }}</h5>
                <small class="text-muted">{{ $user->email }}</small>

                <div class="mt-2 mb-3">
                    <span class="badge"
                          style="background:rgba(3,64,120,0.12); color:var(--yale); font-size:0.72rem;">
                        <i class="bi bi-person-badge me-1"></i>Cliente
                    </span>
                </div>

                <small class="text-muted d-block" style="font-size:0.75rem;">
                    <i class="bi bi-calendar3 me-1"></i>
                    Miembro desde {{ $user->created_at->format('M Y') }}
                </small>
            </div>

            {{-- Estadísticas --}}
            <div class="mb-3">
                <div class="stat-pill">
                    <div class="value">{{ $totalBookings }}</div>
                    <div class="label">Reservas realizadas</div>
                </div>
            </div>

            {{-- Navegación --}}
            <div class="profile-card p-3">
                <p class="section-title mb-2">Mi cuenta</p>
                <nav class="nav flex-column nav-profile">
                    <a class="nav-link active" href="{{ route('customer.profile') }}">
                        <i class="bi bi-person-circle"></i> Mi Perfil
                    </a>
                    <a class="nav-link" href="{{ route('customer.bookings') }}">
                        <i class="bi bi-calendar-check"></i> Mis Reservas
                    </a>
                    <a class="nav-link" href="{{ route('exhibitions.index') }}">
                        <i class="bi bi-water"></i> Explorar Exhibiciones
                    </a>
                    <hr class="my-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link w-100 text-start text-danger p-0 px-3 py-2">
                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                        </button>
                    </form>
                </nav>
            </div>

        </div>

        {{-- ======= COLUMNA DERECHA: formularios ======= --}}
        <div class="col-lg-9">

            <form action="{{ route('customer.profile.update') }}" method="POST" id="profileForm">
                @csrf @method('PUT')

                {{-- Errores globales --}}
                @if($errors->any())
                    <div class="alert border-0 shadow-sm mb-4"
                         style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ---- Información personal ---- --}}
                <div class="profile-card mb-4">
                    <div class="card-header-custom d-flex align-items-center gap-2">
                        <i class="bi bi-person-fill fs-5"></i>
                        <span class="fw-semibold">Información Personal</span>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nombre completo</label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Correo electrónico</label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Teléfono <span class="text-muted fw-normal">(opcional)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="Ej: +52 55 1234 5678">
                                </div>
                                @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ---- Cambiar contraseña ---- --}}
                <div class="profile-card mb-4">
                    <div class="card-header-custom d-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                        <span class="fw-semibold">Cambiar Contraseña</span>
                        <small class="ms-auto opacity-75">Déjalo vacío si no deseas cambiarla</small>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Contraseña actual</label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="currentPwd"
                                           class="form-control @error('current_password') is-invalid @enderror"
                                           placeholder="Introduce tu contraseña actual"
                                           autocomplete="current-password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('currentPwd', this)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nueva contraseña</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="newPwd"
                                           class="form-control @error('new_password') is-invalid @enderror"
                                           placeholder="Mínimo 8 caracteres"
                                           autocomplete="new-password"
                                           oninput="checkStrength(this.value)">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('newPwd', this)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="mt-1 d-flex align-items-center gap-2">
                                    <div class="flex-grow-1 bg-light rounded" style="height:4px;">
                                        <div id="strengthBar" class="strength-bar" style="width:0%; background:#dc3545;"></div>
                                    </div>
                                    <small id="strengthLabel" class="text-muted" style="min-width:60px;font-size:0.7rem;"></small>
                                </div>
                                @error('new_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirmar nueva contraseña</label>
                                <div class="input-group">
                                    <input type="password" name="new_password_confirmation" id="confirmPwd"
                                           class="form-control"
                                           placeholder="Repite la nueva contraseña"
                                           autocomplete="new-password"
                                           oninput="checkMatch()">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('confirmPwd', this)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small id="matchMsg" class="d-block mt-1" style="font-size:0.7rem;"></small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('customer.bookings') }}" class="btn btn-outline-secondary px-4">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-accent px-5">
                        <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                    </button>
                </div>

            </form>

            {{-- ======= HISTORIAL DE RESERVAS ======= --}}
            <div class="profile-card mt-4">
                <div class="card-header-custom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history fs-5"></i>
                        <span class="fw-semibold">Historial de Reservas</span>
                    </div>
                    <a href="{{ route('customer.bookings') }}" class="btn btn-sm btn-outline-light">
                        Ver todas <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @forelse($bookings as $booking)
                    <div class="border-bottom px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2"
                         style="transition: background .15s;"
                         onmouseover="this.style.background='rgba(3,64,120,0.03)'"
                         onmouseout="this.style.background=''">

                        <div class="d-flex align-items-start gap-3">
                            {{-- Icono de estado --}}
                            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                 style="width:40px;height:40px;
                                 background:{{ $booking->status === 'confirmed' ? 'rgba(25,135,84,0.12)' :
                                               ($booking->status === 'cancelled'  ? 'rgba(220,53,69,0.12)' :
                                               ($booking->status === 'completed'  ? 'rgba(13,110,253,0.12)' : 'rgba(255,193,7,0.15)')) }};">
                                <i class="bi {{ $booking->status === 'confirmed' ? 'bi-check-circle-fill text-success' :
                                               ($booking->status === 'cancelled'  ? 'bi-x-circle-fill text-danger' :
                                               ($booking->status === 'completed'  ? 'bi-check2-all text-primary' : 'bi-hourglass-split text-warning')) }}"></i>
                            </div>

                            <div>
                                <div class="fw-semibold text-prussian small">
                                    {{ $booking->tickets->first()?->timeSlot?->exhibition?->name ?? 'Exhibición no disponible' }}
                                    @if($booking->tickets->count() > 1)
                                        <span class="text-muted fw-normal">+{{ $booking->tickets->count() - 1 }} más</span>
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size:.8rem;">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $booking->tickets->first()?->timeSlot?->date?->format('d/m/Y') ?? '—' }}
                                    &nbsp;·&nbsp;
                                    <code style="font-size:.75rem;">{{ $booking->booking_code }}</code>
                                </div>
                                <div class="mt-1">
                                    <span class="status-badge status-{{ $booking->status }}" style="font-size:.68rem; padding:.2em .6em;">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="fw-bold text-yale">${{ number_format($booking->total_amount, 2) }}</div>
                            <div class="text-muted" style="font-size:.75rem;">
                                {{ $booking->tickets->count() }} {{ Str::plural('entrada', $booking->tickets->count()) }}
                            </div>
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="btn btn-sm btn-outline-yale mt-1" style="font-size:.75rem; padding:.2rem .6rem;">
                                <i class="bi bi-eye me-1"></i>Ver
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-40"></i>
                        Aún no tienes reservas.
                        <a href="{{ route('exhibitions.index') }}" class="d-block mt-2 text-yale">
                            Explorar exhibiciones <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endforelse

                @if($bookings->hasPages())
                    <div class="px-4 py-3">
                        {{ $bookings->links() }}
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        const icon  = btn.querySelector('i');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye',     !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
    }

    function checkStrength(val) {
        const bar   = document.getElementById('strengthBar');
        const label = document.getElementById('strengthLabel');
        let score = 0;
        if (val.length >= 8)             score++;
        if (/[A-Z]/.test(val))           score++;
        if (/[0-9]/.test(val))           score++;
        if (/[^A-Za-z0-9]/.test(val))   score++;

        const config = [
            { w: '0%',   color: '#dc3545', text: '' },
            { w: '25%',  color: '#dc3545', text: 'Débil' },
            { w: '50%',  color: '#ffc107', text: 'Regular' },
            { w: '75%',  color: '#0dcaf0', text: 'Buena' },
            { w: '100%', color: '#198754', text: 'Fuerte' },
        ];
        const c = config[val.length === 0 ? 0 : score];
        bar.style.width     = c.w;
        bar.style.background = c.color;
        label.textContent   = c.text;
        label.style.color   = c.color;

        checkMatch();
    }

    function checkMatch() {
        const newPwd     = document.getElementById('newPwd').value;
        const confirmPwd = document.getElementById('confirmPwd').value;
        const msg        = document.getElementById('matchMsg');
        if (!confirmPwd) { msg.textContent = ''; return; }
        if (newPwd === confirmPwd) {
            msg.textContent = '✓ Las contraseñas coinciden';
            msg.style.color = '#198754';
        } else {
            msg.textContent = '✗ Las contraseñas no coinciden';
            msg.style.color = '#dc3545';
        }
    }
</script>
@endpush
