@extends('layouts.app')

@section('title', 'Detalle de Evaluación - Fundición Pacífico')

@section('content')
<style>
:root { --fp-main-text: #1e293b; --fp-muted-text: #64748b; --fp-border: #e2e8f0; --fp-bg-light: #f8fafc; }
.text-main { color: var(--fp-main-text) !important; }
.text-muted-custom { color: var(--fp-muted-text) !important; }
.border-custom { border: 1px solid var(--fp-border) !important; }
.fw-black { font-weight: 900 !important; }
</style>

<main class="flex-grow-1 d-flex justify-content-center py-4 py-md-5">
    <div class="container-fluid d-flex flex-column gap-4" style="max-width: 800px;">
        
        <div class="px-2 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-main fs-3 fw-black mb-1">Detalle de Evaluación</h1>
                <p class="text-muted-custom mb-0 text-sm">Orden de Compra #{{ $evaluacion->orden_id }}</p>
            </div>
            <a href="{{ route('evaluaciones.historial', $evaluacion->orden->proveedor_id) }}" class="btn btn-light border-custom rounded-3 d-flex align-items-center gap-2 px-3 py-2 text-sm fw-bold shadow-sm">
                <span class="material-symbols-outlined fs-5">arrow_back</span>
                Volver al Historial
            </a>
        </div>

        <div class="px-2">
            <div class="card bg-white border-custom rounded-4 shadow-sm p-4">
                
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6 border-end border-custom">
                        <span class="text-muted-custom text-xs fw-bold text-uppercase d-block mb-1">Proveedor</span>
                        <span class="text-main fs-5 fw-bold">{{ $evaluacion->orden->proveedor->razon_social }}</span>
                    </div>
                    <div class="col-12 col-md-6">
                        <span class="text-muted-custom text-xs fw-bold text-uppercase d-block mb-1">Fecha de Evaluación</span>
                        <span class="text-main fs-5 fw-bold">{{ sprintf('%02d/%02d/%d', $evaluacion->dia_evaluacion, $evaluacion->mes_evaluacion, $evaluacion->anio_evaluacion) }}</span>
                    </div>
                </div>

                <div class="bg-light rounded-3 p-4 mb-4 border border-custom text-center">
                    <span class="text-muted-custom text-xs fw-bold text-uppercase d-block mb-2">Puntaje Total Asignado</span>
                    <h2 class="display-4 fw-black text-main mb-0">{{ number_format($evaluacion->puntaje_total, 2) }} <span class="fs-5 text-muted-custom">/ 10.0</span></h2>
                </div>

                <div>
                    <span class="text-muted-custom text-xs fw-bold text-uppercase d-block mb-2">Observaciones / Comentarios</span>
                    <div class="p-3 border border-custom rounded-3 bg-light text-main">
                        {{ $evaluacion->observaciones ?? 'No se registraron observaciones para esta evaluación.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
@endsection