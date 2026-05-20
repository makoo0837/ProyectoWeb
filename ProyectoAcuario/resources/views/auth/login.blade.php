@extends('layouts.app')
@section('title', 'Iniciar Sesión')

@push('styles')
<style>
    /* ===== LOGIN PAGE - Estilos específicos ===== */
    .auth-wrapper {
        min-height: calc(100vh - 140px);
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, 
            rgba(10, 17, 40, 0.03) 0%, 
            rgba(3, 64, 120, 0.08) 50%,
            rgba(18, 130, 162, 0.05) 100%);
    }
    
    .auth-card {
        border: 1px solid rgba(3, 64, 120, 0.15);
        border-radius: 1rem;
        background: var(--white);
        box-shadow: 0 20px 60px rgba(10, 17, 40, 0.12);
        overflow: hidden;
    }
    
    .auth-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--prussian), var(--yale), var(--cerulean));
    }
    
    .auth-icon {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        box-shadow: 0 8px 25px rgba(3, 64, 120, 0.3);
    }
    
    /* Inputs personalizados */
    .form-control-ocean {
        border-color: rgba(3, 64, 120, 0.2);
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control-ocean:focus {
        border-color: var(--cerulean);
        box-shadow: 0 0 0 3px rgba(18, 130, 162, 0.15);
    }
    
    .input-group-text-ocean {
        background-color: rgba(254, 252, 251, 0.8);
        border-color: rgba(3, 64, 120, 0.2);
        color: var(--yale);
    }
    
    /* Botón principal */
    .btn-login {
        background: linear-gradient(135deg, var(--yale), var(--deep-navy));
        border: none;
        color: var(--white);
        font-weight: 600;
        padding: 0.85rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(3, 64, 120, 0.25);
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(3, 64, 120, 0.4);
        background: linear-gradient(135deg, var(--deep-navy), var(--prussian));
        color: var(--white);
    }
    .btn-login:active {
        transform: translateY(0);
    }
    
    /* Botón social */
    .btn-google {
        border-color: rgba(3, 64, 120, 0.2);
        color: var(--prussian);
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-google:hover {
        background-color: rgba(3, 64, 120, 0.05);
        border-color: var(--cerulean);
        color: var(--yale);
    }
    
    /* Enlaces y texto */
    .link-ocean {
        color: var(--yale);
        font-weight: 500;
        transition: color 0.2s;
    }
    .link-ocean:hover {
        color: var(--cerulean);
        text-decoration: none;
    }
    
    /* Checkbox personalizado */
    .form-check-input-ocean:checked {
        background-color: var(--yale);
        border-color: var(--yale);
    }
    .form-check-input-ocean:focus {
        border-color: var(--cerulean);
        box-shadow: 0 0 0 0.25rem rgba(18, 130, 162, 0.25);
    }
    
    /* Mensajes de error */
    .invalid-feedback-ocean {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    /* Animación de entrada */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .auth-card {
        animation: fadeInUp 0.4s ease-out;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .auth-wrapper {
            padding: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <!-- Mensajes de sesión -->
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" 
                         style="background: linear-gradient(135deg, rgba(18,130,162,0.15), rgba(3,64,120,0.1)); border-left: 4px solid var(--cerulean);">
                        <i class="bi bi-check-circle-fill me-2 text-cerulean"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Card de Login -->
                <div class="card auth-card position-relative">
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <div class="auth-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 64px; height: 64px;">
                                <i class="bi bi-person-fill text-white fs-4"></i>
                            </div>
                            <h3 class="fw-bold mb-1 text-prussian">Bienvenido de nuevo</h3>
                            <p class="text-secondary small mb-0">Ingresa tus datos para acceder a tu cuenta</p>
                        </div>

                        <!-- Formulario -->
                        <form action="{{ route('login') }}" method="POST" novalidate>
                            @csrf
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-prussian">
                                    <i class="bi bi-envelope me-1 text-yale"></i>Correo electrónico
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-ocean border-end-0">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control form-control-ocean border-start-0 @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="tu@email.com"
                                           required
                                           autocomplete="email">
                                </div>
                                @error('email')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-prussian">
                                    <i class="bi bi-lock me-1 text-yale"></i>Contraseña
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-ocean border-end-0">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control form-control-ocean border-start-0 @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password" 
                                           placeholder="••••••••"
                                           required
                                           autocomplete="current-password">
                                    <button type="button" 
                                            class="btn btn-outline-secondary border-start-0 toggle-password text-yale"
                                            aria-label="Mostrar contraseña"
                                            style="border-color: rgba(3, 64, 120, 0.2);">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Remember + Forgot -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-ocean" 
                                           type="checkbox" 
                                           id="remember" 
                                           name="remember">
                                    <label class="form-check-label small text-secondary" for="remember">
                                        Recordarme
                                    </label>
                                </div>
                                <a href="#" class="link-ocean small">¿Olvidaste tu contraseña?</a>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-login w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                            </button>

                            <!-- Divider -->
                            <div class="text-center text-muted small mb-3 position-relative d-none">
                                <span class="bg-white px-3 position-relative z-1">o continúa con</span>
                                <hr class="position-absolute top-50 start-0 end-0 m-0 opacity-25">
                            </div>

                            <!-- Social Login -->
                            <div class="d-grid gap-2 mb-4 d-none">
                                <button type="button" class="btn btn-google">
                                    <i class="bi bi-google me-2 text-danger"></i>Google
                                </button>
                            </div>

                            <!-- Register Link -->
                            <p class="text-center small mb-0 text-secondary">
                                ¿No tienes cuenta? 
                                <a href="{{ route('register') }}" class="link-ocean">
                                    Regístrate gratis
                                </a>
                            </p>
                        </form>
                    </div>
                </div>

                <!-- Back link -->
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-muted text-decoration-none small link-ocean">
                        <i class="bi bi-arrow-left me-1"></i>Volver al inicio
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle visibilidad de contraseña
    document.querySelector('.toggle-password')?.addEventListener('click', function() {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
            this.setAttribute('aria-label', 'Ocultar contraseña');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
            this.setAttribute('aria-label', 'Mostrar contraseña');
        }
    });

    // Validación visual en tiempo real
    document.querySelectorAll('.form-control-ocean').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '' && this.checkValidity()) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            }
        });
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.checkValidity()) {
                this.classList.remove('is-invalid');
            }
        });
    });
</script>
@endpush