@extends('layouts.app')

@section('title', 'Editar Franja Horaria - Admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10 text-prussian">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Editar Franja Horaria</h2>
                        <p class="text-muted mb-0">
                            {{ $timeSlot->exhibition->name }} &mdash;
                            {{ \Carbon\Carbon::parse($timeSlot->date)->format('d/m/Y') }}
                        </p>
                    </div>
                    <a href="{{ route('admin.timeslots.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Volver al listado
                    </a>
                </div>

                @if($errors->any())
                    <div class="alert border-0 shadow-sm mb-4" style="background:rgba(220,53,69,0.1); border-left:4px solid #dc3545 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-ocean">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.timeslots.update', $timeSlot) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fecha</label>
                                    <input type="date" name="date"
                                           class="form-control @error('date') is-invalid @enderror"
                                           value="{{ old('date', $timeSlot->date->format('Y-m-d')) }}" required>
                                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Exhibición</label>
                                    <input type="text" class="form-control bg-light" value="{{ $timeSlot->exhibition->name }}" disabled>
                                    <small class="text-muted">Para cambiar exhibición, crea una nueva franja.</small>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Hora de inicio</label>
                                    <input type="time" name="time_start"
                                           class="form-control @error('time_start') is-invalid @enderror"
                                           value="{{ old('time_start', substr($timeSlot->time_start, 0, 5)) }}" required>
                                    @error('time_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Hora de fin</label>
                                    <input type="time" name="time_end"
                                           class="form-control @error('time_end') is-invalid @enderror"
                                           value="{{ old('time_end', substr($timeSlot->time_end, 0, 5)) }}" required>
                                    @error('time_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Estado</label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="available" {{ old('status', $timeSlot->status) === 'available' ? 'selected' : '' }}>Disponible</option>
                                        <option value="full"      {{ old('status', $timeSlot->status) === 'full'      ? 'selected' : '' }}>Lleno</option>
                                        <option value="closed"   {{ old('status', $timeSlot->status) === 'closed'    ? 'selected' : '' }}>Cerrado</option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12 p-3 bg-light rounded">
                                    <div class="row text-center">
                                        <div class="col">
                                            <div class="fw-bold text-cerulean fs-5">{{ $timeSlot->tickets_sold }}</div>
                                            <small class="text-muted">Tickets vendidos</small>
                                        </div>
                                        <div class="col">
                                            <div class="fw-bold text-yale fs-5">{{ $timeSlot->exhibition->capacity_max }}</div>
                                            <small class="text-muted">Capacidad máxima</small>
                                        </div>
                                        <div class="col">
                                            <div class="fw-bold text-prussian fs-5">
                                                {{ $timeSlot->exhibition->capacity_max - $timeSlot->tickets_sold }}
                                            </div>
                                            <small class="text-muted">Lugares disponibles</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <a href="{{ route('admin.timeslots.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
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
