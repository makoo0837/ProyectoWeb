@extends('layouts.app')

@section('title', 'Nueva Franja Horaria - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Nueva Franja Horaria</h2>
                        <p class="text-muted mb-0">Añade un turno de acceso para una exhibición</p>
                    </div>
                    <a href="{{ route('admin.timeslots.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Volver al listado
                    </a>
                </div>

                @if($errors->any())
                    <div class="alert border-0 shadow-sm mb-4" style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <strong>Corrige los siguientes errores:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.timeslots.store') }}" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Exhibición</label>
                                    <select name="exhibition_id" class="form-select @error('exhibition_id') is-invalid @enderror" required>
                                        <option value="">-- Seleccionar exhibición --</option>
                                        @foreach($exhibitions as $ex)
                                            <option value="{{ $ex->id }}" {{ old('exhibition_id') == $ex->id ? 'selected' : '' }}>
                                                {{ $ex->name }} (cap. {{ $ex->capacity_max }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exhibition_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fecha</label>
                                    <input type="date" name="date"
                                           class="form-control @error('date') is-invalid @enderror"
                                           value="{{ old('date', date('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Hora de inicio</label>
                                    <input type="time" name="time_start"
                                           class="form-control @error('time_start') is-invalid @enderror"
                                           value="{{ old('time_start', '09:00') }}" required>
                                    @error('time_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Hora de fin</label>
                                    <input type="time" name="time_end"
                                           class="form-control @error('time_end') is-invalid @enderror"
                                           value="{{ old('time_end', '10:00') }}" required>
                                    @error('time_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Estado inicial</label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>
                                            Disponible
                                        </option>
                                        <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>
                                            Cerrado
                                        </option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <a href="{{ route('admin.timeslots.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                                    <button type="submit" class="btn btn-accent px-5">
                                        <i class="bi bi-plus-lg me-1"></i> Crear Franja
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
