@extends('layouts.app')

@section('title', 'Estadísticas de Compras y Costos - Fundición Pacífico')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    :root {
        --fp-primary: #137fec;
        --fp-primary-hover: #0f68c4;
        --fp-bg-body: #f4f6f8;
        --fp-text-main: #0f172a;
        --fp-text-muted: #64748b;
        --fp-border: #e2e8f0;
        --fp-input-bg: #f8fafc;
        --fp-card-bg: #ffffff;
        
        /* Colores de acento */
        --fp-accent-orange: #f97316;
        --fp-accent-green: #10b981;
        --fp-accent-red: #ef4444;
    }

    body {
        background-color: var(--fp-bg-body);
        font-family: 'Inter', sans-serif;
        color: var(--fp-text-main);
    }

    /* Reset Laravel padding */
    main.py-4 { padding: 0 !important; }

    /* Utilidades de texto */
    .text-main { color: var(--fp-text-main) !important; }
    .text-muted-custom { color: var(--fp-text-muted) !important; }
    .fw-black { font-weight: 900 !important; }
    .text-xxs { font-size: 0.7rem !important; }
    .tracking-wider { letter-spacing: 0.05em; }

    /* --- ESTILO PLANO FUNDICIÓN PACÍFICO --- */
    .fp-card {
        background-color: var(--fp-card-bg);
        border: 1px solid var(--fp-border);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    /* Badges Flat */
    .fp-badge {
        padding: 0.35rem 0.6rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .fp-badge-success { background-color: #dcfce7; color: #166534; }
    .fp-badge-danger { background-color: #fee2e2; color: #991b1b; }

    /* Gráfico de Barras CSS */
    .bar-chart-container {
        border-color: var(--fp-border) !important;
    }
    .bar-column { width: 100%; }
    .bar-fill {
        transition: height 0.3s ease-in-out;
        border-radius: 6px 6px 0 0; /* Bordes redondeados solo arriba */
    }
    .bar-dot {
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        background-color: rgba(255, 255, 255, 0.8);
        border-radius: 50%;
    }

    /* Barras de Progreso Flat */
    .progress-flat {
        background-color: var(--fp-border);
        border-radius: 999px;
        overflow: hidden;
    }

    /* Ajustes de Tabla */
    .fp-table th {
        background-color: var(--fp-input-bg);
        color: var(--fp-text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.75rem;
        border-bottom: 1px solid var(--fp-border);
        padding: 1rem 1.25rem;
    }
    .fp-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--fp-border);
        vertical-align: middle;
    }
    .fp-table tr:last-child td { border-bottom: none; }
    .fp-table tbody tr:hover { background-color: var(--fp-input-bg); transition: background-color 0.2s; }

    /* Contenedor de iconos en la tabla */
    .icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(19, 127, 236, 0.1);
        color: var(--fp-primary);
    }

    .material-symbols-outlined {
        font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        line-height: 1;
    }
</style>

<div class="container-fluid mx-auto py-5 px-4" style="max-width: 1400px;">
    
    <div class="mb-5">
        <h1 class="fw-black text-main mb-1" style="font-size: 2.2rem; letter-spacing: -0.04em;">Estadísticas de Compras</h1>
        <p class="text-muted-custom fw-medium">Estadísticas de costos y tendencias de materias primas.</p>
    </div>

    <section class="mb-4">
        <h3 class="text-main h5 fw-bold mb-3">Análisis de Gastos</h3>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="fp-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted-custom text-xs fw-bold text-uppercase tracking-wider mb-2">Gasto Mensual Total</p>
                        <p class="text-main fs-2 fw-black lh-sm mb-0">$125.400,00</p>
                    </div>
                    <div class="mt-4 d-flex align-items-center gap-2">
                        <span class="fp-badge fp-badge-success">
                            <span class="material-symbols-outlined text-sm">trending_up</span> 5.2%
                        </span>
                        <span class="text-muted-custom text-xs fw-medium">vs. mes anterior</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="fp-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted-custom text-xs fw-bold text-uppercase tracking-wider mb-2">Costo Prom. (Válvulas)</p>
                        <p class="text-main fs-2 fw-black lh-sm mb-0">$12,45</p>
                    </div>
                    <div class="mt-4 d-flex align-items-center gap-2">
                        <span class="fp-badge fp-badge-danger">
                            <span class="material-symbols-outlined text-sm">trending_down</span> 2.1%
                        </span>
                        <span class="text-muted-custom text-xs fw-medium">Ahorro en optimización</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="fp-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted-custom text-xs fw-bold text-uppercase tracking-wider mb-2">Total Impuestos (IVA)</p>
                        <p class="text-main fs-2 fw-black lh-sm mb-0">$20.064,00</p>
                    </div>
                    <div class="mt-4 d-flex align-items-center gap-2">
                        <span class="fp-badge fp-badge-success">
                            <span class="material-symbols-outlined text-sm">trending_up</span> 4.8%
                        </span>
                        <span class="text-muted-custom text-xs fw-medium">Proporcional al volumen</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="fp-card p-4 h-100 d-flex flex-column">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                    <div>
                        <h3 class="text-main h5 fw-bold mb-1">Tendencias de Materias Primas</h3>
                        <p class="text-sm text-muted-custom fw-medium mb-0">Fluctuación de precios (12 meses)</p>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="d-flex align-items-center gap-2 text-xs fw-bold text-main">
                            <div class="rounded-circle bg-primary" style="width: 10px; height: 10px;"></div> Latón
                        </span>
                        <span class="d-flex align-items-center gap-2 text-xs fw-bold text-main">
                            <div class="rounded-circle" style="width: 10px; height: 10px; background-color: var(--fp-accent-orange);"></div> Zinc
                        </span>
                    </div>
                </div>
                
                <div class="bar-chart-container w-100 position-relative border-start border-bottom mt-auto" style="min-height: 250px;">
                    <div class="position-absolute bottom-0 start-0 w-100 h-100 d-flex align-items-end justify-content-around px-2 pt-3">
                        
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill bg-primary position-relative" style="height: 128px; width: 34px;">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold" style="font-size: 11px;">ENE</span>
                        </div>
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill bg-primary position-relative" style="height: 160px; width: 34px;">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold" style="font-size: 11px;">FEB</span>
                        </div>
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill bg-primary position-relative" style="height: 192px; width: 34px;">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold" style="font-size: 11px;">MAR</span>
                        </div>
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill bg-primary position-relative" style="height: 144px; width: 34px;">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold" style="font-size: 11px;">ABR</span>
                        </div>
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill position-relative" style="height: 208px; width: 34px; background-color: var(--fp-accent-orange);">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold text-main" style="font-size: 11px;">MAY</span>
                        </div>
                        <div class="bar-column d-flex flex-column align-items-center">
                            <div class="bar-fill bg-primary position-relative" style="height: 176px; width: 34px;">
                                <div class="bar-dot"></div>
                            </div>
                            <span class="text-muted-custom mt-2 fw-bold" style="font-size: 11px;">JUN</span>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="fp-card p-4 h-100 d-flex flex-column">
                <h3 class="text-main h5 fw-bold mb-1">Precio Actual vs Presupuesto</h3>
                <p class="text-sm text-muted-custom fw-medium mb-4">Variación porcentual por categoría</p>
                
                <div class="d-flex flex-column justify-content-center flex-grow-1 gap-4">
                    <div>
                        <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                            <span class="text-main">Cuerpos Cromados</span>
                            <span style="color: var(--fp-accent-green);">-3.4% Bajo Ppto</span>
                        </div>
                        <div class="progress-flat" style="height: 10px;">
                            <div class="bg-primary h-100" style="width: 85%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                            <span class="text-main">Válvulas de Cierre</span>
                            <span style="color: var(--fp-accent-orange);">+1.2% Sobre Ppto</span>
                        </div>
                        <div class="progress-flat" style="height: 10px;">
                            <div class="h-100" style="background-color: var(--fp-accent-orange); width: 92%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                            <span class="text-main">Monomandos Cocina</span>
                            <span style="color: var(--fp-accent-green);">-0.8% En Meta</span>
                        </div>
                        <div class="progress-flat" style="height: 10px;">
                            <div class="bg-primary h-100" style="width: 90%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                            <span class="text-main">Repuestos Menores</span>
                            <span class="text-muted-custom">Optimizado</span>
                        </div>
                        <div class="progress-flat" style="height: 10px;">
                            <div class="bg-primary h-100" style="width: 70%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="fp-card p-0 overflow-hidden border-0">
            <div class="px-4 py-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom" style="border-color: var(--fp-border) !important;">
                <h3 class="text-main h5 fw-bold mb-0">Componentes con Mayor Impacto</h3>
                <button class="btn btn-link text-primary text-sm fw-bold p-0 text-decoration-none">Ver todo el inventario</button>
            </div>
            
            <div class="table-responsive">
                <table class="table fp-table align-middle mb-0 border-0">
                    <thead>
                        <tr>
                            <th class="border-0">SKU / Componente</th>
                            <th class="border-0">Proveedor Principal</th>
                            <th class="border-0">Costo Unit.</th>
                            <th class="border-0">Volumen Mensual</th>
                            <th class="border-0 text-end">Impacto Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon-box">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">precision_manufacturing</span>
                                    </div>
                                    <div>
                                        <p class="text-sm fw-bold text-main mb-0">Cuerpo Latón Extruido</p>
                                        <p class="text-muted-custom mb-0" style="font-size: 12px;">SKU: FP-992-B</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm fw-medium text-main">Metales Andinos S.A.</td>
                            <td class="text-sm fw-medium text-main">$42.50</td>
                            <td class="text-sm fw-medium text-main">1,200 uds</td>
                            <td class="text-sm fw-black text-primary text-end">$51,000.00</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon-box">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">settings_input_component</span>
                                    </div>
                                    <div>
                                        <p class="text-sm fw-bold text-main mb-0">Cartucho Cerámico 35mm</p>
                                        <p class="text-muted-custom mb-0" style="font-size: 12px;">SKU: FP-CC35</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm fw-medium text-main">Sedal Spain Ltd.</td>
                            <td class="text-sm fw-medium text-main">$8.20</td>
                            <td class="text-sm fw-medium text-main">3,500 uds</td>
                            <td class="text-sm fw-black text-primary text-end">$28,700.00</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon-box">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">water_drop</span>
                                    </div>
                                    <div>
                                        <p class="text-sm fw-bold text-main mb-0">Aireador Anti-calcáreo</p>
                                        <p class="text-muted-custom mb-0" style="font-size: 12px;">SKU: FP-AIR-H</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm fw-medium text-main">Neoperl Group</td>
                            <td class="text-sm fw-medium text-main">$2.15</td>
                            <td class="text-sm fw-medium text-main">5,000 uds</td>
                            <td class="text-sm fw-black text-primary text-end">$10,750.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

@endsection