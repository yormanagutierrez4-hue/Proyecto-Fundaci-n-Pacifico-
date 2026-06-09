@extends('layouts.app')

@section('title', 'Resumen de Orden OC-' . $orden->id)

@section('content')
<div class="container mx-auto py-4 animate-fade-in" style="max-width: 1100px;">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary fw-bold text-uppercase mb-2 px-3 py-2 rounded-pill" style="font-size: 0.75rem;">
                Código Interno: OC-{{ $orden->anio_emision }}-{{ str_pad($orden->id, 4, '0', STR_PAD_LEFT) }}
            </span>
            <h1 class="fw-black text-dark m-0" style="font-size: 1.85rem; letter-spacing: -0.02em;">Detalle de Orden de Compra</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ordenes.index') }}" class="btn btn-light border fw-bold text-secondary shadow-sm">
                <span class="material-symbols-outlined align-middle fs-5 me-1">arrow_back</span> Volver
            </a>
            <button onclick="window.print();" class="btn btn-white border fw-bold text-dark shadow-sm">
                <span class="material-symbols-outlined align-middle fs-5 me-1">print</span> Imprimir / PDF
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
            <span class="material-symbols-outlined text-success">check_circle</span>
            <div class="fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card border-light-subtle rounded-3 shadow-sm bg-white h-100">
                <div class="card-body p-4 d-flex flex-column gap-4">
                    
                    <div>
                        <label class="text-secondary fw-bold text-uppercase d-block mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Estado del Pedido</label>
                        <span class="badge {{ $orden->estado == 'Emitida' ? 'bg-success' : 'bg-warning' }} px-3 py-2 fs-6 rounded-2 fw-bold">
                            {{ $orden->estado }}
                        </span>
                    </div>

                    <hr class="my-0 opacity-25">

                    <div>
                        <label class="text-secondary fw-bold text-uppercase d-block mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Proveedor Solicitado</label>
                        <h5 class="fw-bold text-dark mb-1">{{ $orden->proveedor->razon_social }}</h5>
                        <p class="text-secondary small mb-2"><strong class="text-dark">RIF:</strong> {{ $orden->proveedor->rif }}</p>
                        <p class="text-secondary small mb-0 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">call</span> {{ $orden->proveedor->telefono_provider ?? $orden->proveedor->telefono_proveedor }}
                        </p>
                    </div>

                    <hr class="my-0 opacity-25">

                    <div>
                        <label class="text-secondary fw-bold text-uppercase d-block mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Datos de Emisión</label>
                        <p class="text-dark small mb-2"><strong>Fecha:</strong> {{ sprintf('%02d/%02d/%d', $orden->dia_emision, $orden->mes_emision, $orden->anio_emision) }}</p>
                        <p class="text-dark small mb-0"><strong>Analista Técnico:</strong> {{ $orden->empleado->nombres_empleado }} {{ $orden->empleado->apellidos_empleado }}</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            
            <div class="card border-light-subtle rounded-3 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-light border-bottom p-3">
                    <h3 class="h6 fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-5">fact_check</span>
                        Especificaciones de Suministros
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light border-bottom">
                            <tr>
                                <th style="font-size: 0.72rem;" class="text-secondary text-uppercase fw-bold ps-4">Material de Grifería</th>
                                <th style="font-size: 0.72rem;" class="text-secondary text-uppercase fw-bold text-center">Cant. Solicitada</th>
                                <th style="font-size: 0.72rem;" class="text-secondary text-uppercase fw-bold text-end">Precio Unit.</th>
                                <th style="font-size: 0.72rem;" class="text-secondary text-uppercase fw-bold text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orden->detalles as $detalle)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark">{{ $detalle->material->nombre_material }}</div>
                                    <span class="text-secondary" style="font-size: 0.8rem;">
                                        Marca: {{ $detalle->material->marca }} | Medida: {{ $detalle->material->unidad_medida ?? 'Unidades' }}
                                    </span>
                                </td>
                                <td class="text-center fw-semibold text-dark">{{ $detalle->cantidad_material }}</td>
                                <td class="text-end text-secondary">${{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td class="text-end fw-bold text-dark pe-4">${{ number_format($detalle->cantidad_material * $detalle->precio_unitario, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light border-top">
                            <tr>
                                <td colspan="3" class="text-end fw-bold text-uppercase text-secondary pe-3" style="font-size: 0.8rem;">Monto Neto Total:</td>
                                <td class="text-end fw-black text-primary pe-4" style="font-size: 1.25rem;">${{ number_format($orden->monto_total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <div class="card border-light-subtle rounded-3 shadow-sm bg-white p-4 h-100">
                        <h4 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary fs-5">gavel</span>
                            Términos y Condiciones
                        </h4>
                        <p class="text-secondary small lh-base mb-0" style="white-space: pre-line;">
                            {{ $orden->terminos_condiciones ?? 'No se registraron cláusulas de compra o condiciones específicas para este pedido comercial.' }}
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card border-light-subtle rounded-3 shadow-sm bg-white p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="h6 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary fs-5">folder_zip</span>
                                Documentación Técnica Adjunta
                            </h4>
                            <p class="text-secondary small mb-3">Planos dimensionales, tolerancias metalúrgicas o archivos CAD adjuntados por el analista.</p>
                        </div>
                        
                        <div>
                            @if($orden->documentacion_tecnica)
                                <a href="{{ asset('storage/' . $orden->documentacion_tecnica) }}" target="_blank" class="btn btn-outline-primary w-100 fw-bold d-flex align-items-center justify-content-center gap-2 py-2">
                                    <span class="material-symbols-outlined">download</span> Descargar Ficha Técnica / STEP
                                </a>
                            @else
                                <div class="alert alert-light border text-center text-secondary small py-2 mb-0 rounded-2">
                                    No se adjuntaron archivos técnicos.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection