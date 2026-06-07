@extends('layouts.app')

@section('title', 'Gestión de Compras y Costos Integrada - Fundición Pacífico')

@section('content')

<div class="max-w-custom w-100 d-flex flex-column flex-lg-row gap-4 p-3 p-md-4 flex-grow-1">

    {{-- @include('partials.sidebar') --}}
    {{-- <x-sidebar /> --}}

    <main class="w-100 flex-grow-1 d-flex flex-column">
           
        <header class="mb-4 pb-2">
            <h1 class="text-main fs-1 fw-bold tracking-tight mb-1">Gestión de Compras y Costos</h1>
            <p class="text-muted-custom text-sm mb-0">Seguimiento financiero y operativo de adquisiciones en tiempo real.</p>
        </header>

        <section class="row row-cols-1 row-cols-md-3 g-3 mb-4 pb-2">
            <div class="col">
                <div class="card-custom p-4 h-100 d-flex flex-column gap-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="text-muted-custom text-sm fw-medium text-uppercase tracking-wider mb-0">Total Solicitudes</p>
                        <span class="material-symbols-outlined text-primary">analytics</span>
                    </div>
                    <p class="text-main fs-3 fw-bold tracking-tight mb-0">1,284</p>
                    <p class="text-sm fw-bold mb-0 d-flex align-items-center gap-1" style="color: #078838;">
                        <span class="material-symbols-outlined text-sm">trending_up</span>
                        +12% vs mes anterior
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="card-custom p-4 h-100 d-flex flex-column gap-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="text-muted-custom text-sm fw-medium text-uppercase tracking-wider mb-0">Órdenes Pendientes</p>
                        <span class="material-symbols-outlined text-warning">pending_actions</span>
                    </div>
                    <p class="text-main fs-3 fw-bold tracking-tight mb-0">45.2M VEF</p>
                    <p class="text-sm fw-bold mb-0 d-flex align-items-center gap-1" style="color: #e73908;">
                        <span class="material-symbols-outlined text-sm">trending_down</span>
                        -5% vs semana pasada
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="card-custom p-4 h-100 d-flex flex-column gap-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="text-muted-custom text-sm fw-medium text-uppercase tracking-wider mb-0">Pagos Realizados</p>
                        <span class="material-symbols-outlined text-success">check_circle</span>
                    </div>
                    <p class="text-main fs-3 fw-bold tracking-tight mb-0">128.5M VEF</p>
                    <p class="text-sm fw-bold mb-0 d-flex align-items-center gap-1" style="color: #078838;">
                        <span class="material-symbols-outlined text-sm">trending_up</span>
                        +8% acumulado anual
                    </p>
                </div>
            </div>
        </section>

        <section class="card-custom overflow-hidden mb-4">
            <div class="d-flex gap-4 px-4 border-bottom" style="border-color: var(--fp-border);">
                <button class="content-tab active">Registro de Operaciones</button>
                <button class="content-tab">Análisis de Gastos</button>
                <button class="content-tab">Conciliación Bancaria</button>
            </div>
            
            <div class="p-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-3">
                    <h4 class="text-main text-base fw-bold mb-0">Listado de Operaciones</h4>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 fw-bold text-xs border" style="border-color: var(--fp-border);">
                            <span class="material-symbols-outlined" style="font-size: 16px;">download</span> Exportar Excel
                        </button>
                        <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 fw-bold text-xs border" style="border-color: var(--fp-border);">
                            <span class="material-symbols-outlined" style="font-size: 16px;">print</span> Imprimir
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Proveedor</th>
                                <th>Tipo de Compra</th>
                                <th>Monto</th>
                                <th class="text-center">Estatus</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-sm fw-medium text-main">24 Oct, 2023</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold text-main">Aceros Continentales S.A.</span>
                                        <span class="text-xs text-muted-custom">RIF: J-30495812-0</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary rounded px-2 py-1 text-xs fw-bold">Materia Prima</span>
                                </td>
                                <td class="text-sm fw-bold text-main">12.500.000 VEF</td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 text-xxs fw-black text-uppercase">Pagado</span>
                                </td>
                                <td>
                                    <button class="btn btn-link p-0 text-muted-custom text-decoration-none hover-primary"><span class="material-symbols-outlined fs-5">more_vert</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-sm fw-medium text-main">22 Oct, 2023</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold text-main">Químicos del Caribe</span>
                                        <span class="text-xs text-muted-custom">RIF: J-29837421-5</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-purple-light text-purple rounded px-2 py-1 text-xs fw-bold">Insumos</span>
                                </td>
                                <td class="text-sm fw-bold text-main">4.200.000 VEF</td>
                                <td class="text-center">
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1 text-xxs fw-black text-uppercase">Facturado</span>
                                </td>
                                <td>
                                    <button class="btn btn-link p-0 text-muted-custom text-decoration-none hover-primary"><span class="material-symbols-outlined fs-5">more_vert</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-sm fw-medium text-main">20 Oct, 2023</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold text-main">Griferías H&M</span>
                                        <span class="text-xs text-muted-custom">RIF: J-31122345-1</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-cyan-light text-cyan rounded px-2 py-1 text-xs fw-bold">Componentes</span>
                                </td>
                                <td class="text-sm fw-bold text-main">8.900.000 VEF</td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 text-xxs fw-black text-uppercase">Enviado</span>
                                </td>
                                <td>
                                    <button class="btn btn-link p-0 text-muted-custom text-decoration-none hover-primary"><span class="material-symbols-outlined fs-5">more_vert</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-sm fw-medium text-main">18 Oct, 2023</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold text-main">Transporte Veloz</span>
                                        <span class="text-xs text-muted-custom">RIF: J-10293847-0</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-orange-light text-orange rounded px-2 py-1 text-xs fw-bold">Servicios</span>
                                </td>
                                <td class="text-sm fw-bold text-main">1.800.000 VEF</td>
                                <td class="text-center">
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 text-xxs fw-black text-uppercase">Pendiente</span>
                                </td>
                                <td>
                                    <button class="btn btn-link p-0 text-muted-custom text-decoration-none hover-primary"><span class="material-symbols-outlined fs-5">more_vert</span></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3" style="border-color: var(--fp-bg-element) !important;">
                    <p class="text-xs text-muted-custom mb-0">Mostrando 1 a 4 de 1,284 resultados</p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center p-1" style="border-color: var(--fp-border);">
                            <span class="material-symbols-outlined" style="font-size: 16px;">chevron_left</span>
                        </button>
                        <button class="btn btn-sm btn-primary fw-bold text-xs" style="width: 32px; height: 32px;">1</button>
                        <button class="btn btn-sm btn-outline-secondary fw-bold text-xs" style="width: 32px; height: 32px; border-color: var(--fp-border);">2</button>
                        <button class="btn btn-sm btn-outline-secondary fw-bold text-xs" style="width: 32px; height: 32px; border-color: var(--fp-border);">3</button>
                        <button class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center p-1" style="border-color: var(--fp-border);">
                            <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="row row-cols-1 row-cols-lg-2 g-4">
            <div class="col">
                <div class="card-custom p-4 h-100">
                    <h4 class="text-main text-base fw-bold mb-4">Tendencia de Gastos Mensual</h4>
                    <div class="d-flex align-items-end justify-content-between gap-2 px-2" style="height: 256px;">
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 128px;">
                                <div class="chart-bar-fill" style="height: 80px;"></div>
                            </div>
                            <span class="text-xxs fw-bold text-muted-custom">MAY</span>
                        </div>
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 160px;">
                                <div class="chart-bar-fill" style="height: 128px;"></div>
                            </div>
                            <span class="text-xxs fw-bold text-muted-custom">JUN</span>
                        </div>
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 192px;">
                                <div class="chart-bar-fill" style="height: 152px;"></div>
                            </div>
                            <span class="text-xxs fw-bold text-muted-custom">JUL</span>
                        </div>
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 144px;">
                                <div class="chart-bar-fill" style="height: 96px;"></div>
                            </div>
                            <span class="text-xxs fw-bold text-muted-custom">AGO</span>
                        </div>
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 224px;">
                                <div class="chart-bar-fill" style="height: 192px;"></div>
                            </div>
                            <span class="text-xxs fw-bold text-muted-custom">SEP</span>
                        </div>
                        <div class="chart-bar-container">
                            <div class="chart-bar-bg" style="height: 256px;">
                                <div class="chart-bar-fill" style="height: 216px;"></div>
                            </div>
                            <span class="text-xxs fw-black text-primary">OCT</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col">
                <div class="card-custom p-4 h-100">
                    <h4 class="text-main text-base fw-bold mb-4">Distribución por Categoría</h4>
                    <div class="d-flex flex-column gap-4 mt-2">
                        <div>
                            <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                                <span class="text-main">Materia Prima</span>
                                <span class="text-primary">65%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-primary" style="width: 65%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                                <span class="text-main">Insumos Industriales</span>
                                <span class="text-muted-custom">18%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-secondary" style="width: 18%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                                <span class="text-main">Servicios y Logística</span>
                                <span class="text-warning">12%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-warning" style="width: 12%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between text-xs fw-bold mb-2">
                                <span class="text-main">Otros</span>
                                <span class="text-success">5%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-success" style="width: 5%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

@endsection