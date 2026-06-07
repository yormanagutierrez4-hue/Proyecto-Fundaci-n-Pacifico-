@extends('layouts.app')

@section('title', 'Inicio - Fundición Pacífico')

@section('main_classes', 'p-0')

@section('content')
<style>
    /* 1. HERO SECTION */
    .hero-section { 
        position: relative; 
        width: 100%;
        /* Ocupa el alto de la pantalla menos los 80px de tu header */
        height: calc(80vh - 80px); 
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
        background-color: rgba(16, 25, 34, 0.7); 
        z-index: 2; 
    }
    
    .hero-content { 
        position: relative; 
        z-index: 3; 
    }

    /* 2. CONTENEDOR DEL DASHBOARD */
    .dashboard-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 3rem 1.5rem;
    }

    /* 3. UTILIDADES EXTRA */
    .text-xs { font-size: 0.75rem; }
    .letter-spacing-1 { letter-spacing: 0.05em; }
    .border-l-4 { border-left: 4px solid !important; }
</style>

<section class="hero-section">
    <img alt="Industrial Foundry" class="hero-bg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuClatDc3NaXckB1XD8J0rKyC2t3sT0QV1UdrEdiXKUDjclZj-3NHjwCEuiHkidT-pzsXKTDOoG7-eqQa2TVwOjB-ypOVuPIN3O2yq5eDvYAMUlgbId-rZ29PK5e6q9vJ-Di4d7GtI0M3fbLOvA-ilIx2Kvb4mXUK7R8r1N5SKWyNYhwXoLDAVkL7SOKgNPS9QS9W1C5pVzqEmQcxiFRwLNOhFE2N4bD3P9m_DRQhq6caF3etuX4SczS1DO-Acvhu5x24LkAQOHkxCSL"/>
    <div class="hero-overlay"></div>
    
    <div class="hero-content container-fluid px-4 px-lg-5">
        <div style="max-width: 900px; margin: 0 auto;">
            <h1 class="display-5 fw-bold text-white mb-3 lh-sm">Bienvenido al Sistema de Gestión de Fundición Pacífico</h1>
            <p class="fs-5 text-light fw-medium mb-4" style="max-width: 600px;">Optimizando el control de calidad y la gestión estratégica de proveedores para la excelencia en grifería industrial.</p>
            <div class="d-flex gap-3 mt-4">
                <button class="btn btn-primary px-4 py-2 fw-bold shadow">Comenzar Gestión</button>
                <button class="btn btn-outline-light px-4 py-2 fw-bold border-2" style="backdrop-filter: blur(4px);">Ver Manual</button>
            </div>
        </div>
    </div>
</section>

<div class="dashboard-container d-flex flex-column gap-5 w-100">
        
    <section>
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="material-symbols-outlined text-dark">notification_important</span>
            <h2 class="fs-5 fw-bold text-dark text-uppercase m-0">Alertas del Día</h2>
        </div>
                
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-danger-subtle border-l-4 border-danger shadow-sm h-100">
                    <span class="material-symbols-outlined text-danger mt-1">error</span>
                    <div>
                        <span class="text-xs fw-bold text-danger text-uppercase">Urgente</span>
                        <h6 class="fw-bold text-dark mt-1 mb-1">Orden #123 por vencer</h6>
                        <p class="text-xs text-secondary mb-0">Vencimiento hoy 5:00 PM. Requiere aprobación inmediata.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-warning-subtle border-l-4 border-warning shadow-sm h-100">
                    <span class="material-symbols-outlined text-warning mt-1">warning</span>
                    <div>
                        <span class="text-xs fw-bold text-warning text-uppercase" style="color: #995c00 !important;">Advertencia</span>
                        <h6 class="fw-bold text-dark mt-1 mb-1">Existencias de bronce bajo</h6>
                        <p class="text-xs text-secondary mb-0">Menos del 15% de Aleación 360 en almacén central.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-info-subtle border-l-4 border-primary shadow-sm h-100">
                    <span class="material-symbols-outlined text-primary mt-1">info</span>
                    <div>
                        <span class="text-xs fw-bold text-primary text-uppercase">Información</span>
                        <h6 class="fw-bold text-dark mt-1 mb-1">Nuevas Auditorías</h6>
                        <p class="text-xs text-secondary mb-0">3 proveedores nuevos pendientes por evaluación.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="fs-5 fw-bold text-dark text-uppercase m-0">Resumen Operativo</h2>
            <span class="text-xs fw-bold text-secondary">Última actualización: Hace 5 min</span>
        </div>
        
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-primary-subtle text-primary rounded p-2 d-flex">
                            <span class="material-symbols-outlined">group</span>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">+2 este mes</span>
                    </div>
                    <div>
                        <p class="text-secondary text-sm fw-medium mb-1">Total de Proveedores</p>
                        <h3 class="fs-2 fw-bold text-dark m-0">128</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-warning-subtle text-warning rounded p-2 d-flex">
                            <span class="material-symbols-outlined" style="color: #cc7a00;">pending_actions</span>
                        </div>
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1">Prioridad Alta</span>
                    </div>
                    <div>
                        <p class="text-secondary text-sm fw-medium mb-1">Evaluaciones Pendientes</p>
                        <h3 class="fs-2 fw-bold text-dark m-0">14</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-info-subtle text-primary rounded p-2 d-flex">
                            <span class="material-symbols-outlined">shopping_cart</span>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">En curso</span>
                    </div>
                    <div>
                        <p class="text-secondary text-sm fw-medium mb-1">Compras del Mes</p>
                        <h3 class="fs-2 fw-bold text-dark m-0">$452.8k</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-success-subtle text-success rounded p-2 d-flex">
                            <span class="material-symbols-outlined">inventory_2</span>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Óptimo</span>
                    </div>
                    <div>
                        <p class="text-secondary text-sm fw-medium mb-1">Rendimiento Inventario</p>
                        <h3 class="fs-2 fw-bold text-dark m-0">94.2%</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <section class="col-lg-12">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="fs-5 fw-bold text-dark m-0">Últimos Movimientos de Insumos</h2>
                <button class="btn btn-link text-primary text-decoration-none fw-bold p-0 text-sm">Ver todo</button>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-secondary text-xs text-uppercase letter-spacing-1">
                                <th class="px-4 py-3 border-0">Insumo</th>
                                <th class="px-4 py-3 border-0">Cantidad</th>
                                <th class="px-4 py-3 border-0">Proveedor</th>
                                <th class="px-4 py-3 border-0">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <tr>
                                <td class="px-4 py-3 fw-semibold text-dark border-light">Válvula Esférica 1/2"</td>
                                <td class="px-4 py-3 text-secondary border-light">500 uds</td>
                                <td class="px-4 py-3 text-secondary border-light">Metales Andinos S.A.</td>
                                <td class="px-4 py-3 border-light">
                                    <span class="badge bg-success-subtle text-success text-uppercase text-xs px-2 py-1 rounded-pill">Recibido</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 fw-semibold text-dark border-light">Lingote de Bronce C83600</td>
                                <td class="px-4 py-3 text-secondary border-light">2.5 Ton</td>
                                <td class="px-4 py-3 text-secondary border-light">Fundiciones Unidas</td>
                                <td class="px-4 py-3 border-light">
                                    <span class="badge bg-primary-subtle text-primary text-uppercase text-xs px-2 py-1 rounded-pill">En Tránsito</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 fw-semibold text-dark border-0">Empaques de Neopreno</td>
                                <td class="px-4 py-3 text-secondary border-0">1,200 uds</td>
                                <td class="px-4 py-3 text-secondary border-0">Cauchos del Pacífico</td>
                                <td class="px-4 py-3 border-0">
                                    <span class="badge bg-secondary-subtle text-secondary text-uppercase text-xs px-2 py-1 rounded-pill">Completado</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        
    </div>

</div>
@endsection