@extends('layouts.app')

@section('title', 'Análisis de Desempeño - Fundición Pacífico')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .border-custom { border: 1px solid #e2e8f0 !important; }
        .text-main { color: #1e293b !important; }
        .text-muted-custom { color: #64748b !important; }
        .text-success-custom { color: #16a34a !important; }
        .text-warning-custom { color: #f59e0b !important; }
        .tracking-wider { letter-spacing: 0.05em; }
    </style>

    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-5" style="max-width: 1200px;">
            
            {{-- Encabezado --}}
            <div>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
                    <div class="d-flex flex-column gap-2">
                        <h1 class="fw-black mb-0 text-dark" style="font-weight: 900; letter-spacing: -0.033em;">Análisis de Desempeño</h1>
                        <p class="text-secondary fs-5 mb-0">Resumen general de actividad y evaluación de proveedores en el sistema.</p>
                    </div>
                </div>
            </div>

            {{-- Fichas de Métricas (Diseño transferido de Gestión) --}}
            <div>
                <div class="row g-3">
                    {{-- Tarjeta 1: Total de Proveedores --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Total Registrados</p>
                                <span class="material-symbols-outlined text-primary">storefront</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalProveedores }}</p>
                            <div class="d-flex align-items-center gap-1 text-success-custom">
                                <span class="material-symbols-outlined" style="font-size: 1rem;">check_circle</span>
                                <p class="small fw-semibold mb-0">Activos en sistema</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Tarjeta 2: Órdenes de Compra --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Órdenes de Compra</p>
                                <span class="material-symbols-outlined text-success-custom">description</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalOrdenes }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <span class="material-symbols-outlined" style="font-size: 1rem;">receipt_long</span>
                                <p class="small fw-semibold mb-0">Emitidas históricamente</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 3: Evaluaciones Totales --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Evaluaciones Totales</p>
                                <span class="material-symbols-outlined text-primary">assessment</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalEvaluaciones }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <span class="material-symbols-outlined" style="font-size: 1rem;">history</span>
                                <p class="small fw-semibold mb-0">Formularios respondidos</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 4: Nota Promedio General --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Nota Promedio</p>
                                <span class="material-symbols-outlined text-warning-custom">star</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ number_format($promedioNotaGlobal, 1) }}</p>
                            <div class="d-flex text-warning-custom mb-0">
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">star_half</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECCIÓN DE RENDIMIENTO: Gráfico + Lista --}}
            <div class="row g-4">
                {{-- Lado Izquierdo: El Gráfico --}}
                <div class="col-12 col-lg-7">
                    <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary">bar_chart</span>
                        Comparativa de Puntajes
                    </h3>
                    <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                        @if(count($topProveedores) > 0)
                            <div style="position: relative; min-height: 300px; width: 100%;">
                                <canvas id="chartProveedores"></canvas>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <p class="text-muted small mb-0">No hay datos suficientes para generar el gráfico.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Lado Derecho: La Lista --}}
                <div class="col-12 col-lg-5">
                    <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary">leaderboard</span>
                        Top Proveedores
                    </h3>
                    <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex flex-column gap-3">
                            @forelse($topProveedores as $index => $prov)
                                <div class="d-flex align-items-center justify-content-between p-3 {{ $index === 0 ? 'bg-body-tertiary border-start border-primary border-4' : 'border border-light-subtle' }} rounded-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle {{ $index === 0 ? 'bg-primary text-white' : 'bg-secondary bg-opacity-10 text-secondary' }} d-flex align-items-center justify-content-center fw-bold small" style="width: 32px; height: 32px;">
                                            {{ $index + 1 }}
                                        </span>
                                        <div>
                                            <p class="text-dark fw-bold mb-0 lh-1">{{ $prov->razon_social }}</p>
                                            <p class="text-secondary small mb-0 mt-1">ID: #{{ $prov->id }}</p>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="{{ $index === 0 ? 'text-primary' : 'text-dark' }} fw-black mb-0 lh-1" style="font-weight: 900;">
                                            {{ number_format($prov->promedio_puntos, 1) }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <span class="material-symbols-outlined fs-1 text-muted opacity-50 mb-2">assignment_late</span>
                                    <p class="text-muted small mb-0">No hay evaluaciones registradas.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- Script para el gráfico --}}
    @if(count($topProveedores) > 0)
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('chartProveedores').getContext('2d');
            
            const nombres = {!! json_encode($topProveedores->pluck('razon_social')) !!};
            const puntajes = {!! json_encode($topProveedores->pluck('promedio_puntos')) !!};

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: nombres,
                    datasets: [{
                        label: 'Puntaje Promedio',
                        data: puntajes,
                        backgroundColor: 'rgba(13, 110, 253, 0.8)',
                        borderColor: 'rgb(13, 110, 253)',
                        borderWidth: 1,
                        borderRadius: 8,
                        barThickness: 35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100, 
                            grid: { color: 'rgba(0, 0, 0, 0.05)' }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
    @endif
@endsection