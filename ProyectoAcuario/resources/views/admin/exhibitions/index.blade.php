@extends('layouts.app')

@section('title', 'Gestión de Exhibiciones - Admin')

@push('styles')
<style>
    .exhibition-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 0.5rem; border: 1px solid rgba(3,64,120,0.1); }
    .exhibition-placeholder { width: 48px; height: 48px; background: rgba(3,64,120,0.08); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: var(--yale); }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        <div class="row g-4">

            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div>
                        <h2 class="fw-bold text-prussian mb-1">Gestión de Exhibiciones</h2>
                        <p class="text-muted mb-0">Administra los tanques, precios y disponibilidad</p>
                    </div>
                    <a href="{{ route('admin.exhibitions.create') }}" class="btn btn-accent">
                        <i class="bi bi-plus-lg me-2"></i>Nueva Exhibición
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-dismissible border-0 shadow-sm mb-4"
                         style="background:rgba(25,135,84,0.1); border-left:4px solid #198754 !important;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Filtros --}}
                <div class="card card-ocean mb-3">
                    <div class="card-body py-3">
                        <form method="GET" action="{{ route('admin.exhibitions.index') }}" class="row g-2 align-items-end">
                            <div class="col-sm-5 col-lg-5">
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Buscar por nombre..."
                                       class="form-control form-control-sm">
                            </div>
                            <div class="col-sm-3 col-lg-3">
                                <select name="active" class="form-select form-select-sm">
                                    <option value="">Todas</option>
                                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Activas</option>
                                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactivas</option>
                                </select>
                            </div>
                            <div class="col-auto d-flex gap-2">
                                <button type="submit" class="btn btn-yale btn-sm px-3">
                                    <i class="bi bi-search me-1"></i>Filtrar
                                </button>
                                @if(request()->hasAny(['search','active']))
                                    <a href="{{ route('admin.exhibitions.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="col-auto ms-auto">
                                <small class="text-muted">{{ $exhibitions->total() }} exhibición(es)</small>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card card-ocean">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-ocean mb-0">
                                <thead>
                                    <tr>
                                        <th>Exhibición</th>
                                        <th>Capacidad</th>
                                        <th>Precios</th>
                                        <th>Duración</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($exhibitions as $ex)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($ex->image_main)
                                                        <img src="{{ asset('storage/' . $ex->image_main) }}"
                                                             class="exhibition-thumb" alt="{{ $ex->name }}">
                                                    @else
                                                        <div class="exhibition-placeholder">
                                                            <i class="bi bi-water"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-semibold text-prussian">{{ $ex->name }}</div>
                                                        <small class="text-muted">{{ $ex->slug }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-yale">{{ $ex->capacity_max }}</span>
                                                <small class="text-muted ms-1">personas</small>
                                            </td>
                                            <td>
                                                <div class="small fw-semibold">${{ number_format($ex->price_adult, 2) }} <span class="text-muted fw-normal">adulto</span></div>
                                                <div class="small text-muted">${{ number_format($ex->price_child, 2) }} niño · ${{ number_format($ex->price_senior, 2) }} senior</div>
                                            </td>
                                            <td>{{ $ex->duration_minutes }} min</td>
                                            <td>
                                                @if($ex->is_active)
                                                    <span class="badge-active"><i class="bi bi-check-circle me-1"></i>Activa</span>
                                                @else
                                                    <span class="badge-inactive"><i class="bi bi-x-circle me-1"></i>Inactiva</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.exhibitions.show', $ex) }}"
                                                       class="btn btn-outline-secondary" title="Ver">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.exhibitions.edit', $ex) }}"
                                                       class="btn btn-outline-yale" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal{{ $ex->id }}"
                                                            title="Desactivar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Modal de confirmación --}}
                                        <div class="modal fade" id="deleteModal{{ $ex->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow" style="border-radius:1rem;">
                                                    <div class="modal-header bg-danger text-white border-0" style="border-radius:1rem 1rem 0 0;">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>¿Desactivar exhibición?
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-center">
                                                        <p class="fs-5 fw-bold text-prussian mb-2">{{ $ex->name }}</p>
                                                        <p class="text-muted small mb-0">
                                                            Se ocultará del sitio público y se pausarán nuevas reservas.
                                                            Puedes reactivarla editando el registro.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer bg-light border-0 justify-content-center" style="border-radius:0 0 1rem 1rem;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Cancelar</button>
                                                        <form action="{{ route('admin.exhibitions.destroy', $ex) }}" method="POST" class="d-inline">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">Confirmar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-40"></i>
                                                No hay exhibiciones registradas aún.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($exhibitions->hasPages())
                        <div class="card-footer bg-white border-0 py-3">
                            {{ $exhibitions->links() }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>
</div>
@endsection
