@extends('layouts.app')

@section('title', 'Nueva Especie Marino')

@section('content')
<div class="admin-wrapper py-5 text-prussian" style="background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 p-md-5 border-0 shadow-sm rounded-4" style="background: white;">
                    <h3 class="fw-bold text-yale mb-1">Añadir Nueva Especie</h3>
                    <p class="text-muted mb-4">Ingresa la ficha de información biológica para el registro del acuario.</p>

                    <form action="{{ route('admin.species.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nombre Común</label>
                                <input type="text" name="common_name" class="form-control form-control-sm" placeholder="Ej: Tiburón Toro" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nombre Científico</label>
                                <input type="text" name="scientific_name" class="form-control form-control-sm" placeholder="Ej: Carcharias taurus" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Exhibición / Hábitat Asignado</label>
                                <select name="exhibition_id" class="form-select form-select-sm" required>
                                    <option value="">-- Seleccionar Hábitat --</option>
                                    @foreach($exhibitions ?? [] as $exhibition)
                                        <option value="{{ $exhibition->id }}">{{ $exhibition->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Estado de Conservación (IUCN)</label>
                                <select name="conservation_status" class="form-select form-select-sm">
                                    <option value="Preocupación Menor">Preocupación Menor (LC)</option>
                                    <option value="Casi Amenazada">Casi Amenazada (NT)</option>
                                    <option value="Vulnerable">Vulnerable (VU)</option>
                                    <option value="En Peligro">En Peligro (EN)</option>
                                    <option value="Peligro Crítico">Peligro Crítico (CR)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Descripción / Información General</label>
                            <textarea name="description" rows="3" class="form-control form-control-sm" placeholder="Detalles de su origen, comportamiento u observaciones..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Fotografía de la Especie</label>
                            <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.species.index') }}" class="btn btn-light btn-sm">Volver</a>
                            <button type="submit" class="btn btn-accent btn-sm px-4">Guardar Registro</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection