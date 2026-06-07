@extends('layouts.app')

@section('title', 'Gestión de Proveedores - Fundición Pacífico')

@section('content')
<style>
/* --- VARIABLES Y UTILIDADES --- */
:root {
    --fp-main-text: #1e293b; 
    --fp-muted-text: #64748b; 
    --fp-border: #e2e8f0; 
    --fp-bg-light: #f8fafc; 
    --fp-success: #16a34a; 
    --fp-danger: #dc2626;
    --fp-warning: #f59e0b;
}

.text-main { color: var(--fp-main-text) !important; }
.text-muted-custom { color: var(--fp-muted-text) !important; }
.bg-light-custom { background-color: var(--fp-bg-light) !important; }
.text-success-custom { color: var(--fp-success) !important; }
.text-danger-custom { color: var(--fp-danger) !important; }
.text-warning-custom { color: var(--fp-warning) !important; }
.border-custom { border: 1px solid var(--fp-border) !important; }

.fw-black { font-weight: 900 !important; }
.tracking-tight { letter-spacing: -0.025em; }
.tracking-wider { letter-spacing: 0.05em; }
.text-sm { font-size: 0.875rem !important; }
.text-xs { font-size: 0.75rem !important; }

/* --- ESTILOS DE BÚSQUEDA --- */
.search-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); z-index: 10; }
.search-input { 
    padding-left: 3rem; 
    background-color: var(--fp-bg-light);
    border: 1px solid var(--fp-border);
}
.search-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    background-color: #fff;
}

/* --- ESTILOS DE TABLA --- */
.table-custom th {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: var(--fp-muted-text);
    letter-spacing: 0.05em;
    border-bottom: 2px solid var(--fp-border);
    padding: 1rem 1.5rem;
    font-weight: 700;
    background: var(--fp-bg-light);
}
.table-custom td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--fp-border);
    color: var(--fp-main-text);
    transition: background-color 0.2s ease;
}
.table-custom tr:last-child td {
    border-bottom: none; 
}
.table-custom tbody tr:hover td {
    background-color: var(--fp-bg-light);
    cursor: pointer;
}
</style>

<main class="flex-grow-1 d-flex justify-content-center py-4 py-md-5">
    <div class="container-fluid d-flex flex-column gap-4" style="max-width: var(--fp-max-width, 1400px);">
        
        <div class="px-2">
            <h1 class="text-main fs-2 fw-black tracking-tight mb-2">Gestión de Proveedores</h1>
            <p class="text-muted-custom mb-0">Directorio central de suministros y registro fiscal de la planta.</p>
        </div>

        <div class="row g-3 px-2">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <p class="text-muted-custom text-sm fw-medium mb-0 text-uppercase tracking-wider">Total Proveedores</p>
                        <span class="material-symbols-outlined text-primary">storefront</span>
                    </div>
                    <p class="text-main fs-2 fw-bold lh-sm mb-2">142</p>
                    <div class="d-flex align-items-center gap-1 text-success-custom">
                        <span class="material-symbols-outlined text-sm">trending_up</span>
                        <p class="text-sm fw-semibold mb-0">Nuevos registros</p>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <p class="text-muted-custom text-sm fw-medium mb-0 text-uppercase tracking-wider">Nota Promedio</p>
                        <span class="material-symbols-outlined text-warning-custom">star</span>
                    </div>
                    <p class="text-main fs-2 fw-bold lh-sm mb-2">4.3</p>
                    <div class="d-flex text-warning-custom mb-0">
                        <span class="material-symbols-outlined fs-6">star</span>
                        <span class="material-symbols-outlined fs-6">star</span>
                        <span class="material-symbols-outlined fs-6">star</span>
                        <span class="material-symbols-outlined fs-6">star</span>
                        <span class="material-symbols-outlined fs-6">star_half</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <p class="text-muted-custom text-sm fw-medium mb-0 text-uppercase tracking-wider">Materia Prima</p>
                        <span class="material-symbols-outlined text-primary">category</span>
                    </div>
                    <p class="text-main fs-2 fw-bold lh-sm mb-2">85</p>
                    <div class="d-flex align-items-center gap-1 text-muted-custom">
                        <span class="material-symbols-outlined text-sm">pie_chart</span>
                        <p class="text-sm fw-semibold mb-0">del total</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card bg-white border-custom rounded-4 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <p class="text-muted-custom text-sm fw-medium mb-0 text-uppercase tracking-wider">Eval. Pendientes</p>
                        <span class="material-symbols-outlined text-warning-custom">assignment_late</span>
                    </div>
                    <p class="text-main fs-2 fw-bold lh-sm mb-2 text-warning-custom">12</p>
                    <div class="d-flex align-items-center gap-1 text-muted-custom">
                        <span class="material-symbols-outlined text-sm">calendar_month</span>
                        <p class="text-sm fw-semibold mb-0">Este mes</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-2 mt-2">
            <div class="card bg-white border-custom rounded-4 p-4 shadow-sm">
                <form action="#" method="GET">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-lg">
                            <div class="position-relative">
                                <span class="material-symbols-outlined text-muted-custom search-icon">search</span>
                                <input type="text" name="buscar" class="form-control form-control-lg rounded-3 search-input text-sm" placeholder="Buscar por Nombre, RIF o Contacto...">
                            </div>
                        </div>
                        <div class="col-12 col-lg-auto d-flex gap-2">
                            <button type="button" class="btn btn-light bg-light-custom border-custom text-main fw-bold d-flex align-items-center gap-2 rounded-3 px-4 py-2 text-sm">
                                <span class="material-symbols-outlined fs-5">filter_alt</span>
                                <span>Avanzada</span>
                            </button>
                            <button type="submit" class="btn btn-primary text-white fw-bold px-4 py-2 rounded-3 text-sm shadow-sm border-0">
                                Buscar
                            </button>
                        </div>
                    </div>
                </form>
                
                <div class="d-flex flex-wrap gap-3 align-items-center pt-3 mt-3 border-top border-custom">
                    <span class="text-muted-custom fw-bold text-uppercase text-xs tracking-wider">Filtros Rápidos:</span>
                    <a href="#" class="badge bg-primary bg-opacity-10 text-primary text-decoration-none px-3 py-2 rounded-pill fw-semibold border border-primary border-opacity-25">Todos</a>
                    <a href="#" class="text-primary text-decoration-none fw-bold text-sm ms-auto">Limpiar todo</a>
                </div>
            </div>
        </div>

        <div class="px-2 mt-2 mb-4">
            <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden h-100">
                <div class="table-responsive bg-white mb-0">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="w-auto"></th>
                                <th>Proveedor / RIF</th>
                                <th>Categoría</th>
                                <th>Contacto</th>
                                <th>Localización</th>
                                <th>Nota</th>
                                <th>Última Compra</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-muted-custom">
                                    <span class="material-symbols-outlined fs-5">expand_more</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-sm">Metales Industriales C.A.</span>
                                        <span class="text-muted-custom text-xs">J-12345678-9</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 text-uppercase fw-bold" style="font-size: 10px;">Materia Prima</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-sm">Juan Pérez</span>
                                        <span class="text-muted-custom text-xs">0414-1234567</span>
                                    </div>
                                </td>
                                <td class="text-muted-custom text-xs">Carabobo, Valencia</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress bg-light-custom" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-success rounded-pill" style="width: 90%;"></div>
                                        </div>
                                        <span class="fw-bold text-xs">4.5</span>
                                    </div>
                                </td>
                                <td class="text-muted-custom text-xs">15 Mar 2026</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light bg-light-custom border-custom text-muted-custom me-1" title="Ver Detalle">
                                        <span class="material-symbols-outlined fs-5">visibility</span>
                                    </button>
                                    <a href="#" class="btn btn-sm btn-light bg-light-custom border-custom text-muted-custom" title="Editar">
                                        <span class="material-symbols-outlined fs-5">edit_note</span>
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td class="text-muted-custom">
                                    <span class="material-symbols-outlined fs-5">expand_more</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-sm">Suministros Generales S.A.</span>
                                        <span class="text-muted-custom text-xs">J-98765432-1</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 text-uppercase fw-bold" style="background-color: #f3e8ff; color: #6b21a8; font-size: 10px;">Herramientas</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-sm">María Gómez</span>
                                        <span class="text-muted-custom text-xs">0412-9876543</span>
                                    </div>
                                </td>
                                <td class="text-muted-custom text-xs">Distrito Capital, Caracas</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress bg-light-custom" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-warning rounded-pill" style="width: 60%;"></div>
                                        </div>
                                        <span class="fw-bold text-xs">3.0</span>
                                    </div>
                                </td>
                                <td class="text-muted-custom text-xs">02 Feb 2026</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light bg-light-custom border-custom text-muted-custom me-1" title="Ver Detalle">
                                        <span class="material-symbols-outlined fs-5">visibility</span>
                                    </button>
                                    <a href="#" class="btn btn-sm btn-light bg-light-custom border-custom text-muted-custom" title="Editar">
                                        <span class="material-symbols-outlined fs-5">edit_note</span>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer bg-white border-top border-custom py-3 px-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <span class="text-muted-custom text-sm">
                        Mostrando <span class="fw-bold text-main">1 - 2</span> de <span class="fw-bold text-main">142</span> proveedores
                    </span>
                    
                    <nav aria-label="Navegación de páginas">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled">
                                <a class="page-link text-muted-custom border-custom bg-light-custom" href="#">Anterior</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link bg-primary border-primary text-white fw-bold" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link text-main border-custom" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link text-main border-custom" href="#">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link text-main border-custom" href="#">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection