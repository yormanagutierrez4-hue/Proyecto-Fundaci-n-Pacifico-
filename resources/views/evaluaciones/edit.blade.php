@extends('layouts.app')

@section('title', 'Editar Evaluación - Fundición Pacífico')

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
                <h1 class="text-main fs-3 fw-black mb-1">Editar Evaluación</h1>
                <p class="text-muted-custom mb-0 text-sm">Modificando registro de la Orden #{{ $evaluacion->orden_id }}</p>
            </div>
            <a href="{{ route('evaluaciones.historial', $evaluacion->orden->proveedor_id) }}" class="btn btn-light border-custom rounded-3 d-flex align-items-center gap-2 px-3 py-2 text-sm fw-bold shadow-sm">
                <span class="material-symbols-outlined fs-5">close</span>
                Cancelar
            </a>
        </div>

        <div class="px-2">
            <div class="card bg-white border-custom rounded-4 shadow-sm p-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4 text-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('evaluaciones.update', $evaluacion->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="puntaje_total" class="form-label fw-bold text-main text-sm">Puntaje Total (Base 10)</label>
                        <input type="number" step="0.01" min="0" max="10" name="puntaje_total" id="puntaje_total" class="form-control form-control-lg border-custom rounded-3 text-sm" value="{{ old('puntaje_total', $evaluacion->puntaje_total) }}" required>
                        <div class="form-text text-muted-custom text-xs">Ajuste la calificación general del proveedor en esta orden.</div>
                    </div>

                    <div class="mb-4">
                        <label for="observaciones" class="form-label fw-bold text-main text-sm">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="4" class="form-control border-custom rounded-3 text-sm" placeholder="Escriba aquí si hubo retrasos, material defectuoso, u otro detalle importante...">{{ old('observaciones', $evaluacion->observaciones) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-custom">
                        <button type="submit" class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined fs-5">save</span>
                            Guardar Cambios
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</main>
@endsection