@extends('layouts.app')

@section('title', 'Crear Exhibición - Admin')

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    .form-label-ocean { font-weight: 600; color: var(--prussian); margin-bottom: 0.5rem; }
    .form-control-ocean, .form-select-ocean { border-color: rgba(3,64,120,0.2); transition: all 0.2s; }
    .form-control-ocean:focus, .form-select-ocean:focus { border-color: var(--cerulean); box-shadow: 0 0 0 3px rgba(18,130,162,0.15); }
    .invalid-feedback-ocean { color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem; }
    
    .image-preview { width: 100%; height: 200px; border: 2px dashed rgba(3,64,120,0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; background: rgba(3,64,120,0.03); overflow: hidden; margin-top: 0.5rem; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; display: none; }
    .image-preview .placeholder { text-align: center; color: var(--yale); }
    
    .switch-ocean { width: 3rem; height: 1.5rem; }
    .switch-ocean:checked { background-color: var(--yale); }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-prussian mb-1">Nueva Exhibición</h2>
                        <p class="text-muted mb-0">Completa los datos del tanque o zona</p>
                    </div>
                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary">← Volver al listado</a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-2 mb-4">
                        <h5 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Por favor corrige los siguientes errores:</h5>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.exhibitions.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-8">
                                    <label class="form-label-ocean">Nombre de la Exhibición</label>
                                    <input type="text" name="name" class="form-control form-control-ocean @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ej: Tanque de Tiburones" required id="exName">
                                    @error('name')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean">Slug (URL)</label>
                                    <input type="text" name="slug" class="form-control form-control-ocean @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="tanque-tiburones" id="exSlug">
                                    @error('slug')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                    <small class="text-muted">Se genera automáticamente, pero puedes editarlo.</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label-ocean">Descripción Corta</label>
                                    <textarea name="description" rows="2" class="form-control form-control-ocean @error('description') is-invalid @enderror" placeholder="Breve resumen para tarjetas y listados">{{ old('description') }}</textarea>
                                    @error('description')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label-ocean">Descripción Detallada</label>
                                    <textarea name="long_description" rows="4" class="form-control form-control-ocean @error('long_description') is-invalid @enderror" placeholder="Información completa, especies, curiosidades...">{{ old('long_description') }}</textarea>
                                    @error('long_description')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-ocean">Capacidad Máxima (personas)</label>
                                    <input type="number" name="capacity_max" class="form-control form-control-ocean @error('capacity_max') is-invalid @enderror" value="{{ old('capacity_max', 30) }}" min="1" required>
                                    @error('capacity_max')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ocean">Duración Estimada (minutos)</label>
                                    <input type="number" name="duration_minutes" class="form-control form-control-ocean @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', 45) }}" min="1" required>
                                    @error('duration_minutes', 'display_order')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-ocean">Precio Adulto</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_adult" class="form-control form-control-ocean @error('price_adult') is-invalid @enderror" value="{{ old('price_adult', 25.00) }}" required>
                                    </div>
                                    @error('price_adult')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean">Precio Niño</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_child" class="form-control form-control-ocean @error('price_child') is-invalid @enderror" value="{{ old('price_child', 15.00) }}" required>
                                    </div>
                                    @error('price_child')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean"> Precio Senior</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_senior" class="form-control form-control-ocean @error('price_senior') is-invalid @enderror" value="{{ old('price_senior', 20.00) }}" required>
                                    </div>
                                    @error('price_senior')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-ocean">Imagen Principal</label>
                                    <input type="file" name="image_main" class="form-control form-control-ocean @error('image_main') is-invalid @enderror" accept="image/*" onchange="previewImage(this)">
                                    @error('image_main')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                    <div class="image-preview" id="imagePreview">
                                        <div class="placeholder">
                                            <i class="bi bi-image fs-2"></i>
                                            <p class="mb-0 small mt-2">Vista previa</p>
                                        </div>
                                        <img id="previewImg" alt="Preview">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ocean">Orden de Visualización</label>
                                    <input type="number" name="display_order" class="form-control form-control-ocean" value="{{ old('display_order', 0) }}" min="0">
                                    <small class="text-muted">Menor número = primero</small>
                                </div>
                                <div class="col-md-3 d-flex align-items-end pb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-ocean" type="checkbox" name="is_active" value="1" id="isActiveSwitch" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-prussian" for="isActiveSwitch">Exhibición Activa</label>
                                    </div>
                                </div>

                                <div class="col-12 mt-4 d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                                    <button type="submit" class="btn btn-accent px-5">
                                        <i class="bi bi-save me-2"></i>Guardar Exhibición
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-generar slug desde nombre
    document.getElementById('exName')?.addEventListener('input', function() {
        const slugInput = document.getElementById('exSlug');
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase()
                .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
        }
    });
    document.getElementById('exSlug')?.addEventListener('input', function() {
        this.dataset.manual = true;
    });

    // Preview de imagen
    function previewImage(input) {
        const preview = document.getElementById('previewImg');
        const placeholder = document.querySelector('.image-preview .placeholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }
</script>
@endpush