@extends('layouts.app')

@section('title', 'Seleccionar Proveedor - Fundición Pacífico')

@section('content')
<style>
/* --- VARIABLES Y UTILIDADES --- */
:root {
    --fp-main-text: #1e293b; 
    --fp-muted-text: #64748b; 
    --fp-border: #e2e8f0; 
    --fp-bg-light: #f8fafc; 
    --fp-warning: #f59e0b;
}

.text-main { color: var(--fp-main-text) !important; }
.text-muted-custom { color: var(--fp-muted-text) !important; }
.bg-light-custom { background-color: var(--fp-bg-light) !important; }
.border-custom { border: 1px solid var(--fp-border) !important; }

/* Botón de acción Evaluar */
.btn-action-evaluate { 
    color: #d97706; 
    background-color: #fef3c7; 
    border: 1px solid #fde68a; 
    transition: all 0.2s ease-in-out; 
}
.btn-action-evaluate:hover { 
    background-color: #fde68a !important; 
    border-color: #fcd34d !important; 
    color: #b45309; 
}

.fw-black { font-weight: 900 !important; }
.tracking-tight { letter-spacing: -0.025em; }
.text-sm { font-size: 0.875rem !important; }
.text-xs { font-size: 0.75rem !important; }

/* --- ESTILOS DE BÚSQUEDA --- */
.search-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); z-index: 10; }
.search-input { 
    padding-left: 3rem; 
    background-color: var(--fp-bg-light);
    border: 1px solid var(--fp-border);
}
.search-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    background-color: #fff;
}

/* --- ESTILOS DE TABLA --- */
.table-custom th {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: var(--fp-muted-text);
    letter-spacing: 0.05em;
    border-bottom: 2px solid var(--fp-border);
    padding: 1rem 1.5rem;
    font-weight: 700;
    background: var(--fp-bg-light);
}
.table-custom td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--fp-border);
    color: var(--fp-main-text);
    transition: background-color 0.2s ease;
}
.table-custom tr:last-child td { border-bottom: none; }
.table-custom tbody tr:hover td { background-color: var(--fp-bg-light); }
</style>

<main class="flex-grow-1 d-flex justify-content-center py-4 py-md-5">
    <div class="container-fluid d-flex flex-column gap-4" style="max-width: var(--fp-max-width, 1400px);">
        
        <div class="px-2">
            <h1 class="text-main fs-2 fw-black tracking-tight mb-2">Evaluación de Proveedores</h1>
            <p class="text-muted-custom mb-0">Seleccione el proveedor que desea evaluar detalladamente en el sistema.</p>
        </div>

        <div class="px-2 mt-2">
            <div class="card bg-white border-custom rounded-4 p-4 shadow-sm">
                <form method="GET" action="{{ route('proveedores.eval_general') }}">
                    <div class="row g-3 align-items-center">
                        
                        <div class="col-12 col-md-5">
                            <div class="position-relative">
                                <span class="material-symbols-outlined text-muted-custom search-icon">search</span>
                                <input type="text" name="buscar" class="form-control form-control-lg rounded-3 search-input text-sm" placeholder="Buscar por Nombre o RIF..." value="{{ request('buscar') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-5">
                            <select name="material_id" class="form-select form-select-lg rounded-3 border-custom text-sm" style="height: 48px;">
                                <option value="">Todos los materiales</option>
                                @foreach($materiales ?? [] as $material)
                                    <option value="{{ $material->id }}" {{ request('material_id') == $material->id ? 'selected' : '' }}>
                                        {{ $material->nombre_material }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary text-white fw-bold px-3 py-2 rounded-3 text-sm shadow-sm border-0 w-100" style="height: 48px;">
                                Buscar
                            </button>
                            
                            @if(request()->filled('buscar') || request()->filled('material_id'))
                                <a href="{{ route('proveedores.eval_general') }}" class="btn btn-light border-custom rounded-3 d-flex align-items-center justify-content-center w-100" style="height: 48px;" title="Limpiar Filtros">
                                    <span class="material-symbols-outlined">mop</span>
                                </a>
                            @endif
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="px-2 mt-2 mb-4">
            <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden h-100">
                <div class="table-responsive bg-white mb-0">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="w-auto text-center">ID</th>
                                <th>Proveedor / RIF</th>
                                <th class="text-center">Materiales</th>
                                <th>Contacto</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proveedores as $proveedor)
                            <tr>
                                <td class="text-muted-custom text-center fw-bold">
                                    #{{ $proveedor->id }}
                                </td>
                                
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-sm text-main">{{ $proveedor->razon_social }}</span>
                                        <span class="text-muted-custom text-xs">{{ $proveedor->rif }}</span>
                                    </div>
                                </td>
                                
                                <td>
                                    @if($proveedor->materiales && $proveedor->materiales->count())
                                        <div class="d-flex flex-wrap justify-content-center gap-1">
                                            @foreach($proveedor->materiales as $material)
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 text-uppercase fw-bold" style="font-size: 10px;">
                                                    {{ $material->nombre_material }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="d-flex justify-content-center">
                                            <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 text-uppercase fw-bold" style="font-size: 10px;">
                                                No asignado
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                        
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-sm text-main">{{ $proveedor->correo_proveedor ?? 'Sin correo' }}</span>
                                        <span class="text-muted-custom text-xs">{{ $proveedor->telefono_proveedor }}</span>
                                    </div>
                                </td>
                                        
                                <td class="text-center">
                                    <a href="{{ route('evaluaciones.historial', $proveedor->id) }}" class="btn btn-sm btn-action-evaluate fw-bold d-inline-flex align-items-center gap-1 px-3 py-2 rounded-3 shadow-sm">
                                        <span class="material-symbols-outlined fs-6">star_half</span>
                                        Evaluar
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center text-muted-custom">
                                        <span class="material-symbols-outlined fs-1 mb-2">inbox</span>
                                        <h5 class="fw-bold mb-1">Sin proveedores</h5>
                                        <p class="mb-0 text-sm">No se encontraron proveedores para evaluar con los filtros actuales.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer bg-white border-top border-custom py-3 px-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <span class="text-muted-custom text-sm">
                        Mostrando un total de <span class="fw-bold text-main">{{ $proveedores->count() }}</span> proveedores
                    </span>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection