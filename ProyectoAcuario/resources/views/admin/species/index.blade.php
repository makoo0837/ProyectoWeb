@extends('layouts.app')

@section('title', 'Gestión de Especies - Admin')

@section('content')
<div class="admin-wrapper py-4 text-prussian">
<div class="container-fluid">
<div class="row g-4">

    @include('admin.partials.sidebar')

    <main class="col-lg-9 col-xl-10">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold mb-1">Catálogo de Especies</h2>
                <p class="text-muted mb-0">Administra la fauna marina registrada en cada exhibición</p>
            </div>
            <a href="{{ route('admin.species.create') }}" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Añadir Especie
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-dismissible border-0 shadow-sm mb-3"
                 style="background:rgba(25,135,84,.1); border-left:4px solid #198754 !important;">
                <i class="bi bi-check-circle-fill me-2 text-success"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Filtros --}}
        <div class="card card-ocean mb-3">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.species.index') }}" class="row g-2 align-items-end">
                    <div class="col-sm-4 col-lg-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Buscar por nombre común o científico..."
                               class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-3 col-lg-3">
                        <select name="exhibition_id" class="form-select form-select-sm">
                            <option value="">Todas las exhibiciones</option>
                            @foreach($exhibitions as $ex)
                                <option value="{{ $ex->id }}" {{ request('exhibition_id') == $ex->id ? 'selected' : '' }}>
                                    {{ $ex->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3 col-lg-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Todos los estados IUCN</option>
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-yale btn-sm px-3">
                            <i class="bi bi-search me-1"></i>Filtrar
                        </button>
                        @if(request()->hasAny(['search','exhibition_id','status']))
                            <a href="{{ route('admin.species.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="card card-ocean">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-ocean mb-0">
                        <thead>
                            <tr>
                                <th style="width:42px;"></th>
                                <th>Especie</th>
                                <th>Exhibición</th>
                                <th>Estado IUCN</th>
                                <th>Peligro</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($species as $item)
                                <tr>
                                    <td class="ps-3">
                                        @if($item->image)
                                            <img src="{{ asset('storage/'.$item->image) }}"
                                                 style="width:36px;height:36px;object-fit:cover;border-radius:.4rem;border:1px solid rgba(3,64,120,.1);"
                                                 alt="{{ $item->common_name }}">
                                        @else
                                            <div style="width:36px;height:36px;background:rgba(3,64,120,.07);border-radius:.4rem;display:flex;align-items:center;justify-content:center;color:var(--cerulean);">
                                                <i class="bi bi-fish" style="font-size:.9rem;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold small text-prussian">{{ $item->common_name }}</div>
                                        <div class="fst-italic text-muted" style="font-size:.75rem;">{{ $item->scientific_name }}</div>
                                    </td>
                                    <td>
                                        <span class="small">{{ $item->exhibition->name ?? '—' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $iucnColor = match($item->conservation_status) {
                                                'Preocupación Menor' => '#198754',
                                                'Casi Amenazada'     => '#8abe3a',
                                                'Vulnerable'         => '#ffc107',
                                                'En Peligro'         => '#fd7e14',
                                                'Peligro Crítico'    => '#dc3545',
                                                default              => '#6c757d',
                                            };
                                        @endphp
                                        <span style="font-size:.72rem;font-weight:600;color:{{ $iucnColor }};">
                                            {{ $item->conservation_status ?? 'Sin evaluar' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $dCfg = ['low'=>['Bajo','#198754'],'medium'=>['Medio','#fd7e14'],'high'=>['Alto','#dc3545']];
                                            [$dLabel,$dColor] = $dCfg[$item->danger_level] ?? ['—','#6c757d'];
                                        @endphp
                                        <span style="font-size:.72rem;font-weight:600;color:{{ $dColor }};">{{ $dLabel }}</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.species.show', $item->id) }}"
                                               class="btn btn-outline-secondary btn-sm" title="Ver detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.species.edit', $item->id) }}"
                                               class="btn btn-outline-yale btn-sm" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.species.destroy', $item->id) }}" method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar a {{ addslashes($item->common_name) }} del catálogo?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-fish fs-2 d-block mb-2 opacity-30"></i>
                                        @if(request()->hasAny(['search','exhibition_id','status']))
                                            No se encontraron especies con los filtros aplicados.
                                        @else
                                            No hay especies registradas aún.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($species->hasPages())
                <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center py-3 px-4">
                    <small class="text-muted">
                        Mostrando {{ $species->firstItem() }}–{{ $species->lastItem() }} de {{ $species->total() }} especies
                    </small>
                    {{ $species->links() }}
                </div>
            @else
                <div class="card-footer bg-white border-0 py-2 px-4">
                    <small class="text-muted">{{ $species->total() }} especie(s) encontrada(s)</small>
                </div>
            @endif
        </div>

    </main>
</div>
</div>
</div>
@endsection
