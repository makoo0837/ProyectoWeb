@extends('layouts.app')

@section('title', 'Nueva Franja Horaria')

@section('content')
<div class="admin-wrapper py-5 text-prussian" style="background: linear-gradient(135deg, rgba(10,17,40,0.02), rgba(3,64,120,0.05)); min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card p-4 p-md-5 border-0 shadow-sm rounded-4" style="background: white;">
                    <h3 class="fw-bold text-yale mb-2">Crear Franja Horaria</h3>
                    <p class="text-muted mb-4">Añade un pase de acceso manual para una exhibición específica.</p>

                    <form action="{{ route('admin.timeslots.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Exhibición Asociada</label>
                            <select name="exhibition_id" class="form-select" required>
                                @foreach($exhibitions ?? [] as $exhibition)
                                    <option value="{{ $exhibition->id }}">{{ $exhibition->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Hora de Entrada (Apertura de puerta)</label>
                                <input type="time" name="start_time" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Capacidad de Visitantes (Aforo)</label>
                                <input type="number" name="capacity" class="form-control" value="50" min="1" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.timeslots.index') }}" class="btn btn-light">Volver</a>
                            <button type="submit" class="btn btn-accent px-4">Crear Bloque</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection