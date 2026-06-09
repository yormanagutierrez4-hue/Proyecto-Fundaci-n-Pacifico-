@extends('layouts.app')

@section('title', 'Estadísticas de Compras - Fundición Pacífico')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .border-custom { border: 1px solid #e2e8f0 !important; }
        .text-main { color: #1e293b !important; }
        .text-muted-custom { color: #64748b !important; }
        .text-success-custom { color: #16a34a !important; }
        .text-primary-custom { color: #137fec !important; }
        .tracking-wider { letter-spacing: 0.05em; }
        
        /* Ajustes de Tabla */
        .fp-table th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
        }
        .fp-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .fp-table tr:last-child td { border-bottom: none; }
    </style>

    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-5" style="max-width: 1200px;">
            
            {{-- Encabezado --}}
            <div>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
                    <div class="d-flex flex-column gap-2">
                        <h1 class="fw-black mb-0 text-dark" style="font-weight: 900; letter-spacing: -0.033em;">Estadísticas de Compras</h1>
                        <p class="text-secondary fs-5 mb-0">Resumen financiero e histórico de órdenes de compra emitidas.</p>
                    </div>
                </div>
            </div>

            {{-- Fichas de Métricas --}}
            <div>
                <div class="row g-3">
                    {{-- Tarjeta 1: Órdenes de Compra --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Órdenes Totales</p>
                                <span class="material-symbols-outlined text-primary-custom">receipt_long</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalOrdenes }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <p class="small fw-semibold mb-0">Documentos emitidos</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Tarjeta 2: Volumen de Insumos --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Piezas Solicitadas</p>
                                <span class="material-symbols-outlined text-success-custom">precision_manufacturing</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ number_format($totalPiezas, 0, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <p class="small fw-semibold mb-0">Volumen en inventario</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 3: Costo Promedio --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Costo Promedio</p>
                                <span class="material-symbols-outlined text-primary-custom">request_quote</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">${{ number_format($costoPromedio, 2, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <p class="small fw-semibold mb-0">Gasto medio por orden</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta 4: Gasto Total Histórico --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100 border-start border-primary border-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Inversión Total</p>
                                <span class="material-symbols-outlined text-success-custom">payments</span>
                            </div>
                            <p class="text-main fs-2 fw-bold lh-sm mb-2">${{ number_format($gastoTotal, 2, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-1 text-muted-custom">
                                <p class="small fw-semibold mb-0">Acumulado histórico</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECCIÓN: Gráfico de Gasto y Tabla de Materiales --}}
            <div class="row g-4">
                
                {{-- Gráfico Mensual --}}
                <div class="col-12 col-xl-5">
                    <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-custom">bar_chart</span>
                        Gasto por Mes
                    </h3>
                    <div class="card border-custom rounded-4 shadow-sm p-4 h-100">
                        @if(count($meses) > 0)
                            <div style="position: relative; min-height: 300px; width: 100%;">
                                <canvas id="chartGastos"></canvas>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <span class="material-symbols-outlined fs-1 text-muted opacity-50 mb-2">monitoring</span>
                                <p class="text-muted small mb-0">No hay registros mensuales suficientes.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tabla de Materiales TOP --}}
                <div class="col-12 col-xl-7">
                    <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-custom">inventory_2</span>
                        Materiales de Mayor Impacto
                    </h3>
                    <div class="card border-custom rounded-4 shadow-sm overflow-hidden h-100">
                        <div class="table-responsive h-100">
                            <table class="table fp-table align-middle mb-0 border-0 h-100">
                                <thead>
                                    <tr>
                                        <th class="border-0">Material / Marca</th>
                                        <th class="border-0 text-center">Volumen Adquirido</th>
                                        <th class="border-0 text-end">Gasto Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topMateriales as $material)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-sm text-main">{{ $material->nombre_material }}</span>
                                                <span class="text-muted-custom" style="font-size: 11px;">Marca: {{ $material->marca ?? 'N/A' }} | ID: #{{ $material->id }}</span>
                                            </div>
                                        </td>
                                        <td class="text-sm fw-medium text-main text-center">
                                            {{ number_format($material->volumen_total, 0, ',', '.') }}
                                        </td>
                                        <td class="text-sm fw-black text-primary-custom text-end">
                                            ${{ number_format($material->gasto_total, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <div class="text-muted-custom">
                                                <span class="material-symbols-outlined fs-2 mb-2">layers_clear</span>
                                                <p class="mb-0 text-sm">No hay detalles de órdenes registrados todavía.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    {{-- Inicialización del Gráfico --}}
    @if(count($meses) > 0)
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('chartGastos').getContext('2d');
            
            const etiquetas = {!! json_encode($meses) !!};
            const datos = {!! json_encode($totalesMeses) !!};

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: etiquetas,
                    datasets: [{
                        label: 'Gasto Total ($)',
                        data: datos,
                        backgroundColor: 'rgba(19, 127, 236, 0.85)',
                        borderColor: 'rgb(19, 127, 236)',
                        borderWidth: 1,
                        borderRadius: 6,
                        barThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return '$' + value; }
                            },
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