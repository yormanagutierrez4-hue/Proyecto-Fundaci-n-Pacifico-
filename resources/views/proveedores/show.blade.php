@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4 mb-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-main mb-0">Detalle del Proveedor</h4>
            <span class="text-muted-custom text-sm">Visualizando la información completa del registro #{{ $proveedor->id }}</span>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-light bg-light-custom border-custom rounded-3 d-flex align-items-center fw-medium px-3">
                <span class="material-symbols-outlined fs-5 me-2">edit_note</span> Editar
            </a>
            
            <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas enviar a este proveedor a la papelera? Podrás restaurarlo más adelante si lo necesitas.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger rounded-3 d-flex align-items-center fw-medium px-3">
                    <span class="material-symbols-outlined fs-5 me-2">delete</span> Eliminar
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        {{-- COLUMNA IZQUIERDA: TARJETA DEL PROVEEDOR --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-custom rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-main bg-opacity-10 border-bottom border-custom p-4 text-center">
                    <div class="bg-white border-custom shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 64px; height: 64px;">
                        <span class="material-symbols-outlined fs-2 text-main">storefront</span>
                    </div>
                    <h5 class="fw-bold text-main mb-0">{{ $proveedor->razon_social }}</h5>
                    
                    <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                        <span class="badge bg-white text-secondary border px-3 py-2 rounded-pill shadow-sm">
                            {{ $proveedor->rif }}
                        </span>
                        
                        @php
                            // Extrae los puntajes de las evaluaciones de sus órdenes y saca el promedio global
                            $promedio = $proveedor->ordenes->pluck('evaluacion.puntaje_total')->filter()->avg();
                        @endphp

                        @if($promedio)
                            <span class="badge {{ $promedio >= 8 ? 'bg-success' : ($promedio >= 5 ? 'bg-warning text-dark' : 'bg-danger') }} border border-light px-3 py-2 rounded-pill shadow-sm d-flex align-items-center">
                                <span class="material-symbols-outlined fs-6 me-1" style="font-size: 14px;">star</span>
                                Nota: {{ number_format($promedio, 2) }} / 10
                            </span>
                        @else
                            <span class="badge bg-light text-muted border px-3 py-2 rounded-pill shadow-sm d-flex align-items-center">
                                <span class="material-symbols-outlined fs-6 me-1" style="font-size: 14px;">schedule</span>
                                Sin evaluar
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <h6 class="fw-bold d-flex align-items-center mb-3">
                        <span class="material-symbols-outlined me-2 fs-5 text-main">contact_page</span> 
                        Datos de Contacto
                    </h6>
                    <ul class="list-unstyled mb-4 ms-1">
                        <li class="d-flex align-items-center mb-3">
                            <div class="bg-light-custom rounded p-2 me-3 d-flex border border-custom">
                                <span class="material-symbols-outlined fs-6 text-muted-custom">call</span>
                            </div>
                            <span class="text-secondary fw-medium">{{ $proveedor->telefono_proveedor }}</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="bg-light-custom rounded p-2 me-3 d-flex border border-custom">
                                <span class="material-symbols-outlined fs-6 text-muted-custom">mail</span>
                            </div>
                            <span class="text-secondary fw-medium text-break">{{ $proveedor->correo_proveedor }}</span>
                        </li>
                    </ul>

                    <hr class="border-custom my-4">
                    
                    <h6 class="fw-bold d-flex align-items-center mb-3">
                        <span class="material-symbols-outlined me-2 fs-5 text-main">location_on</span> 
                        Localización
                    </h6>
                    <div class="d-flex align-items-start ms-1 mb-4">
                        <p class="text-secondary mb-0 lh-base">{{ $proveedor->direccion }}</p>
                    </div>

                    <hr class="border-custom my-4">

                    <h6 class="fw-bold d-flex align-items-center mb-3">
                        <span class="material-symbols-outlined me-2 fs-5 text-main">category</span> 
                        Materiales Suministrados
                    </h6>
                    <div class="d-flex flex-wrap gap-2 ms-1">
                        @forelse($proveedor->materiales as $material)
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 text-uppercase fw-bold" style="font-size: 11px;">
                                {{ $material->nombre_material }}
                            </span>
                        @empty
                            <span class="text-muted-custom fst-italic" style="font-size: 13px;">Este proveedor aún no tiene materiales asignados.</span>
                        @endforelse
                    </div>
                </div>

                <div class="card-footer bg-white border-top border-custom p-3">
                    <a href="{{ route('proveedores.index') }}" class="btn btn-light border-custom rounded-3 w-100 d-flex justify-content-center align-items-center fw-bold py-2">
                        <span class="material-symbols-outlined me-2 fs-5">arrow_back</span> Volver al Directorio
                    </a>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: HISTORIAL DINÁMICO DE ÓRDENES --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-custom rounded-4 h-100">
                <div class="card-header bg-white border-bottom border-custom p-4 pb-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold d-flex align-items-center text-dark">
                        <span class="material-symbols-outlined me-2 text-main">history</span> 
                        Resumen de Órdenes de Compra
                    </h6>
                </div>
                
                <div class="card-body p-0 bg-light-custom">
                    @if($proveedor->ordenes->isEmpty())
                        {{-- Estado vacío real si no tiene órdenes en la base de datos --}}
                        <div class="d-flex flex-column align-items-center justify-content-center p-5 text-center h-100 bg-white rounded-bottom-4">
                            <div class="bg-light-custom rounded-circle shadow-sm d-flex justify-content-center align-items-center mb-4 border border-custom" style="width: 75px; height: 75px;">
                                <span class="material-symbols-outlined text-muted" style="font-size: 36px;">inbox_customize</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Sin órdenes registradas</h5>
                            <p class="text-muted-custom px-md-5 mb-0 text-sm" style="max-width: 450px;">
                                Este proveedor no tiene ninguna orden de compra asociada actualmente en el sistema.
                            </p>
                        </div>
                    @else
                        {{-- Tabla con historial real --}}
                        <div class="table-responsive bg-white rounded-bottom-4">
                            <table class="table table-hover align-middle mb-0 text-sm">
                                <thead class="table-light text-uppercase text-muted-custom" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Cód. Orden</th>
                                        <th>Monto Total</th>
                                        <th>Estatus</th>
                                        <th>Calificación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($proveedor->ordenes->take(5) as $orden)
                                        @php
                                            $score = $orden->evaluacion?->puntaje_total;
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-bold text-secondary">#{{ $orden->id }}</td>
                                            <td class="fw-medium">${{ number_format($orden->monto_total, 2) }}</td>
                                            <td>
                                                <span class="badge {{ $orden->estado_orden === 'Evaluada' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-15 text-warning-custom' }} border rounded-3 px-2 py-1 text-uppercase fw-bold text-xs">
                                                    {{ $orden->estado_orden ?? 'Emitida' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($score !== null)
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span class="fw-bold {{ $score >= 8 ? 'text-success' : ($score >= 5 ? 'text-warning-custom' : 'text-danger') }}">
                                                            {{ number_format($score, 1) }}
                                                        </span>
                                                        <span class="text-muted text-xs">/10</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted fst-italic text-xs">Pendiente</span>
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
@endsection