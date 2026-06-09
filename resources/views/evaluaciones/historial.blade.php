@extends('layouts.app')

@section('title', 'Historial de Órdenes - Fundición Pacífico')

@section('content')
<style>
:root {
    --fp-main-text: #1e293b; 
    --fp-muted-text: #64748b; 
    --fp-border: #e2e8f0; 
    --fp-bg-light: #f8fafc; 
}

.text-main { color: var(--fp-main-text) !important; }
.text-muted-custom { color: var(--fp-muted-text) !important; }
.bg-light-custom { background-color: var(--fp-bg-light) !important; }
.border-custom { border: 1px solid var(--fp-border) !important; }

.fw-black { font-weight: 900 !important; }
.tracking-tight { letter-spacing: -0.025em; }
.text-sm { font-size: 0.875rem !important; }
.text-xs { font-size: 0.75rem !important; }

.btn-action-success {
    color: #166534;
    background-color: #dcfce7;
    border: 1px solid #bbf7d0;
    transition: all 0.2s ease-in-out;
}
.btn-action-success:hover {
    background-color: #bbf7d0 !important;
    border-color: #86efac !important;
    color: #14532d;
}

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

.nav-tabs .nav-link {
    color: var(--fp-muted-text);
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 600;
    padding: 1rem 1.5rem;
    transition: all 0.2s ease;
}
.nav-tabs .nav-link:hover { border-color: var(--fp-border); color: var(--fp-main-text); }
.nav-tabs .nav-link.active {
    color: #0d6efd;
    border-bottom: 3px solid #0d6efd;
    background: transparent;
}
</style>

<main class="flex-grow-1 d-flex justify-content-center py-4 py-md-5">
    <div class="container-fluid d-flex flex-column gap-4" style="max-width: var(--fp-max-width, 1400px);">
        
        <div class="px-2 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 text-sm">
                        <li class="breadcrumb-item"><a href="{{ route('proveedores.eval_general') }}" class="text-decoration-none">Proveedores</a></li>
                        <li class="breadcrumb-item active text-muted-custom" aria-current="page">Historial de Órdenes</li>
                    </ol>
                </nav>
                <h1 class="text-main fs-3 fw-black tracking-tight mb-1">
                    Órdenes de Compra: <span class="text-secondary">{{ $proveedor->razon_social }}</span>
                </h1>
                <p class="text-muted-custom mb-0 text-sm">
                    <span class="fw-bold">RIF:</span> {{ $proveedor->rif }} &nbsp;|&nbsp; 
                    <span class="fw-bold">Teléfono:</span> {{ $proveedor->telefono_proveedor ?? 'No registrado' }}
                </p>
            </div>
            
            <a href="{{ route('proveedores.eval_general') }}" class="btn btn-light border-custom rounded-3 d-flex align-items-center gap-2 px-3 py-2 text-sm fw-bold shadow-sm">
                <span class="material-symbols-outlined fs-5">arrow_back</span>
                Volver a Proveedores
            </a>
        </div>

        <div class="px-2">
            <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden">
                
                <ul class="nav nav-tabs bg-light-custom px-3 pt-2 border-bottom border-custom" id="ordenesTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active d-flex align-items-center gap-2" id="pendientes-tab" data-bs-toggle="tab" data-bs-target="#pendientes" type="button" role="tab">
                            Por Evaluar
                            @if($ordenesPendientes->count() > 0)
                                <span class="badge bg-danger rounded-pill text-xs">{{ $ordenesPendientes->count() }}</span>
                            @endif
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-flex align-items-center gap-2" id="evaluadas-tab" data-bs-toggle="tab" data-bs-target="#evaluadas" type="button" role="tab">
                            Historial de Evaluaciones
                            <span class="badge bg-secondary rounded-pill text-xs">{{ $ordenesEvaluadas->count() }}</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="ordenesTabsContent">
                    
                    <div class="tab-pane fade show active" id="pendientes" role="tabpanel" aria-labelledby="pendientes-tab">
                        @if($ordenesPendientes->isEmpty())
                            <div class="text-center py-5">
                                <span class="material-symbols-outlined text-success mb-3" style="font-size: 4rem;">check_circle</span>
                                <h5 class="fw-bold text-main mb-1">¡Todo al día!</h5>
                                <p class="text-muted-custom mb-0">No hay órdenes de compra pendientes por evaluar para este proveedor.</p>
                            </div>
                        @else
                            <div class="table-responsive mb-0">
                                <table class="table table-custom mb-0">
                                    <thead>
                                        <tr>
                                            <th>Código Orden</th>
                                            <th>Fecha Emisión</th>
                                            <th>Monto Total</th>
                                            <th>Estatus Interno</th>
                                            <th class="text-center">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ordenesPendientes as $orden)
                                            <tr>
                                                <td class="fw-bold text-main">{{ $orden->codigo_orden ?? '#' . $orden->id }}</td>
                                                <td class="text-muted-custom">
                                                    {{ $orden->fecha_emision ? \Carbon\Carbon::parse($orden->fecha_emision)->format('d/m/Y') : 'N/A' }}
                                                </td>
                                                <td class="fw-medium">${{ number_format($orden->total_orden, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-light border text-secondary text-uppercase rounded-pill px-2 py-1 text-xs fw-bold">
                                                        {{ $orden->estado_orden }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('ordenes.evaluar', $orden->id) }}" class="btn btn-sm btn-action-success fw-bold d-inline-flex align-items-center gap-1 px-3 py-2 rounded-3 shadow-sm">
                                                        <span class="material-symbols-outlined fs-6">fact_check</span>
                                                        Evaluar Orden
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade" id="evaluadas" role="tabpanel" aria-labelledby="evaluadas-tab">
                        @if($ordenesEvaluadas->isEmpty())
                            <div class="text-center py-5">
                                <span class="material-symbols-outlined text-muted-custom mb-3" style="font-size: 4rem;">folder_open</span>
                                <h5 class="fw-bold text-main mb-1">Sin registros previos</h5>
                                <p class="text-muted-custom mb-0">Este proveedor aún no cuenta con auditorías de compra finalizadas.</p>
                            </div>
                        @else
                            <div class="table-responsive mb-0">
                                <table class="table table-custom mb-0">
                                    <thead>
                                        <tr>
                                            <th>Código Orden</th>
                                            <th>Fecha Evaluación</th>
                                            <th>Puntaje</th>
                                            <th>Clasificación</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ordenesEvaluadas as $orden)
                                            @php
                                                $score = $orden->evaluacion?->puntaje_total; 

                                                if ($score === null) {
                                                    $badgeBg = 'bg-light border text-secondary';
                                                    $statusText = 'Sin Evaluación';
                                                } elseif ($score >= 8.0) {
                                                    $badgeBg = 'bg-success bg-opacity-10 text-success border border-success';
                                                    $statusText = 'Preferencial / Aprobado';
                                                } elseif ($score >= 5.0) {
                                                    $badgeBg = 'bg-warning bg-opacity-10 text-warning border border-warning';
                                                    $statusText = 'Regular / Observación';
                                                } else {
                                                    $badgeBg = 'bg-danger bg-opacity-10 text-danger border border-danger';
                                                    $statusText = 'No Apto / Rechazado';
                                                }
                                            @endphp
                                            <tr>
                                                <td class="fw-bold text-main">{{ $orden->codigo_orden ?? '#' . $orden->id }}</td>
                                                <td class="text-muted-custom">
                                                    {{ $orden->evaluacion ? \Carbon\Carbon::parse($orden->evaluacion->fecha_evaluacion ?? ($orden->evaluacion->created_at ?? ''))->format('d/m/Y') : 'N/A' }}
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-baseline gap-1">
                                                        <span class="fw-bold fs-6 text-main">
                                                            {{ $score !== null ? number_format($score, 2) : 'Sin nota' }}
                                                        </span>
                                                        @if($score !== null)
                                                            <span class="text-muted-custom text-xs">/ 10.0</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $badgeBg }} rounded-pill px-2 py-1 text-uppercase text-xs fw-bold shadow-sm">
                                                        {{ $statusText }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($orden->evaluacion)
                                                        <div class="d-flex justify-content-center gap-2">
                                                            
                                                            <a href="{{ route('evaluaciones.show', $orden->evaluacion->id) }}" class="btn btn-sm btn-light border-custom text-primary d-flex align-items-center justify-content-center p-2 rounded-3 shadow-sm" title="Ver Detalle">
                                                                <span class="material-symbols-outlined" style="font-size: 18px;">visibility</span>
                                                            </a>
                                                            
                                                            <a href="{{ route('evaluaciones.edit', $orden->evaluacion->id) }}" class="btn btn-sm btn-light border-custom text-warning d-flex align-items-center justify-content-center p-2 rounded-3 shadow-sm" title="Editar Evaluación">
                                                                <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                                                            </a>
                                                            
                                                            <form action="{{ route('evaluaciones.destroy', $orden->evaluacion->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('¿Está seguro de que desea eliminar esta evaluación? Esta acción no se puede deshacer.');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-light border-custom text-danger d-flex align-items-center justify-content-center p-2 rounded-3 shadow-sm" title="Eliminar Evaluación">
                                                                    <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                                                                </button>
                                                            </form>

                                                        </div>
                                                    @else
                                                        <span class="text-muted-custom text-xs">N/A</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </div>
</main>
@endsection