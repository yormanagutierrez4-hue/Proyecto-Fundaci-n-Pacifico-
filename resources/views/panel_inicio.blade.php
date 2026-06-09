@extends('layouts.app')

@section('title', 'Inicio - Fundición Pacífico')

@section('main_classes', 'p-0')

@section('content')
    {{-- Cargamos Chart.js para las estadísticas --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* 1. HERO SECTION */
        .hero-section { 
            position: relative; 
            width: 100%;
            height: 35vh; 
            display: flex; 
            align-items: center; 
            overflow: hidden; 
        }
        
        .hero-bg { 
            position: absolute; 
            top: 0; left: 0; 
            width: 100%; height: 100%; 
            object-fit: cover; 
            z-index: 1; 
        }
        
        .hero-overlay { 
            position: absolute; 
            top: 0; left: 0; 
            width: 100%; height: 100%; 
            background-color: rgba(16, 25, 34, 0.75); 
            z-index: 2; 
        }
        
        .hero-content { 
            position: relative; 
            z-index: 3; 
        }

        /* 2. CONTENEDOR PRINCIPAL */
        .dashboard-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* 3. UTILIDADES */
        .border-custom { border: 1px solid #e2e8f0 !important; }
        .text-main { color: #1e293b !important; }
        .text-muted-custom { color: #64748b !important; }
        .text-xs { font-size: 0.75rem; }
        .letter-spacing-1 { letter-spacing: 0.05em; }
        .border-l-4 { border-left: 4px solid !important; }
    </style>

    {{-- Encabezado de Bienvenida --}}
    <section class="hero-section">
        <img alt="Industrial Foundry" class="hero-bg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuClatDc3NaXckB1XD8J0rKyC2t3sT0QV1UdrEdiXKUDjclZj-3NHjwCEuiHkidT-pzsXKTDOoG7-eqQa2TVwOjB-ypOVuPIN3O2yq5eDvYAMUlgbId-rZ29PK5e6q9vJ-Di4d7GtI0M3fbLOvA-ilIx2Kvb4mXUK7R8r1N5SKWyNYhwXoLDAVkL7SOKgNPS9QS9W1C5pVzqEmQcxiFRwLNOhFE2N4bD3P9m_DRQhq6caF3etuX4SczS1DO-Acvhu5x24LkAQOHkxCSL"/>
        <div class="hero-overlay"></div>
        
        <div class="hero-content container-fluid px-4 px-lg-5">
            <div style="max-width: 900px; margin: 0 auto;">
                <h1 class="display-5 fw-bold text-white mb-2 lh-sm">Sistema de Gestión Integrado</h1>
                <p class="fs-5 text-light opacity-75 fw-medium mb-0" style="max-width: 600px;">Fundición Pacífico: Control de calidad y análisis estratégico de proveedores.</p>
            </div>
        </div>
    </section>

    <div class="dashboard-container d-flex flex-column gap-5 w-100">
            
        {{-- Letrero de Sesión Activa --}}
        <div class="alert alert-primary shadow-sm border-0 border-l-4 border-primary m-0 py-3">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-5">account_circle</span>
                <span>Sesión activa: <strong>{{ Auth::user()->nombres_empleado }} {{ Auth::user()->apellidos_empleado }}</strong></span>
            </div>
        </div>

        {{-- SECCIÓN 1: MÉTRICAS --}}
        <section>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="fs-6 fw-bold text-dark text-uppercase m-0 tracking-wider">Métricas del Sistema</h2>
            </div>
            
            <div class="row g-3">
                {{-- Tarjeta 1: Total de Proveedores --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Proveedores</p>
                            <span class="material-symbols-outlined text-primary">storefront</span>
                        </div>
                        <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalProveedores }}</p>
                        <div class="d-flex align-items-center gap-1 text-success">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">check_circle</span>
                            <p class="small fw-semibold mb-0 text-xs">Activos en plataforma</p>
                        </div>
                    </div>
                </div>
                
                {{-- Tarjeta 2: Órdenes de Compra --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Órdenes de Compra</p>
                            <span class="material-symbols-outlined text-success">description</span>
                        </div>
                        <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalOrdenes }}</p>
                        <div class="d-flex align-items-center gap-1 text-muted-custom">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">receipt_long</span>
                            <p class="small fw-semibold mb-0 text-xs">Historial registrado</p>
                        </div>
                    </div>
                </div>

                {{-- Tarjeta 3: Evaluaciones Totales --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Evaluaciones</p>
                            <span class="material-symbols-outlined text-info">assessment</span>
                        </div>
                        <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ $totalEvaluaciones }}</p>
                        <div class="d-flex align-items-center gap-1 text-muted-custom">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">history</span>
                            <p class="small fw-semibold mb-0 text-xs">Formularios evaluados</p>
                        </div>
                    </div>
                </div>

                {{-- Tarjeta 4: Nota Promedio General --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="text-muted-custom small fw-medium mb-0 text-uppercase tracking-wider">Nota Promedio</p>
                            <span class="material-symbols-outlined text-warning">star</span>
                        </div>
                        <p class="text-main fs-2 fw-bold lh-sm mb-2">{{ number_format($promedioNotaGlobal, 1) }}</p>
                        <div class="d-flex text-warning mb-0">
                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">star</span>
                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">star_half</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 2: RENDIMIENTO Y TOP PROVEEDORES --}}
        <div class="row g-4">
            {{-- Gráfico --}}
            <div class="col-12 col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-primary">bar_chart</span>
                    <h3 class="fs-6 fw-bold text-dark text-uppercase m-0 tracking-wider">Comparativa de Puntajes</h3>
                </div>
                <div class="card border-0 rounded-4 shadow-sm p-4" style="min-height: 360px;">
                    @if(count($topProveedores) > 0)
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="chartProveedores"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted small mb-0">No hay datos suficientes para generar la comparativa gráfica.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tabla/Ranking --}}
            <div class="col-12 col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-primary">leaderboard</span>
                    <h3 class="fs-6 fw-bold text-dark text-uppercase m-0 tracking-wider">Top Proveedores</h3>
                </div>
                <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                    <div class="d-flex flex-column gap-3">
                        @forelse($topProveedores as $index => $prov)
                            <div class="d-flex align-items-center justify-content-between p-3 {{ $index === 0 ? 'bg-body-tertiary border-start border-primary border-4' : 'border border-light-subtle' }} rounded-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="rounded-circle {{ $index === 0 ? 'bg-primary text-white' : 'bg-secondary bg-opacity-10 text-secondary' }} d-flex align-items-center justify-content-center fw-bold small" style="width: 32px; height: 32px;">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <p class="text-dark fw-bold mb-0 lh-1 small">{{ $prov->razon_social }}</p>
                                        <p class="text-secondary mb-0 mt-1" style="font-size: 0.7rem;">ID: #{{ $prov->id }}</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="{{ $index === 0 ? 'text-primary' : 'text-dark' }} fw-bold mb-0 lh-1">
                                        {{ number_format($prov->promedio_puntos, 1) }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <span class="material-symbols-outlined fs-2 text-muted opacity-50 mb-2">assignment_late</span>
                                <p class="text-muted small mb-0">Sin evaluaciones registradas.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3: MOVIMIENTOS RECIENTES --}}
        <section>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-dark">description</span>
                    <h2 class="fs-6 fw-bold text-dark text-uppercase m-0 tracking-wider">Últimas Órdenes de Compra</h2>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-secondary text-xs text-uppercase letter-spacing-1">
                                <th class="px-4 py-3 border-0">Nro. de Orden</th>
                                <th class="px-4 py-3 border-0">Proveedor Relacionado</th>
                                <th class="px-4 py-3 border-0">Mes de Emisión</th>
                                <th class="px-4 py-3 border-0">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0 text-sm">
                            @forelse($ultimosMovimientos as $movimiento)
                                <tr>
                                    {{-- Código de la orden real --}}
                                    <td class="px-4 py-3 fw-bold text-primary border-light">
                                        {{ $movimiento->codigo_orden ?? 'OC-'.$movimiento->id }}
                                    </td>
                                    {{-- Razón social mapeada por el JOIN directo --}}
                                    <td class="px-4 py-3 text-dark border-light fw-medium">
                                        {{ $movimiento->razon_social }}
                                    </td>
                                    {{-- Mes de emisión --}}
                                    <td class="px-4 py-3 text-secondary border-light">
                                        @php
                                            $nombresMeses = [1=>'Enero', 2=>'Febrero', 3=>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio', 7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre'];
                                            $mesInt = (int)($movimiento->mes_emision ?? 0);
                                        @endphp
                                        {{ $nombresMeses[$mesInt] ?? 'No asignado' }}
                                    </td>
                                    {{-- Etiqueta dinámica simple --}}
                                    <td class="px-4 py-3 border-light">
                                        <span class="badge bg-success-subtle text-success text-uppercase text-xs px-2 py-1 rounded-pill">
                                            Procesada
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted border-0">No hay órdenes de compra recientes registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>

    {{-- Script del gráfico --}}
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
                        backgroundColor: 'rgba(13, 110, 253, 0.85)',
                        borderColor: 'rgb(13, 110, 253)',
                        borderWidth: 1,
                        borderRadius: 6,
                        barThickness: 30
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
                            grid: { color: 'rgba(0, 0, 0, 0.04)' }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
    @endif
@endsection