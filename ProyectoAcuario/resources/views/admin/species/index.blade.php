@extends('layouts.app')

@section('title', 'Gestión de Especies - Admin')

@push('styles')
<style>
    .card-species { border: 1px solid rgba(3,64,120,0.1); border-radius: 1rem; background: var(--white); overflow: hidden; box-shadow: 0 4px 15px rgba(10,17,40,0.05); transition: transform 0.2s; }
    .card-species:hover { transform: translateY(-3px); }
    .species-img { height: 160px; object-fit: cover; width: 100%; background: #f0f4f8; }
    .species-placeholder { height: 160px; background: rgba(3,64,120,0.05); color: var(--yale); display: flex; align-items: center; justify-content: center; }
</style>
@endpush

@section('content')
<div class="admin-wrapper py-4 text-prussian">
    <div class="container-fluid">
        <div class="row g-4">
            
            @include('admin.partials.sidebar')

            <main class="col-lg-9 col-xl-10">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Catálogo de Especies</h2>
                        <p class="text-muted mb-0">Administra la fauna, flora y registros biológicos de los estanques</p>
                    </div>
                    <a href="{{ route('admin.species.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Añadir Especie
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="background: rgba(25,135,84,0.1); border-left: 4px solid #198754;">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row g-3">
                    @forelse($species as $item)
                        <div class="col-sm-6 col-md-4 col-xl-3">
                            <div class="card-species card h-100 border-0">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="species-img" alt="{{ $item->common_name }}">
                                @else
                                    <div class="species-placeholder">
                                        <i class="bi bi-fish fs-2 opacity-50"></i>
                                    </div>
                                @endif
                                
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="fw-bold m-0 text-yale text-truncate" style="max-width: 75%;">{{ $item->common_name }}</h6>
                                            <span class="badge bg-light text-secondary border small" style="font-size: 0.65rem;">
                                                {{ $item->conservation_status ?? 'No Evaluado' }}
                                            </span>
                                        </div>
                                        <p class="text-muted small fst-italic mb-2 text-truncate">{{ $item->scientific_name }}</p>
                                        
                                        <div class="small mb-3">
                                            <i class="bi bi-water text-cerulean me-1"></i>
                                            <span class="text-secondary fw-semibold">Tanque:</span> {{ $item->exhibition->name ?? 'Sin asignar' }}
                                        </div>
                                    </div>

                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.species.edit', $item) }}" class="btn btn-sm btn-outline-secondary w-100">
                                            <i class="bi bi-pencil me-1"></i> Editar
                                        </a>
                                        <form action="{{ route('admin.species.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta especie del catálogo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="bi bi-info-circle fs-1 d-block mb-3 opacity-40"></i>
                            Aún no se han registrado especies biológicas en el sistema.
                        </div>
                    @endforelse
                </div>

                @if(method_exists($species, 'hasPages') && $species->hasPages())
                    <div class="mt-4">
                        {{ $species->links() }}
                    </div>
                @endif

            </main>
        </div>
    </div>
</div>
@endsection