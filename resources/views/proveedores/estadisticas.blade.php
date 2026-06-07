@extends('layouts.app')

@section('title', 'Análisis de Desempeño - Fundición Pacífico')

@section('content')
    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-5" style="max-width: 1200px;">
            
            <div>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
                    <div class="d-flex flex-column gap-2">
                        <h1 class="fw-black mb-0 text-dark" style="font-weight: 900; letter-spacing: -0.033em;">Análisis de Desempeño</h1>
                        <p class="text-secondary fs-5 mb-0">Monitoreo simplificado de KPIs y métricas de proveedores clave.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-light bg-white border border-light-subtle text-dark fw-bold small d-flex align-items-center gap-2 px-3 py-2 shadow-sm rounded-3">
                            <span class="material-symbols-outlined fs-5">calendar_month</span>
                            Últimos 6 meses
                        </button>
                        <button class="btn btn-primary fw-bold small d-flex align-items-center gap-2 px-3 py-2 shadow-sm rounded-3">
                            <span class="material-symbols-outlined fs-5">download</span>
                            Exportar
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">analytics</span>
                    Métricas Clave
                </h3>
                
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="small fw-bold text-secondary text-uppercase mb-0">Eficiencia de Componentes</p>
                                <span class="material-symbols-outlined text-primary opacity-50">hardware</span>
                            </div>
                            <p class="fs-2 fw-black text-dark lh-1 mb-2" style="font-weight: 900;">94.2%</p>
                            <div class="d-flex align-items-center gap-1 mt-auto">
                                <span class="material-symbols-outlined text-success fs-5">trending_up</span>
                                <p class="text-success small fw-bold mb-0">+2.1% <span class="fw-medium text-secondary ms-1">vs mes ant.</span></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-4">
                        <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="small fw-bold text-secondary text-uppercase mb-0">Tasa de Defectos (PPM)</p>
                                <span class="material-symbols-outlined text-primary opacity-50">report_problem</span>
                            </div>
                            <p class="fs-2 fw-black text-dark lh-1 mb-2" style="font-weight: 900;">450</p>
                            <div class="d-flex align-items-center gap-1 mt-auto">
                                <span class="material-symbols-outlined text-danger fs-5">trending_down</span>
                                <p class="text-danger small fw-bold mb-0">-5.4% <span class="fw-medium text-secondary ms-1">vs objetivo</span></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-4">
                        <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <p class="small fw-bold text-secondary text-uppercase mb-0">Puntualidad de Entrega</p>
                                <span class="material-symbols-outlined text-primary opacity-50">schedule</span>
                            </div>
                            <p class="fs-2 fw-black text-dark lh-1 mb-2" style="font-weight: 900;">88.5%</p>
                            <div class="d-flex align-items-center gap-1 mt-auto">
                                <span class="material-symbols-outlined text-success fs-5">trending_up</span>
                                <p class="text-success small fw-bold mb-0">+1.2% <span class="fw-medium text-secondary ms-1">estabilidad alta</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">show_chart</span>
                    Tendencia Mensual de Defectos
                </h3>
                
                <div class="card border-0 rounded-4 shadow-sm overflow-hidden p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-end gap-3 mb-4">
                        <div>
                            <p class="small fw-bold text-secondary text-uppercase mb-1">Desempeño Promedio (Ene - Jun)</p>
                            <div class="d-flex align-items-baseline gap-2">
                                <span class="fs-3 fw-bold text-dark" style="font-weight: 900;">450 PPM</span>
                                <span class="text-danger small fw-bold">-12% mejora global</span>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary" style="width: 12px; height: 12px;"></div>
                                <span class="small text-secondary fw-bold">Defectos</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-secondary bg-opacity-25" style="width: 12px; height: 12px;"></div>
                                <span class="small text-secondary fw-bold">Objetivo</span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- CORRECCIÓN: Contenedor con altura fija y labels en position-absolute --}}
                    <div class="chart-container w-100 mt-2 position-relative" style="height: 240px;">
                        <svg class="w-100 h-100 position-absolute top-0 start-0" preserveAspectRatio="none" viewBox="0 0 1200 200" style="display: block;">
                            <defs>
                                <linearGradient id="chartGradient" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="#137fec" stop-opacity="0.25"></stop>
                                    <stop offset="100%" stop-color="#137fec" stop-opacity="0"></stop>
                                </linearGradient>
                            </defs>
                            
                            <line stroke="#dee2e6" stroke-dasharray="6,6" stroke-width="2" x1="100" x2="1100" y1="110" y2="110"></line>
                            
                            <path d="M100,150 Q200,140 300,80 T500,100 T700,60 T900,120 T1100,40 V200 H100 Z" fill="url(#chartGradient)"></path>
                            
                            <path d="M100,150 Q200,140 300,80 T500,100 T700,60 T900,120 T1100,40" fill="none" stroke="#137fec" stroke-linecap="round" stroke-width="4"></path>
                            
                            <circle cx="100" cy="150" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                            <circle cx="300" cy="80" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                            <circle cx="500" cy="100" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                            <circle cx="700" cy="60" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                            <circle cx="900" cy="120" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                            <circle cx="1100" cy="40" r="5" fill="#fff" stroke="#137fec" stroke-width="3"></circle>
                        </svg>
                        
                        {{-- CORRECCIÓN: Divisiones de 16.66% para coincidir perfectamente con el viewBox 1200 / 6 --}}
                        <div class="d-flex justify-content-around position-absolute w-100 pb-1" style="bottom: 0;">
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">Ene</span></div>
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">Feb</span></div>
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">Mar</span></div>
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">Abr</span></div>
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">May</span></div>
                            <div class="text-center" style="width: 16.66%;"><span class="small fw-bold text-secondary">Jun</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="fs-5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">leaderboard</span>
                    Top 3 Proveedores (Grifería)
                </h3>
                
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                            <p class="small fw-bold text-secondary text-uppercase mb-4" style="letter-spacing: 0.05em;">Ranking de Calidad de Material</p>
                            
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-center justify-content-between p-3 bg-body-tertiary rounded-3 border-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold small shadow-sm" style="width: 32px; height: 32px;">1</span>
                                        <div>
                                            <p class="text-dark fw-bold mb-0 lh-1">Acero Industrial S.A.</p>
                                            <p class="text-secondary small mb-0 mt-1">Válvulas y Conectores</p>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="text-primary fw-black mb-0 lh-1" style="font-weight: 900;">98.5%</p>
                                        <p class="text-secondary text-uppercase mb-0 mt-1" style="font-size: 10px; font-weight: bold;">Puntos</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center justify-content-between p-3 border border-light-subtle rounded-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center text-secondary fw-bold small" style="width: 32px; height: 32px;">2</span>
                                        <div>
                                            <p class="text-dark fw-bold mb-0 lh-1">Metales del Pacífico</p>
                                            <p class="text-secondary small mb-0 mt-1">Línea de Grifería Oro</p>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="text-dark fw-bold mb-0 lh-1">96.2%</p>
                                        <p class="text-secondary text-uppercase mb-0 mt-1" style="font-size: 10px; font-weight: bold;">Puntos</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center justify-content-between p-3 border border-light-subtle rounded-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center text-secondary fw-bold small" style="width: 32px; height: 32px;">3</span>
                                        <div>
                                            <p class="text-dark fw-bold mb-0 lh-1">Inox Tech Group</p>
                                            <p class="text-secondary small mb-0 mt-1">Componentes de Montaje</p>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="text-dark fw-bold mb-0 lh-1">94.8%</p>
                                        <p class="text-secondary text-uppercase mb-0 mt-1" style="font-size: 10px; font-weight: bold;">Puntos</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <div class="card border-0 rounded-4 shadow-sm p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <p class="small fw-bold text-secondary text-uppercase mb-4" style="letter-spacing: 0.05em;">Comparativa de Entrega (Días Promedio)</p>
                                
                                <div class="d-flex flex-column gap-4 mt-2">
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between small fw-medium">
                                            <span class="text-dark fw-bold">Acero Industrial</span>
                                            <span class="text-primary fw-bold">2.1 días</span>
                                        </div>
                                        <div class="progress bg-secondary bg-opacity-10 rounded-pill" style="height: 8px;">
                                            <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between small fw-medium">
                                            <span class="text-dark fw-bold">Metales del Pacífico</span>
                                            <span class="text-secondary fw-bold">3.5 días</span>
                                        </div>
                                        <div class="progress bg-secondary bg-opacity-10 rounded-pill" style="height: 8px;">
                                            <div class="progress-bar bg-secondary rounded-pill" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between small fw-medium">
                                            <span class="text-dark fw-bold">Inox Tech Group</span>
                                            <span class="text-secondary fw-bold">4.2 días</span>
                                        </div>
                                        <div class="progress bg-secondary bg-opacity-10 rounded-pill" style="height: 8px;">
                                            <div class="progress-bar bg-secondary rounded-pill" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-top text-center">
                                <button class="btn btn-link text-primary small fw-bold text-decoration-none p-0">Ver reporte completo de proveedores</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection