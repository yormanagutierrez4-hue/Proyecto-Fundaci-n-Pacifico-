@extends('layouts.app')

@section('title', 'Gestión de Proveedores - Fundición Pacífico')

@section('content')
<style>
/* --- VARIABLES Y UTILIDADES --- */
:root {
    --fp-main-text: #1e293b; 
    --fp-muted-text: #64748b; 
    --fp-border: #e2e8f0; 
    --fp-bg-light: #f8fafc; 
    --fp-danger: #dc2626;
}

.text-main { color: var(--fp-main-text) !important; }
.text-muted-custom { color: var(--fp-muted-text) !important; }
.bg-light-custom { background-color: var(--fp-bg-light) !important; }
    
/* Botones de acción personalizados */
.btn-action-view { color: #0ea5e9; }
.btn-action-view:hover { background-color: #e0f2fe !important; border-color: #bae6fd !important; }

.btn-action-edit { color: #8b5cf6; }
.btn-action-edit:hover { background-color: #ede9fe !important; border-color: #ddd6fe !important; }

.btn-action-delete { color: var(--fp-danger); }
.btn-action-delete:hover { background-color: #fee2e2 !important; border-color: #fecaca !important; }

.border-custom { border: 1px solid var(--fp-border) !important; }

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
.table-custom tr:last-child td {
    border-bottom: none; 
}
.table-custom tbody tr:hover td {
    background-color: var(--fp-bg-light);
}
</style>

<main class="flex-grow-1 d-flex justify-content-center py-4 py-md-5">
    <div class="container-fluid d-flex flex-column gap-4" style="max-width: var(--fp-max-width, 1400px);">
        
        <div class="px-2 d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h1 class="text-main fs-2 fw-black tracking-tight mb-2">Gestión de Proveedores</h1>
                <p class="text-muted-custom mb-0">Directorio central de suministros y registro fiscal de la planta.</p>
            </div>
            <a href="{{ route('proveedores.create') }}" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2 rounded-3">
                <span class="material-symbols-outlined">add</span> Nuevo Proveedor
            </a>
        </div>

        @if(session('success'))
            <div class="px-2">
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm rounded-4" role="alert">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span class="fw-medium">{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        {{-- Filtros de Búsqueda --}}
        <div class="px-2 mt-2">
            <div class="card bg-white border-custom rounded-4 p-4 shadow-sm">
                <form method="GET" action="{{ route('proveedores.index') }}">
                    <div class="row g-3 align-items-center">
                        
                        <div class="col-12 col-md-4">
                            <div class="position-relative">
                                <span class="material-symbols-outlined text-muted-custom search-icon">search</span>
                                <input type="text" name="buscar" class="form-control form-control-lg rounded-3 search-input text-sm" placeholder="Buscar por Nombre o RIF..." value="{{ request('buscar') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <select name="material_id" class="form-select form-select-lg rounded-3 border-custom text-sm" style="height: 48px;">
                                <option value="">Todos los materiales</option>
                                @foreach($materiales ?? [] as $material)
                                    <option value="{{ $material->id }}" {{ request('material_id') == $material->id ? 'selected' : '' }}>
                                        {{ $material->nombre_material }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <select name="orden_nota" class="form-select form-select-lg rounded-3 border-custom text-sm" style="height: 48px;">
                                <option value="">Ordenar por calificación</option>
                                <option value="desc" {{ request('orden_nota') == 'desc' ? 'selected' : '' }}>Notas más altas primero</option>
                                <option value="asc" {{ request('orden_nota') == 'asc' ? 'selected' : '' }}>Notas más bajas primero</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary text-white fw-bold px-3 py-2 rounded-3 text-sm shadow-sm border-0 w-100" style="height: 48px;">
                                Buscar
                            </button>
                            
                            @if(request()->filled('buscar') || request()->filled('material_id') || request()->filled('orden_nota'))
                                <a href="{{ route('proveedores.index') }}" class="btn btn-light border-custom rounded-3 d-flex align-items-center justify-content-center w-100" style="height: 48px;" title="Limpiar Filtros">
                                    <span class="material-symbols-outlined">mop</span>
                                </a>
                            @endif
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Tabla de Proveedores --}}
        <div class="px-2 mb-4">
            <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden h-100">
                <div class="table-responsive bg-white mb-0">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="w-auto text-center">ID</th>
                                <th>Proveedor / RIF</th>
                                <th class="text-center">Materiales</th>
                                <th>Contacto</th>
                                <th>Localización</th>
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
                                    @if($proveedor->materiales->count())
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
                                        
                                <td>
                                    <span class="text-muted-custom text-xs d-block" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $proveedor->direccion }}
                                    </span>
                                </td>
                                        
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('proveedores.show', $proveedor->id) }}" class="btn btn-sm btn-light bg-light-custom border-custom btn-action-view rounded-3" title="Ver Detalles">
                                            <span class="material-symbols-outlined fs-6 d-block">visibility</span>
                                        </a>
                                        
                                        <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-sm btn-light bg-light-custom border-custom btn-action-edit rounded-3" title="Editar Proveedor">
                                            <span class="material-symbols-outlined fs-6 d-block">edit_note</span>
                                        </a>
                                        
                                        <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Confirmas que deseas eliminar permanentemente a {{ $proveedor->razon_social }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light bg-light-custom border-custom btn-action-delete rounded-3" title="Eliminar Proveedor">
                                                <span class="material-symbols-outlined fs-6 d-block">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center text-muted-custom">
                                        <span class="material-symbols-outlined fs-1 mb-2">inbox</span>
                                        <h5 class="fw-bold mb-1">Sin proveedores</h5>
                                        <p class="mb-0 text-sm">Aún no has registrado ningún proveedor en el sistema o la búsqueda no arrojó resultados.</p>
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