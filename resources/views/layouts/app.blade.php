<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Fundición Pacífico - Sistema de Gestión')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <style>
        /* 1. VARIABLES GLOBALES (Sobrescribiendo Bootstrap) */
        :root {
            var(--bs-primary): #137fec;
            --bs-primary-rgb: 19, 127, 236;
            --bs-body-bg: #f6f7f8;
            --bs-body-font-family: 'Inter', sans-serif;
            
            /* Variables exclusivas de Fundición Pacífico */
            --fp-text-main: #0f172a;
            --fp-text-muted: #64748b;
            --fp-border: #e2e8f0;
            --fp-bg-hover: #f1f5f9;
        }

        /* 2. RESET Y BASE */
        body { 
            font-family: var(--bs-body-font-family); 
            background-color: var(--bs-body-bg); 
            color: var(--fp-text-main); 
        }

        .material-symbols-outlined { 
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
        }

        /* 3. UTILIDADES Y COMPONENTES GLOBALES */
        .text-muted-custom { color: var(--fp-text-muted); }
        .bg-primary-light { background-color: rgba(var(--bs-primary-rgb), 0.1); }
        
        .icon-box { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .icon-box-lg { width: 48px; height: 48px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }

        /* 4. LAYOUT: HEADER Y CONTENIDO */
        .header-nav { 
            height: 80px; 
            border-bottom: 1px solid var(--fp-border); 
            transition: transform 0.3s ease-in-out; /* Animación suave */
        }
        
        /* Clase para ocultar el header moviéndolo hacia arriba */
        .header-hidden {
            transform: translateY(-100%);
        }

        .main-content { max-width: 1280px; margin: 0 auto; }

        /* 5. NAVEGACIÓN LATERAL (Sidebar) */
        .nav-link-custom { 
            color: var(--fp-text-muted); 
            border-radius: 8px; 
            padding: 10px 12px; 
            transition: all 0.2s; 
            cursor: pointer; 
        }
        .nav-link-custom:hover, .submenu-link:hover { 
            background-color: var(--fp-bg-hover); 
            color: var(--fp-text-main); 
        }
        .nav-link-active { 
            background-color: var(--bg-primary-light); 
            color: var(--bs-primary); 
            font-weight: 600; 
            border-radius: 8px; 
            padding: 10px 12px; 
        }
        .submenu-link { 
            color: var(--fp-text-muted); 
            transition: all 0.2s; 
            border-radius: 6px; 
            padding: 6px 12px; 
        }

        /* 6. COMPONENTES ESPECÍFICOS DEL DASHBOARD */
        .action-card { 
            border-radius: 12px; 
            border: 1px solid var(--fp-border); 
            transition: all 0.3s ease; 
            cursor: pointer; 
        }
        .action-card:hover { 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
            border-color: rgba(var(--bs-primary-rgb), 0.3); 
        }
        .action-card:hover .icon-box-lg { 
            background-color: var(--bs-primary); 
            color: white; 
        }
    </style>
</head>
<body>

<div class="d-flex flex-column min-vh-100">
    <header id="mainHeader" class="header-nav bg-white d-flex align-items-center justify-content-between px-3 px-md-4 sticky-top shadow-sm" style="z-index: 1030;">
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <button class="btn border-0 p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <span class="material-symbols-outlined text-dark">menu</span>
            </button>

            <div class="d-flex align-items-center gap-3 text-dark">
                <div class="d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <img src="{{ asset('img/logoFP.png') }}" alt="Logo Fundición Pacífico" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="d-flex flex-column">
                    <h2 class="m-0 fs-5 fw-bold text-dark" style="letter-spacing: -0.015em; line-height: 1;">Fundición Pacífico</h2>
                    <span class="text-primary fw-medium d-none d-sm-block" style="font-size: 12px;">Sistema web Industrial de Grifería</span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
            <button class="btn btn-light icon-box position-relative border-0" style="background-color: var(--fp-bg-hover);">
                <span class="material-symbols-outlined text-secondary">notifications</span>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="margin-top: 10px; margin-left: -10px;"></span>
            </button>
            <div class="rounded-circle bg-secondary d-none d-sm-block" style="width: 40px; height: 40px; background-image: url('https://ui-avatars.com/api/?name=Admin&background=cbd5e1'); background-size: cover; border: 2px solid white;"></div>
        </div>
    </header>

    <div class="d-flex flex-grow-1">
        <aside class="offcanvas offcanvas-start bg-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" style="width: 280px;">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold" id="sidebarMenuLabel">Menú Principal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            
            <div class="offcanvas-body d-flex flex-column p-3 h-100">
                <a class="d-flex align-items-center gap-3 text-decoration-none nav-link-active mb-1" href="{{ url('/inicio') }}">
                    <span class="material-symbols-outlined">home</span>
                    <span class="fs-6">Inicio</span>
                </a>

                <a class="d-flex align-items-center justify-content-between text-decoration-none nav-link-custom mb-1" data-bs-toggle="collapse" href="#menuProveedores" role="button" aria-expanded="false" aria-controls="menuProveedores">
                    <div class="d-flex align-items-center gap-3">
                        <span class="material-symbols-outlined">group</span>
                        <span class="fs-6">Proveedores</span>
                    </div>
                    <span class="material-symbols-outlined" style="font-size: 20px;">expand_more</span>
                </a>
                <div class="collapse" id="menuProveedores">
                    <div class="d-flex flex-column ps-5 pe-2 py-1 gap-1 mb-2">
                        <a href="/gestion_proveedores" class="text-decoration-none submenu-link fs-6">Gestión Principal</a>
                        <a href="/proveedores/create" class="text-decoration-none submenu-link fs-6">Nuevo Registro</a>
                        <a href="/form" class="text-decoration-none submenu-link fs-6">Evaluaciones</a>
                        <a href="/estadisticas_proveedores" class="text-decoration-none submenu-link fs-6">Estadísticas</a>
                    </div>
                </div>

                <a class="d-flex align-items-center justify-content-between text-decoration-none nav-link-custom mb-1" data-bs-toggle="collapse" href="#menuCompras" role="button" aria-expanded="false" aria-controls="menuCompras">
                    <div class="d-flex align-items-center gap-3">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        <span class="fs-6">Proceso de Compras</span>
                    </div>
                    <span class="material-symbols-outlined" style="font-size: 20px;">expand_more</span>
                </a>
                <div class="collapse" id="menuCompras">
                    <div class="d-flex flex-column ps-5 pe-2 py-1 gap-1 mb-2">
                        <a href="/gestion_com_cos" class="text-decoration-none submenu-link fs-6">Gestión Principal</a>
                        <a href="/ordenes" class="text-decoration-none submenu-link fs-6">Órdenes de Compra</a>
                        <a href="/estadisticas_com" class="text-decoration-none submenu-link fs-6">Estadísticas</a>
                    </div>
                </div>

                <a class="d-flex align-items-center gap-3 text-decoration-none nav-link-custom mb-1" href="/gestion_usuarios">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="fs-6">Gestión de Usuarios</span>
                </a>
                
                <div class="mt-auto border-top pt-3">
                    <a class="d-flex align-items-center gap-3 text-decoration-none nav-link-custom mb-1" href="#">
                        <span class="material-symbols-outlined">admin_panel_settings</span>
                        <span class="fs-6">Administración</span>
                    </a>
                    <a class="d-flex align-items-center gap-3 text-decoration-none nav-link-custom text-danger" href="#">
                        <span class="material-symbols-outlined">logout</span>
                        <span class="fs-6 fw-medium">Cerrar Sesión</span>
                    </a>
                </div>
            </div>
        </aside>

        <main class="flex-grow-1 w-100 d-flex flex-column @yield('main_classes', 'p-4 p-lg-5 main-content gap-4')">
            <div class="flex-grow-1">
                @yield('content')
            </div>
            <footer class="mt-auto pt-4 pb-2 text-center text-muted-custom w-100" style="font-size: 13px;">
                <hr class="mb-3" style="border-color: var(--fp-border);">
                &copy; {{ date('Y') }} Fundición Pacífico. Sistema web para el control, análisis y evaluación de proveedores.
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let lastScrollTop = 0;
        const header = document.getElementById('mainHeader');
        const headerHeight = header.offsetHeight;

        window.addEventListener("scroll", function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // Si scrolleas hacia abajo y pasaste la altura del header
            if (scrollTop > lastScrollTop && scrollTop > headerHeight) {
                header.classList.add('header-hidden');
            } 
            // Si scrolleas hacia arriba
            else if (scrollTop < lastScrollTop) {
                header.classList.remove('header-hidden');
            }
            
            // Para evitar bugs en el efecto "rebote" de los celulares (Safari/iOS)
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; 
        });
    });
</script>

</body>
</html>