@extends('layouts.app')

@section('title', 'Editar Especie - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Editar Especie</h2>
                        <p class="text-muted mb-0">
                            <em>{{ $species->common_name }}</em>
                            &mdash; <span class="fst-italic">{{ $species->scientific_name }}</span>
                        </p>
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
                        <form action="{{ route('admin.species.update', $species) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nombre Común</label>
                                    <input type="text" name="common_name"
                                           class="form-control @error('common_name') is-invalid @enderror"
                                           value="{{ old('common_name', $species->common_name) }}" required>
                                    @error('common_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nombre Científico</label>
                                    <input type="text" name="scientific_name"
                                           class="form-control @error('scientific_name') is-invalid @enderror"
                                           value="{{ old('scientific_name', $species->scientific_name) }}" required>
                                    @error('scientific_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Exhibición / Hábitat</label>
                                    <select name="exhibition_id"
                                            class="form-select @error('exhibition_id') is-invalid @enderror" required>
                                        <option value="">-- Seleccionar hábitat --</option>
                                        @foreach($exhibitions as $ex)
                                            <option value="{{ $ex->id }}"
                                                {{ old('exhibition_id', $species->exhibition_id) == $ex->id ? 'selected' : '' }}>
                                                {{ $ex->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exhibition_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Estado de Conservación (IUCN)</label>
                                    <select name="conservation_status" class="form-select">
                                        @foreach(['Preocupación Menor' => 'LC', 'Casi Amenazada' => 'NT', 'Vulnerable' => 'VU', 'En Peligro' => 'EN', 'Peligro Crítico' => 'CR'] as $val => $code)
                                            <option value="{{ $val }}"
                                                {{ old('conservation_status', $species->conservation_status) === $val ? 'selected' : '' }}>
                                                {{ $val }} ({{ $code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Descripción</label>
                                    <textarea name="description" rows="3" class="form-control">{{ old('description', $species->description) }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fotografía</label>
                                    @if($species->image)
                                        <div class="mb-2 d-flex align-items-center gap-3">
                                            <img src="{{ asset('storage/' . $species->image) }}"
                                                 alt="{{ $species->common_name }}"
                                                 class="rounded border"
                                                 style="width:80px; height:60px; object-fit:cover;">
                                            <small class="text-muted">Imagen actual. Sube una nueva para reemplazarla.</small>
                                        </div>
                                    @endif
                                    <input type="file" name="image"
                                           class="form-control @error('image') is-invalid @enderror"
                                           accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <small class="text-muted">JPG, PNG, GIF. Máx: 2 MB</small>
                                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <a href="{{ route('admin.species.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                                    <button type="submit" class="btn btn-accent px-5">
                                        <i class="bi bi-check-lg me-1"></i> Guardar Cambios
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
