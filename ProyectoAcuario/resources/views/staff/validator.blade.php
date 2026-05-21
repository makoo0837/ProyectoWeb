@extends('layouts.app')

@section('title', 'Validador de Entradas - Staff')

@push('styles')
<style>
    /* ===== STAFF VALIDATOR - Estilos específicos ===== */
    .validator-wrapper {
        min-height: calc(100vh - 76px);
        background: linear-gradient(135deg, 
            rgba(10, 17, 40, 0.03) 0%, 
            rgba(3, 64, 120, 0.08) 50%,
            rgba(18, 130, 162, 0.05) 100%);
    }
    
    .validator-card {
        border: 2px solid rgba(3, 64, 120, 0.15);
        border-radius: 1.5rem;
        background: var(--white);
        box-shadow: 0 8px 32px rgba(10, 17, 40, 0.12);
    }
    
    .validator-header {
        background: linear-gradient(135deg, var(--prussian), var(--deep-navy));
        color: var(--white);
        border-radius: 1.5rem 1.5rem 0 0;
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .validator-header::before {
        content: "";
        position: absolute;
        top: -50%; right: -10%;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(18,130,162,0.3) 0%, transparent 70%);
    }
    
    .scanner-area {
        border: 3px dashed var(--cerulean);
        border-radius: 1rem;
        background: rgba(18, 130, 162, 0.05);
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .scanner-area:hover {
        border-color: var(--yale);
        background: rgba(18, 130, 162, 0.1);
    }
    .scanner-area.scanning {
        border-color: #ffc107;
        animation: pulse 1.5s infinite;
    }
    .scanner-area.success {
        border-color: #198754;
        background: rgba(25, 135, 84, 0.1);
    }
    .scanner-area.error {
        border-color: #dc3545;
        background: rgba(220, 53, 69, 0.1);
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .qr-input {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    
    .result-card {
        border-radius: 1rem;
        padding: 1.5rem;
        margin-top: 1.5rem;
        display: none;
        animation: slideIn 0.3s ease;
    }
    .result-card.show { display: block; }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .result-valid {
        background: linear-gradient(135deg, rgba(25,135,84,0.15), rgba(32,201,151,0.1));
        border: 2px solid #198754;
    }
    .result-invalid {
        background: linear-gradient(135deg, rgba(220,53,69,0.15), rgba(255,83,112,0.1));
        border: 2px solid #dc3545;
    }
    .result-warning {
        background: linear-gradient(135deg, rgba(255,193,7,0.15), rgba(255,206,84,0.1));
        border: 2px solid #ffc107;
    }
    
    .ticket-info {
        background: rgba(254, 252, 251, 0.8);
        border-radius: 0.75rem;
        padding: 1rem;
        margin-top: 1rem;
    }
    .ticket-info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px dashed rgba(3, 64, 120, 0.1);
    }
    .ticket-info-row:last-child { border-bottom: none; }
    
    .btn-validate {
        background: linear-gradient(135deg, var(--yale), var(--cerulean));
        border: none;
        color: var(--white);
        font-weight: 600;
        padding: 1rem 2rem;
        transition: all 0.3s ease;
    }
    .btn-validate:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(3, 64, 120, 0.4);
        color: var(--white);
    }
    .btn-validate:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .stats-panel {
        background: rgba(3, 64, 120, 0.05);
        border-radius: 1rem;
        padding: 1rem;
        margin-top: 2rem;
    }
    .stat-item {
        text-align: center;
        padding: 0.75rem;
    }
    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--yale);
    }
    .stat-label {
        font-size: 0.875rem;
        color: var(--deep-navy);
        opacity: 0.8;
    }
</style>
@endpush

@section('content')
<div class="validator-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                
                <!-- Header -->
                <div class="validator-card">
                    <div class="validator-header">
                        <i class="bi bi-qr-code-scan fs-1 mb-2"></i>
                        <h2 class="fw-bold mb-2">Validador de Entradas</h2>
                        <p class="mb-0 opacity-90">Escanea o ingresa el código QR del visitante</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- Área de Escaneo / Input -->
                        <div class="scanner-area mb-4" id="scannerArea">
                            <i class="bi bi-camera-video fs-1 text-cerulean mb-3 d-block"></i>
                            <h5 class="fw-semibold text-prussian mb-2">Escanea el QR</h5>
                            <p class="text-muted small mb-3">O ingresa el código manualmente</p>
                            
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-yale text-white border-0">
                                    <i class="bi bi-qr-code"></i>
                                </span>
                                <input type="text" 
                                       class="form-control qr-input border-0" 
                                       id="qrCodeInput" 
                                       placeholder="Ej: A1B2C3D4-E5F6-..."
                                       autocomplete="off">
                                <button class="btn btn-accent px-4" type="button" id="validateBtn">
                                    <i class="bi bi-check-lg me-1"></i>Validar
                                </button>
                            </div>
                        </div>

                        <!-- Resultado -->
                        <div id="resultCard" class="result-card">
                            <div class="text-center mb-3">
                                <i id="resultIcon" class="bi fs-1"></i>
                                <h4 id="resultTitle" class="fw-bold mt-2 mb-1"></h4>
                                <p id="resultMessage" class="mb-0"></p>
                            </div>
                            
                            <!-- Información del Ticket -->
                            <div id="ticketInfo" class="ticket-info" style="display: none;">
                                <h6 class="fw-semibold text-prussian mb-3">
                                    <i class="bi bi-ticket-perforated me-2 text-yale"></i>Detalles del Ticket
                                </h6>
                                <div class="ticket-info-row">
                                    <span class="text-muted">Visitante:</span>
                                    <span class="fw-semibold" id="ticketVisitor"></span>
                                </div>
                                <div class="ticket-info-row">
                                    <span class="text-muted">Exhibición:</span>
                                    <span class="fw-semibold" id="ticketExhibition"></span>
                                </div>
                                <div class="ticket-info-row">
                                    <span class="text-muted">Fecha:</span>
                                    <span class="fw-semibold" id="ticketDate"></span>
                                </div>
                                <div class="ticket-info-row">
                                    <span class="text-muted">Horario:</span>
                                    <span class="fw-semibold" id="ticketTime"></span>
                                </div>
                                <div class="ticket-info-row">
                                    <span class="text-muted">Tipo:</span>
                                    <span class="badge bg-yale" id="ticketType"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Botón de Reinicio -->
                        <div class="text-center mt-4 d-none" id="resetSection">
                            <button class="btn btn-outline-yale" onclick="resetValidator()">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Nueva Validación
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Estadísticas del Día -->
                <div class="stats-panel">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-value" id="statValidated">0</div>
                                <div class="stat-label">Validados hoy</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-value" id="statPending">0</div>
                                <div class="stat-label">Pendientes</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-value" id="statTime">{{ now()->format('H:i') }}</div>
                                <div class="stat-label">Hora actual</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let validatedCount = 0;
    
    // Validar al presionar Enter
    document.getElementById('qrCodeInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            validateQR();
        }
    });
    
    // Validar al hacer clic en el botón
    document.getElementById('validateBtn')?.addEventListener('click', validateQR);
    
    // Función principal de validación
    async function validateQR() {
        const qrCode = document.getElementById('qrCodeInput').value.trim();
        const scannerArea = document.getElementById('scannerArea');
        const resultCard = document.getElementById('resultCard');
        const validateBtn = document.getElementById('validateBtn');
        
        if (!qrCode) {
            alert('Por favor ingresa un código QR');
            return;
        }
        
        // UI: Estado de validación
        scannerArea.classList.add('scanning');
        validateBtn.disabled = true;
        validateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Validando...';
        resultCard.classList.remove('show');
        
        try {
            // Llamar a la API de validación
            const response = await fetch('{{ route("staff.tickets.validate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ qr_code: qrCode })
            });
            
            const data = await response.json();
            
            // UI: Remover estado de escaneo
            scannerArea.classList.remove('scanning');
            
            // Mostrar resultado
            showResult(data, scannerArea, resultCard);
            
        } catch (error) {
            console.error('Error:', error);
            scannerArea.classList.remove('scanning');
            scannerArea.classList.add('error');
            
            resultCard.className = 'result-card result-invalid show';
            document.getElementById('resultIcon').className = 'bi bi-x-circle-fill fs-1 text-danger';
            document.getElementById('resultTitle').textContent = 'Error de Conexión';
            document.getElementById('resultMessage').textContent = 'No se pudo conectar con el servidor. Intenta de nuevo.';
        } finally {
            validateBtn.disabled = false;
            validateBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Validar';
        }
    }
    
    // Mostrar resultado de la validación
    function showResult(data, scannerArea, resultCard) {
        const ticketInfo = document.getElementById('ticketInfo');
        const resetSection = document.getElementById('resetSection');
        
        resultCard.classList.add('show');
        ticketInfo.style.display = 'none';
        resetSection.classList.add('d-none');
        
        if (data.valid) {
            // ✅ Ticket VÁLIDO
            scannerArea.classList.add('success');
            resultCard.className = 'result-card result-valid show';
            document.getElementById('resultIcon').className = 'bi bi-check-circle-fill fs-1 text-success';
            document.getElementById('resultTitle').textContent = '✅ ' + data.message;
            document.getElementById('resultMessage').textContent = 'Acceso permitido al visitante';
            
            // Mostrar información del ticket
            if (data.ticket) {
                ticketInfo.style.display = 'block';
                document.getElementById('ticketVisitor').textContent = data.ticket.visitor_name || 'N/A';
                document.getElementById('ticketExhibition').textContent = data.ticket.exhibition || 'N/A';
                document.getElementById('ticketDate').textContent = data.ticket.date || 'N/A';
                document.getElementById('ticketTime').textContent = data.ticket.time || 'N/A';
                document.getElementById('ticketType').textContent = (data.ticket.type || 'N/A').toUpperCase();
            }
            
            // Actualizar estadísticas
            validatedCount++;
            document.getElementById('statValidated').textContent = validatedCount;
            
            // Sonido de éxito (opcional)
            playSound('success');
            
        } else {
            // ❌ Ticket INVÁLIDO o YA USADO
            scannerArea.classList.add('error');
            const isUsed = data.message.includes('YA FUE USADO') || data.message.includes('ya usado');
            
            if (isUsed) {
                resultCard.className = 'result-card result-warning show';
                document.getElementById('resultIcon').className = 'bi bi-exclamation-triangle-fill fs-1 text-warning';
                document.getElementById('resultTitle').textContent = '⚠️ Ticket Ya Usado';
            } else {
                resultCard.className = 'result-card result-invalid show';
                document.getElementById('resultIcon').className = 'bi bi-x-circle-fill fs-1 text-danger';
                document.getElementById('resultTitle').textContent = '❌ Ticket Inválido';
            }
            
            document.getElementById('resultMessage').textContent = data.message;
            
            // Sonido de error (opcional)
            playSound('error');
        }
        
        // Mostrar botón de reinicio
        setTimeout(() => {
            resetSection.classList.remove('d-none');
        }, 1500);
    }
    
    // Reiniciar validador
    function resetValidator() {
        const scannerArea = document.getElementById('scannerArea');
        const resultCard = document.getElementById('resultCard');
        const qrInput = document.getElementById('qrCodeInput');
        
        scannerArea.classList.remove('success', 'error');
        resultCard.classList.remove('show');
        qrInput.value = '';
        qrInput.focus();
        
        document.getElementById('resetSection').classList.add('d-none');
    }
    
    // Sonidos (opcional - requiere archivos de audio)
    function playSound(type) {
        // Puedes agregar sonidos reales aquí si lo deseas
        // const audio = new Audio('/sounds/' + type + '.mp3');
        // audio.play().catch(() => {}); // Ignorar errores si no hay audio
    }
    
    // Enfocar input al cargar
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('qrCodeInput')?.focus();
        
        // Actualizar hora cada minuto
        setInterval(() => {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('statTime').textContent = timeString;
        }, 60000);
    });
    
    // Atajo de teclado: F5 para reiniciar
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F5') {
            e.preventDefault();
            resetValidator();
        }
    });
</script>
@endpush