@extends('layouts.app')

@section('title', 'Nueva Especie - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Añadir Especie</h2>
                        <p class="text-muted mb-0">Registra un nuevo espécimen en el catálogo del acuario</p>
                    </div>
                    <a href="{{ route('admin.species.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
                    </a>
                </div>

                @if($errors->any())
                    <div class="alert border-0 shadow-sm mb-4"
                         style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.species.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nombre Común</label>
                                    <input type="text" name="common_name"
                                           class="form-control @error('common_name') is-invalid @enderror"
                                           value="{{ old('common_name') }}"
                                           placeholder="Ej: Tiburón Toro" required>
                                    @error('common_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nombre Científico</label>
                                    <input type="text" name="scientific_name"
                                           class="form-control @error('scientific_name') is-invalid @enderror"
                                           value="{{ old('scientific_name') }}"
                                           placeholder="Ej: Carcharias taurus" required>
                                    @error('scientific_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Exhibición / Hábitat</label>
                                    <select name="exhibition_id"
                                            class="form-select @error('exhibition_id') is-invalid @enderror" required>
                                        <option value="">-- Seleccionar hábitat --</option>
                                        @foreach($exhibitions as $ex)
                                            <option value="{{ $ex->id }}" {{ old('exhibition_id') == $ex->id ? 'selected' : '' }}>
                                                {{ $ex->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exhibition_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Estado de Conservación (IUCN)</label>
                                    <select name="conservation_status" class="form-select">
                                        <option value="Preocupación Menor"  {{ old('conservation_status') === 'Preocupación Menor'  ? 'selected' : '' }}>Preocupación Menor (LC)</option>
                                        <option value="Casi Amenazada"      {{ old('conservation_status') === 'Casi Amenazada'      ? 'selected' : '' }}>Casi Amenazada (NT)</option>
                                        <option value="Vulnerable"          {{ old('conservation_status') === 'Vulnerable'          ? 'selected' : '' }}>Vulnerable (VU)</option>
                                        <option value="En Peligro"          {{ old('conservation_status') === 'En Peligro'          ? 'selected' : '' }}>En Peligro (EN)</option>
                                        <option value="Peligro Crítico"     {{ old('conservation_status') === 'Peligro Crítico'     ? 'selected' : '' }}>Peligro Crítico (CR)</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Descripción</label>
                                    <textarea name="description" rows="3" class="form-control"
                                              placeholder="Origen, comportamiento, curiosidades…">{{ old('description') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fotografía</label>
                                    <input type="file" name="image"
                                           class="form-control @error('image') is-invalid @enderror"
                                           accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <small class="text-muted">JPG, PNG, GIF. Máx: 2 MB</small>
                                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <a href="{{ route('admin.species.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                                    <button type="submit" class="btn btn-accent px-5">
                                        <i class="bi bi-save me-1"></i> Guardar Especie
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>
@endsection
