<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundición Pacífico - Iniciar Sesión</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bs-primary: #137fec;
            --bs-primary-rgb: 19, 127, 236;
            --bs-body-font-family: 'Inter', sans-serif;
            --bs-body-bg: #f6f7f8;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bs-body-bg);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .gradient-button {
            background: linear-gradient(135deg, #137fec 0%, #0d64ba 100%);
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gradient-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(19, 127, 236, 0.3);
            filter: brightness(1.1);
        }

        .gradient-button:active {
            transform: translateY(0);
        }

        @keyframes subtle-zoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.05); }
        }

        .animate-zoom {
            animation: subtle-zoom 20s infinite alternate ease-in-out;
        }

        .bg-gradient-overlay {
            background: linear-gradient(to top, rgba(10, 15, 20, 1) 0%, rgba(10, 15, 20, 0.4) 50%, transparent 100%);
        }

        .tracking-widest { letter-spacing: 0.1em; }
        
        .input-group-text { background-color: rgba(255, 255, 255, 0.5); }
        .form-control { background-color: rgba(255, 255, 255, 0.5); }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(19, 127, 236, 0.15);
            border-color: #137fec;
            background-color: #fff;
        }
        .input-group:focus-within .input-group-text {
            color: var(--bs-primary);
            border-color: #137fec;
            background-color: #fff;
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">

    <div class="container-fluid p-0 flex-grow-1 d-flex">
        <div class="row g-0 w-100 min-vh-100">
            
            <div class="col-lg-6 d-none d-lg-flex position-relative overflow-hidden bg-dark">
                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-75">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuB3jdgFmb2vOfcTGyzyedvLtPloi4kq4puXCksJMwYqndV36RubVhhtHHUPkdFYyzq2nGKT6f4mPxsNGkYvww3j9J_LT6wbwpwCNMVooMbftGgbFGIJnaOqOr_DjG9lGxOEgCBhoc6YLMieHb0BbUCx6m83NZtzTy_TWGhHWRMeI9WM2Q8zGMIYW1KqyqMAwvr4KzZiawhKCCP68Mfu6R4zUpBXIr48lrCYUe7M3s7-3_ZhoMNGB_SqS56TSHgUeEsa_ARKCFKeKtFF" alt="Industrial Foundry" class="w-100 h-100 object-fit-cover animate-zoom">
                </div>
                
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-overlay z-1"></div>
                
                <div class="position-relative z-2 w-100 h-100 p-5 d-flex flex-column justify-content-end text-white" style="padding-bottom: 10rem !important;">
                    <div class="mb-4">
                        <span class="badge bg-primary text-uppercase tracking-widest py-2 px-3 mb-4 rounded-1">Desde 1974</span>
                        <h2 class="display-4 fw-bolder lh-sm mb-4">
                            Forjando el futuro del <br>
                            <span class="text-primary">sector industrial.</span>
                        </h2>
                        <p class="fs-5 text-light opacity-75 w-75 lh-base">
                            Acceda al ecosistema digital de Fundición Pacífico para la gestión integral de procesos de manufactura y distribución.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6 d-flex flex-column align-items-center justify-content-center p-4 p-md-5 position-relative">
                
                <div class="d-lg-none position-absolute top-0 start-0 w-100 h-100 opacity-10" style="filter: grayscale(100%); z-index: 0;">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBM8iv-Cbta5vq68vWFsG96e9CCXGTsE18x8kMEIupIGhMU9AB52S2lJYJveg5WAL_8liwGG_y16kTz2GmHpdqT1f0B0tQyVEK5IkVM6dLZEK2Etxtjk8Bspo5gO7rar12bPhRnx3F31ylleNWmeElrkgpi0nzIPenqHmPquQzlbmXqIpsPdnOLiRVbggf0-PYhGWPwFeoO6hxCJgMQQr9RVxvMn9Tz4ywCFgCRBU_R2dDsFylGeeM1oseEqo2NAKvB2c-QvmzaflR1" alt="Industrial background" class="w-100 h-100 object-fit-cover">
                </div>

                <div class="glass-panel rounded-4 shadow w-100 position-relative z-1" style="max-width: 440px;">
                    
                    <div class="p-4 pt-5 pb-3 d-flex flex-column align-items-center text-center">
                        <div class="d-flex align-items-center justify-content-center bg-white border rounded-circle mb-4 shadow-sm" style="width: 80px; height: 80px; overflow: hidden;">
                            <img src="{{ asset('img/logoFP.png') }}" alt="FP Logo" class="img-fluid" style="object-fit: contain; max-height: 100%;">
                        </div>
                        <h1 class="h3 fw-bold text-dark mb-1">Fundición Pacífico</h1>
                        <p class="text-secondary small fw-medium">Control de Acceso Administrativo</p>
                    </div>

                    <div class="p-4 pt-2 pb-5">
                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold text-dark small">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 text-secondary">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">person</span>
                                    </span>
                                    <input type="email" class="form-control border-start-0 py-2 @error('email_empleado') is-invalid @enderror" id="email" name="email_empleado" value="{{ old('email_empleado') }}" placeholder="ej: j.perez@fundicion.com" required autofocus>
                                </div>
                                @error('email_empleado')
                                    <span class="text-danger small mt-1 d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold text-dark small">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 text-secondary">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">lock_open</span>
                                    </span>
                                    <input type="password" class="form-control border-start-0 py-2 @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                                </div>
                                @error('password')
                                    <span class="text-danger small mt-1 d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check mb-0">
                                    <input class="form-check-input border-secondary" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-secondary small" for="remember">
                                        Recordar sesión
                                    </label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-primary text-decoration-none fw-semibold small">Recuperar clave</a>
                                @endif
                            </div>

                            <div class="mt-4 pt-2">
                                <button type="submit" class="btn gradient-button w-100 py-3 text-white fw-bold d-flex justify-content-center align-items-center rounded-3">
                                    <span class="me-2 tracking-widest">INGRESAR AL SISTEMA</span>
                                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                                </button>
                            </div>
                        </form>
                        <div class="mt-5 pt-4 border-top text-center">
                            <p class="text-muted small mb-0">
                                ¿Requiere asistencia técnica o nuevos accesos?<br>
                                <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold mt-1 d-inline-block">Registrar un nuevo empleado</a>
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>