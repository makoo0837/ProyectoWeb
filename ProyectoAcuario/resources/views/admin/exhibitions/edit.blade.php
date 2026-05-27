@extends('layouts.app')

@section('title', 'Editar Exhibición - Admin')

@push('styles')
<style>
    .admin-wrapper { min-height: calc(100vh - 76px); background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); }
    .card-ocean { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); box-shadow: 0 4px 20px rgba(10,17,40,0.06); }
    .form-label-ocean { font-weight: 600; color: var(--prussian); margin-bottom: 0.5rem; }
    .form-control-ocean, .form-select-ocean { border-color: rgba(3,64,120,0.2); transition: all 0.2s; }
    .form-control-ocean:focus, .form-select-ocean:focus { border-color: var(--cerulean); box-shadow: 0 0 0 3px rgba(18,130,162,0.15); }
    .invalid-feedback-ocean { color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem; }
    
    .image-preview { width: 100%; height: 200px; border: 2px dashed rgba(3,64,120,0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; background: rgba(3,64,120,0.03); overflow: hidden; margin-top: 0.5rem; position: relative; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; }
    .image-preview .placeholder { text-align: center; color: var(--yale); }
    .image-preview .remove-img { position: absolute; top: 10px; right: 10px; background: rgba(220,53,69,0.9); color: white; border: none; border-radius: 50%; width: 32px; height: 32px; cursor: pointer; display: none; }
    .image-preview .remove-img:hover { background: #dc3545; }
    
    .switch-ocean { width: 3rem; height: 1.5rem; }
    .switch-ocean:checked { background-color: var(--yale); }
    
    .current-image { margin-bottom: 1rem; }
    .current-image img { max-width: 200px; border-radius: 0.5rem; border: 2px solid rgba(3,64,120,0.1); }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-prussian mb-1">Editar Exhibición</h2>
                        <p class="text-muted mb-0">Modifica los datos de: <strong>{{ $exhibition->name }}</strong></p>
                    </div>
                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary">← Volver al listado</a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="background: rgba(220,53,69,0.1); border-left: 4px solid #dc3545;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <strong>Errores de validación:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.exhibitions.update', $exhibition) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <!-- Nombre & Slug -->
                                <div class="col-md-8">
                                    <label class="form-label-ocean">Nombre de la Exhibición</label>
                                    <input type="text" name="name" class="form-control form-control-ocean @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $exhibition->name) }}" placeholder="Ej: Tanque de Tiburones" required id="exName">
                                    @error('name')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean">Slug (URL)</label>
                                    <input type="text" name="slug" class="form-control form-control-ocean @error('slug') is-invalid @enderror" 
                                           value="{{ old('slug', $exhibition->slug) }}" placeholder="tanque-tiburones" id="exSlug">
                                    @error('slug')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                    <small class="text-muted">Se genera automáticamente, pero puedes editarlo.</small>
                                </div>

                                <!-- Descripción -->
                                <div class="col-12">
                                    <label class="form-label-ocean">Descripción Corta</label>
                                    <textarea name="description" rows="2" class="form-control form-control-ocean @error('description') is-invalid @enderror" 
                                              placeholder="Breve resumen para tarjetas y listados">{{ old('description', $exhibition->description) }}</textarea>
                                    @error('description')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label-ocean">Descripción Detallada</label>
                                    <textarea name="long_description" rows="4" class="form-control form-control-ocean @error('long_description') is-invalid @enderror" 
                                              placeholder="Información completa, especies, curiosidades...">{{ old('long_description', $exhibition->long_description) }}</textarea>
                                    @error('long_description')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <!-- Capacidad & Duración -->
                                <div class="col-md-6">
                                    <label class="form-label-ocean">Capacidad Máxima (personas)</label>
                                    <input type="number" name="capacity_max" class="form-control form-control-ocean @error('capacity_max') is-invalid @enderror" 
                                           value="{{ old('capacity_max', $exhibition->capacity_max) }}" min="1" required>
                                    @error('capacity_max')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ocean">Duración Estimada (minutos)</label>
                                    <input type="number" name="duration_minutes" class="form-control form-control-ocean @error('duration_minutes') is-invalid @enderror" 
                                           value="{{ old('duration_minutes', $exhibition->duration_minutes) }}" min="1" required>
                                    @error('duration_minutes')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <!-- Precios -->
                                <div class="col-md-4">
                                    <label class="form-label-ocean">Precio Adulto</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_adult" class="form-control form-control-ocean @error('price_adult') is-invalid @enderror" 
                                               value="{{ old('price_adult', $exhibition->price_adult) }}" required>
                                    </div>
                                    @error('price_adult')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean">Precio Niño</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_child" class="form-control form-control-ocean @error('price_child') is-invalid @enderror" 
                                               value="{{ old('price_child', $exhibition->price_child) }}" required>
                                    </div>
                                    @error('price_child')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ocean"> Precio Senior</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-yale text-white">$</span>
                                        <input type="number" step="0.01" name="price_senior" class="form-control form-control-ocean @error('price_senior') is-invalid @enderror" 
                                               value="{{ old('price_senior', $exhibition->price_senior) }}" required>
                                    </div>
                                    @error('price_senior')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                </div>

                                <!-- Imagen Actual -->
                                @if($exhibition->image_main)
                                    <div class="col-12">
                                        <label class="form-label-ocean">Imagen Actual</label>
                                        <div class="current-image">
                                            <img src="{{ asset('storage/' . $exhibition->image_main) }}" alt="{{ $exhibition->name }}" class="img-thumbnail">
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="remove_image" id="removeImage" value="1">
                                                <label class="form-check-label text-danger" for="removeImage">
                                                    Eliminar imagen actual
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Nueva Imagen -->
                                <div class="col-md-6">
                                    <label class="form-label-ocean"><i class="bi bi-camera me-1"></i>{{ $exhibition->image_main ? 'Cambiar Imagen' : 'Subir Imagen Principal' }}</label>
                                    <input type="file" name="image_main" class="form-control form-control-ocean @error('image_main') is-invalid @enderror" 
                                           accept="image/*" onchange="previewImage(this)">
                                    @error('image_main')<div class="invalid-feedback-ocean">{{ $message }}</div>@enderror
                                    <small class="text-muted">Formatos: JPG, PNG. Máx: 2MB</small>
                                    <div class="image-preview" id="imagePreview">
                                        <div class="placeholder">
                                            <i class="bi bi-image fs-2"></i>
                                            <p class="mb-0 small mt-2">Vista previa de nueva imagen</p>
                                        </div>
                                        <img id="previewImg" alt="Preview">
                                        <button type="button" class="remove-img" onclick="clearImage()" title="Quitar selección">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Orden & Estado -->
                                <div class="col-md-3">
                                    <label class="form-label-ocean">Orden de Visualización</label>
                                    <input type="number" name="display_order" class="form-control form-control-ocean" 
                                           value="{{ old('display_order', $exhibition->display_order) }}" min="0">
                                    <small class="text-muted">Menor número = primero</small>
                                </div>
                                <div class="col-md-3 d-flex align-items-end pb-2">
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input switch-ocean" type="checkbox" name="is_active" id="isActiveSwitch" value="1" 
                                               {{ old('is_active', $exhibition->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-prussian" for="isActiveSwitch">
                                            {{ old('is_active', $exhibition->is_active) ? 'Activa' : 'Inactiva' }}
                                        </label>
                                    </div>
                                </div>

                                <!-- Botones -->
                                <div class="col-12 mt-4 d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                                    <button type="submit" class="btn btn-accent px-5">
                                        <i class="bi bi-check-lg me-2"></i>Actualizar Exhibición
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
    // Auto-generar slug desde nombre (solo si no se ha editado manualmente)
    const slugInput = document.getElementById('exSlug');
    const nameInput = document.getElementById('exName');
    
    if (slugInput && nameInput) {
        slugInput.dataset.original = slugInput.value;
        
        nameInput.addEventListener('input', function() {
            if (!slugInput.dataset.manual) {
                slugInput.value = this.value.toLowerCase()
                    .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
            }
        });
        
        slugInput.addEventListener('input', function() {
            if (this.value !== this.dataset.original) {
                this.dataset.manual = true;
            }
        });
    }

    // Preview de imagen
    function previewImage(input) {
        const preview = document.getElementById('previewImg');
        const placeholder = document.querySelector('.image-preview .placeholder');
        const removeBtn = document.querySelector('.remove-img');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
                removeBtn.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            clearImage();
        }
    }

    // Limpiar imagen seleccionada
    function clearImage() {
        const preview = document.getElementById('previewImg');
        const placeholder = document.querySelector('.image-preview .placeholder');
        const removeBtn = document.querySelector('.remove-img');
        const fileInput = document.querySelector('input[name="image_main"]');
        
        preview.src = '';
        preview.style.display = 'none';
        placeholder.style.display = 'block';
        removeBtn.style.display = 'none';
        fileInput.value = '';
    }

    // Actualizar label del switch
    document.getElementById('isActiveSwitch')?.addEventListener('change', function() {
        const label = this.nextElementSibling;
        label.textContent = this.checked ? 'Activa' : 'Inactiva';
    });
</script>
@endpush