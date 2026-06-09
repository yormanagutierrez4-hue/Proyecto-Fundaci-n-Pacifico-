@extends('layouts.app')

@section('title', 'Órdenes de Compra - Fundición Pacífico')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('proveedores.eval_general') }}" class="text-decoration-none">Evaluación</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Órdenes de Compra</li>
                </ol>
            </nav>
            <h1 class="h3 mb-1 fw-bold text-dark">Órdenes de Compra: <span class="text-primary">{{ $proveedor->razon_social }}</span></h1>
            <p class="text-muted-custom mb-0">RIF: {{ $proveedor->rif }} | Teléfono: {{ $proveedor->telefono_proveedor ?? 'No registrado' }}</p>
        </div>
        <a href="{{ route('proveedores.eval_general') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
            Volver a Proveedores
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-secondary">receipt_long</span>
                Historial de Suministros Asociados
            </h5>
        </div>
        
        <div class="card-body p-0">
            @if($ordenes->isEmpty())
                <div class="text-center py-5">
                    <span class="material-symbols-outlined text-muted-custom display-1">folder_open</span>
                    <h5 class="mt-3 fw-semibold">Sin órdenes registradas</h5>
                    <p class="text-muted-custom">Este proveedor no posee órdenes de compra cargadas en el sistema industrial.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-dark">
                        <thead class="table-light text-secondary fw-semibold" style="font-size: 13px;">
                            <tr>
                                <th class="ps-4 py-3">CÓDIGO OC</th>
                                <th>FECHA DE EMISIÓN</th>
                                <th>MONTO TOTAL</th>
                                <th>ESTADO</th>
                                <th class="text-end pe-4">ACCION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ordenes as $orden)
                                <tr>
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        {{ $orden->codigo_orden ?? '#' . $orden->id }}
                                    </td>
                                    
                                    <td class="text-secondary">
                                        {{ $orden->fecha_emision ? \Carbon\Carbon::parse($orden->fecha_emision)->format('d/m/Y') : 'N/A' }}
                                    </td>
                                    
                                    <td class="fw-medium">
                                        ${{ number_format($orden->total_orden, 2) }}
                                    </td>
                                    
                                    <td>
                                        <span class="badge bg-primary-light text-primary text-uppercase px-2.5 py-1.5 rounded" style="font-size: 11px; font-weight: 600;">
                                            {{ $orden->estado_orden }}
                                        </span>
                                    </td>
                                    
                                    <td class="text-end pe-4">
                                        <a href="{{ route('ordenes.evaluar', $orden->id) }}" 
                                           class="btn btn-success d-inline-flex align-items-center gap-2 px-3 py-1.5 shadow-none" 
                                           style="border-radius: 8px; font-size: 14px; font-weight: 500; background-color: #10b981; border-color: #10b981;">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">star</span>
                                            Evaluar esta Orden
                                        </a>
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
@endsection