@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Fundición Pacífico')

@section('content')

<style>
    :root {
        --fp-primary: #137fec;
        --fp-bg-body: #f6f7f8;
        --fp-bg-element: #ffffff;
        --fp-text-main: #1e293b;
        --fp-text-muted: #64748b;
        --fp-border: #e2e8f0;
        --fp-font-family: 'Inter', sans-serif;
    }

    body {
        font-family: var(--fp-font-family);
        background-color: var(--fp-bg-body);
        color: var(--fp-text-main);
    }

    /* Ocultar padding por defecto de main en Laravel si existe */
    main.py-4 { padding: 0 !important; }

    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .text-main { color: var(--fp-text-main) !important; }
    .text-muted-custom { color: var(--fp-text-muted) !important; }
    .fw-black { font-weight: 900 !important; }
    .text-xxs { font-size: 0.65rem !important; }

    /* --- ESTILO PLANO INTEGRADO (El de la primera versión) --- */
    .section-card {
        background-color: var(--fp-bg-body) !important;
        border: none !important;
        box-shadow: none !important;
        margin-bottom: 2.5rem;
    }

    .section-header {
        padding: 0 0 1rem 0;
        border-bottom: 1px solid var(--fp-border);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* Inputs Limpios */
    .fp-input, .fp-select {
        width: 100%;
        padding: 0.6rem 1rem;
        background-color: #f0f2f4;
        border: none;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--fp-text-main);
    }
    .fp-input:focus, .fp-select:focus {
        outline: 2px solid var(--fp-primary);
        background-color: #ffffff;
    }

    /* Switch Tabs de Navegación */
    .fp-nav-tabs {
        border-bottom: 1px solid var(--fp-border);
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    .fp-nav-tab {
        padding: 0.75rem 0;
        color: var(--fp-text-muted);
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        border-bottom: 2px solid transparent;
    }
    .fp-nav-tab.active {
        color: var(--fp-primary);
        border-bottom-color: var(--fp-primary);
    }

    /* Switch Group */
    .btn-switch-group {
        display: flex;
        background-color: #f0f2f4;
        padding: 4px;
        border-radius: 8px;
    }
    .btn-switch {
        flex: 1;
        padding: 0.5rem 1rem;
        text-align: center;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-switch.active {
        background-color: #ffffff;
        color: var(--fp-primary);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .btn-switch.inactive { color: var(--fp-text-muted); }

    .hover-shadow:hover { box-shadow: 0 4px 12px rgba(19, 127, 236, 0.2) !important; }
</style>

<div class="content-area mt-4">
    <div class="container-fluid mx-auto p-4 p-md-5 d-flex flex-column gap-3" style="max-width: 1140px;">
        
        {{-- HEADER DE PÁGINA --}}
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-2">
            <div>
                <h1 class="text-main fs-2 fw-black mb-1">Gestión de Usuarios y Accesos</h1>
                <p class="text-muted-custom text-sm mb-0">Configuración de perfiles de empleados y administradores del sistema.</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div class="form-check form-switch me-3 mb-0">
                    <input class="form-check-input" type="checkbox" checked role="switch" id="statusSwitch">
                    <label class="form-check-label text-sm fw-bold text-success" for="statusSwitch">Cuenta Activa</label>
                </div>
                <button class="btn fw-bold text-sm px-4 py-2 border-0" style="background-color: var(--fp-border); color: var(--fp-text-main);">
                    Cancelar
                </button>
                <button class="btn btn-primary fw-bold text-sm px-4 py-2 hover-shadow border-0">
                    Guardar Cambios
                </button>
            </div>
        </div>

        {{-- TABS --}}
        <div class="fp-nav-tabs">
            <a href="#" class="fp-nav-tab active">Administradores</a>
            <a href="#" class="fp-nav-tab">Empleados (Planta)</a>
        </div>

        {{-- SECCIÓN 1: PERFIL --}}
        <section class="section-card">
            <div class="section-header">
                <span class="material-symbols-outlined text-primary">account_circle</span>
                <h3 class="fw-bold text-main fs-6 mb-0">Perfil y Datos Personales</h3>
            </div>
            
            <div class="row g-4 g-md-5 mt-2">
                <div class="col-12 col-md-3 d-flex flex-column align-items-center gap-3 pe-md-4">
                    <div class="rounded-3 border" style="width: 128px; height: 128px; background-image: url('https://ui-avatars.com/api/?name=Carlos+Rodriguez&size=256&background=cbd5e1&color=fff'); background-size: cover; border-width: 4px !important; border-color: #ffffff !important;"></div>
                    <button class="btn btn-link text-primary text-xs fw-bold text-decoration-none d-flex align-items-center gap-1 p-0">
                        <span class="material-symbols-outlined text-sm">photo_camera</span>
                        Actualizar Foto
                    </button>
                </div>
                
                <div class="col-12 col-md-9">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Nombre Completo</label>
                            <input class="fp-input" type="text" value="Carlos Rodríguez Espinoza">
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Nombre de Usuario</label>
                            <input class="fp-input text-primary" type="text" value="crodriguez.fp">
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Cédula / ID</label>
                            <p class="fs-6 fw-semibold text-main mb-0 mt-2">V-12.345.678</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Correo Institucional</label>
                            <input class="fp-input" type="email" value="c.rodriguez@fapacifico.com">
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Teléfono</label>
                            <input class="fp-input" type="text" value="+58 412-555-0192">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 2: ESTRUCTURA OPERATIVA Y HORARIO --}}
        <section class="section-card">
            <div class="section-header">
                <span class="material-symbols-outlined text-primary">corporate_fare</span>
                <h3 class="fw-bold text-main fs-6 mb-0">Estructura Operativa y Horario</h3>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Departamento</label>
                    <select class="fp-select">
                        <option>Administración Central</option>
                        <option selected>Tecnología / IT</option>
                        <option>Operaciones Planta 1</option>
                        <option>Logística y Almacén</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Cargo en Planta</label>
                    <input class="fp-input" type="text" value="Especialista en Sistemas Senior">
                </div>
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Turno de Trabajo</label>
                    <div class="btn-switch-group">
                        <div class="btn-switch active">Matutino</div>
                        <div class="btn-switch inactive">Mixto</div>
                        <div class="btn-switch inactive">Nocturno</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 3: ROLES Y PERMISOS --}}
        <section class="section-card">
            <div class="section-header">
                <span class="material-symbols-outlined text-primary">rule</span>
                <h3 class="fw-bold text-main fs-6 mb-0">Roles y Permisos en el Sistema</h3>
            </div>
            
            <div class="row g-5 mt-1">
                <div class="col-md-4">
                    <label class="d-block text-sm fw-bold text-muted-custom mb-3">Rol Principal Asignado</label>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 border" style="background-color: #ffffff; border-color: var(--fp-primary) !important; cursor: pointer;">
                            <span class="material-symbols-outlined text-primary">admin_panel_settings</span>
                            <div>
                                <p class="text-sm fw-bold text-primary mb-0">Admin</p>
                                <p class="text-xxs text-muted-custom mb-0">Acceso total al sistema</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 border" style="background-color: transparent; border-color: var(--fp-border); cursor: pointer;">
                            <span class="material-symbols-outlined text-muted-custom">inventory</span>
                            <div>
                                <p class="text-sm fw-bold text-main mb-0">Inventario</p>
                                <p class="text-xxs text-muted-custom mb-0">Gestión de existencias y almacén</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <label class="d-block text-sm fw-bold text-muted-custom mb-3">Permisos Específicos Adicionales</label>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="border-color: var(--fp-border);">
                                <span class="text-sm fw-medium text-main">Crear/Editar Usuarios</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" checked role="switch">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="border-color: var(--fp-border);">
                                <span class="text-sm fw-medium text-main">Ver Reportes Financieros</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" checked role="switch">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="border-color: var(--fp-border);">
                                <span class="text-sm fw-medium text-main">Autorizar Compras</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 4: DATOS DE EMERGENCIA (Añadido) --}}
        <section class="section-card">
            <div class="section-header">
                <span class="material-symbols-outlined text-danger">health_and_safety</span>
                <h3 class="fw-bold text-main fs-6 mb-0">Contacto de Emergencia</h3>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Nombre del Contacto</label>
                    <input class="fp-input" type="text" value="María Espinoza">
                </div>
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Parentesco</label>
                    <select class="fp-select">
                        <option>Cónyuge</option>
                        <option selected>Madre / Padre</option>
                        <option>Hermano(a)</option>
                        <option>Otro</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="d-block text-xxs fw-bold text-muted-custom text-uppercase mb-1">Teléfono de Emergencia</label>
                    <input class="fp-input text-danger fw-bold" type="text" value="+58 414-123-4567">
                </div>
            </div>
        </section>

        {{-- SECCIÓN 5: SEGURIDAD --}}
        <section class="section-card">
            <div class="section-header">
                <span class="material-symbols-outlined text-primary">security</span>
                <h3 class="fw-bold text-main fs-6 mb-0">Seguridad y Acceso</h3>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-lg-6 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background-color: #f0f2f4;">
                        <div>
                            <p class="text-sm fw-bold mb-1">Autenticación de Dos Factores (MFA)</p>
                            <p class="text-muted-custom mb-0 text-xxs">Protege la cuenta con un código adicional.</p>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Habilitado</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background-color: #f0f2f4;">
                        <div>
                            <p class="text-sm fw-bold mb-1">Contraseña del Sistema</p>
                            <p class="text-muted-custom mb-0 text-xxs">Último cambio hace 45 días.</p>
                        </div>
                        <button class="btn btn-link p-0 text-primary text-decoration-none fw-bold text-xs">Restablecer Contraseña</button>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="p-3 rounded-3 border h-100" style="border-color: var(--fp-border);">
                        <p class="text-xxs fw-bold text-muted-custom text-uppercase mb-3">Actividad Reciente</p>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined text-muted-custom" style="font-size: 1rem;">login</span>
                            <p class="text-sm mb-0"><span class="fw-bold text-main">Inicio de sesión:</span> Hoy, 08:42 AM (IP: 190.204.1.22)</p>
                        </div>
                        <button class="btn btn-outline-danger w-100 fw-bold rounded-3 py-2 mt-3 text-xs">
                            Cerrar todas las sesiones activas
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <div style="height: 2rem;"></div>
    </div>
</div>
@endsection