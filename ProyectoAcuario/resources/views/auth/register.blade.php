@extends('layouts.app')

@section('title', 'Crear Cuenta - Acuario Kaiyo')

@push('styles')
<style>
    /* ===== REGISTER PAGE - Mismo estilo que login ===== */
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
        position: relative;
    }
    
    .auth-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--prussian), var(--yale), var(--cerulean));
    }
    
    .auth-icon {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        box-shadow: 0 8px 25px rgba(3, 64, 120, 0.3);
    }
    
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
    
    .btn-register {
        background: linear-gradient(135deg, var(--yale), var(--deep-navy));
        border: none;
        color: var(--white);
        font-weight: 600;
        padding: 0.85rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(3, 64, 120, 0.25);
    }
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(3, 64, 120, 0.4);
        background: linear-gradient(135deg, var(--deep-navy), var(--prussian));
        color: var(--white);
    }
    
    .link-ocean {
        color: var(--yale);
        font-weight: 500;
        transition: color 0.2s;
    }
    .link-ocean:hover { color: var(--cerulean); text-decoration: none; }
    
    .invalid-feedback-ocean {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    /* Password strength meter */
    .password-strength {
        height: 4px;
        border-radius: 2px;
        background: #e9ecef;
        margin-top: 0.5rem;
        overflow: hidden;
    }
    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: width 0.3s, background-color 0.3s;
    }
    .strength-weak { background: #dc3545; width: 33%; }
    .strength-medium { background: #ffc107; width: 66%; }
    .strength-strong { background: #198754; width: 100%; }
    
    /* Checkbox personalizado */
    .form-check-input-ocean:checked {
        background-color: var(--yale);
        border-color: var(--yale);
    }
    .form-check-input-ocean:focus {
        border-color: var(--cerulean);
        box-shadow: 0 0 0 0.25rem rgba(18, 130, 162, 0.25);
    }
    
    /* Animación de entrada */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .auth-card { animation: fadeInUp 0.4s ease-out; }
    
    /* Responsive */
    @media (max-width: 768px) {
        .auth-wrapper { padding: 1rem; }
    }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <!-- Card de Registro -->
                <div class="card auth-card">
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <div class="auth-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 64px; height: 64px;">
                                <i class="bi bi-person-plus-fill text-white fs-4"></i>
                            </div>
                            <h3 class="fw-bold mb-1 text-prussian">Crea tu cuenta</h3>
                            <p class="text-secondary small mb-0">Únete para reservar tus visitas al acuario</p>
                        </div>

                        <!-- Formulario -->
                        <form action="{{ route('register.store') }}" method="POST" novalidate>
                            @csrf
                            
                            <!-- Nombre -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-prussian">
                                    <i class="bi bi-person me-1 text-yale"></i>Nombre completo
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-ocean border-end-0">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control form-control-ocean border-start-0 @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="Ej: María García"
                                           required autocomplete="name">
                                </div>
                                @error('name')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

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
                                           id="email" name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="tu@email.com"
                                           required autocomplete="email">
                                </div>
                                @error('email')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contraseña -->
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
                                           id="password" name="password" 
                                           placeholder="Mínimo 6 caracteres"
                                           required autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary border-start-0 toggle-password text-yale"
                                            style="border-color: rgba(3, 64, 120, 0.2);"
                                            aria-label="Mostrar contraseña">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <!-- Medidor de fuerza -->
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="strength-bar"></div>
                                </div>
                                <small class="text-muted d-block mt-1" id="strength-text"></small>
                                @error('password')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirmar Contraseña -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold text-prussian">
                                    <i class="bi bi-lock-fill me-1 text-yale"></i>Confirmar contraseña
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-ocean border-end-0">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control form-control-ocean border-start-0 @error('password_confirmation') is-invalid @enderror" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="Repite tu contraseña"
                                           required autocomplete="new-password">
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback-ocean">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Términos -->
                            <div class="form-check mb-4">
                                <input class="form-check-input form-check-input-ocean" 
                                       type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label small text-secondary" for="terms">
                                    Acepto los <a href="#" class="link-ocean">términos y condiciones</a> 
                                    y la <a href="#" class="link-ocean">política de privacidad</a>
                                </label>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-register w-100 mb-3">
                                <i class="bi bi-person-plus me-2"></i>Crear Cuenta
                            </button>

                            <!-- Login Link -->
                            <p class="text-center small mb-0 text-secondary">
                                ¿Ya tienes cuenta? 
                                <a href="{{ route('login') }}" class="link-ocean">
                                    Inicia sesión aquí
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
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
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
    });

    // Password strength meter
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');

    passwordInput?.addEventListener('input', function() {
        const value = this.value;
        let strength = 0;
        
        if (value.length >= 6) strength++;
        if (value.match(/[a-z]+/)) strength++;
        if (value.match(/[A-Z]+/)) strength++;
        if (value.match(/[0-9]+/)) strength++;
        if (value.match(/[^a-zA-Z0-9]+/)) strength++;

        strengthBar.className = 'password-strength-bar';
        
        if (value.length === 0) {
            strengthText.textContent = '';
        } else if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
            strengthText.textContent = 'Contraseña débil';
            strengthText.className = 'text-danger small d-block mt-1';
        } else if (strength <= 4) {
            strengthBar.classList.add('strength-medium');
            strengthText.textContent = 'Contraseña media';
            strengthText.className = 'text-warning small d-block mt-1';
        } else {
            strengthBar.classList.add('strength-strong');
            strengthText.textContent = 'Contraseña fuerte ✓';
            strengthText.className = 'text-success small d-block mt-1';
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