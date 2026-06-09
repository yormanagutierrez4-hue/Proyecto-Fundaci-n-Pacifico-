<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundición Pacífico - Registro de Personal</title>
    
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
        .form-control, .form-select { background-color: rgba(255, 255, 255, 0.5); }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(19, 127, 236, 0.15);
            border-color: #137fec;
            background-color: #fff;
        }
        .input-group:focus-within .input-group-text {
            color: var(--bs-primary);
            border-color: #137fec;
            background-color: #fff;
        }
        
        .glass-panel-wrapper {
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
        }
        .glass-panel-wrapper::-webkit-scrollbar {
            display: none;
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

            <div class="col-12 col-lg-6 position-relative glass-panel-wrapper p-0 d-flex flex-column">
                
                <div class="d-lg-none position-fixed top-0 start-0 w-100 h-100 opacity-10" style="filter: grayscale(100%); z-index: 0; pointer-events: none;">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBM8iv-Cbta5vq68vWFsG96e9CCXGTsE18x8kMEIupIGhMU9AB52S2lJYJveg5WAL_8liwGG_y16kTz2GmHpdqT1f0B0tQyVEK5IkVM6dLZEK2Etxtjk8Bspo5gO7rar12bPhRnx3F31ylleNWmeElrkgpi0nzIPenqHmPquQzlbmXqIpsPdnOLiRVbggf0-PYhGWPwFeoO6hxCJgMQQr9RVxvMn9Tz4ywCFgCRBU_R2dDsFylGeeM1oseEqo2NAKvB2c-QvmzaflR1" alt="Industrial background" class="w-100 h-100 object-fit-cover">
                </div>

                <div class="d-flex flex-column align-items-center w-100 min-vh-100 p-3 p-md-4 position-relative z-1">
                    
                    <div class="mt-auto"></div> 
                    
                    <div class="glass-panel rounded-4 shadow w-100 my-4" style="max-width: 500px;">
                        
                        <div class="p-4 pt-5 pb-3 d-flex flex-column align-items-center text-center">
                            <div class="d-flex align-items-center justify-content-center bg-white border rounded-circle mb-4 shadow-sm" style="width: 80px; height: 80px; overflow: hidden;">
                                <img src="{{ asset('img/logoFP.png') }}" alt="FP Logo" class="img-fluid" style="object-fit: contain; max-height: 100%;">
                            </div>
                            <h1 class="h4 fw-bold text-dark mb-1">Registro de Personal</h1>
                            <p class="text-secondary small fw-medium">Complete sus datos para ingresar al sistema</p>
                        </div>

                        <div class="px-4 pb-4">
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                @if ($errors->any())
                                    <div class="alert alert-danger p-2 mb-3 rounded-3" style="font-size: 0.8rem;">
                                        <strong class="d-block mb-1">Por favor corrige lo siguiente:</strong>
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label for="nombres_empleado" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Nombres</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">badge</span>
                                            </span>
                                            <input id="nombres_empleado" type="text" class="form-control border-start-0 py-2 form-control-sm @error('nombres_empleado') is-invalid @enderror" name="nombres_empleado" value="{{ old('nombres_empleado') }}" required autocomplete="given-name" autofocus>
                                        </div>
                                        @error('nombres_empleado')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="apellidos_empleado" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Apellidos</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">badge</span>
                                            </span>
                                            <input id="apellidos_empleado" type="text" class="form-control border-start-0 py-2 form-control-sm @error('apellidos_empleado') is-invalid @enderror" name="apellidos_empleado" value="{{ old('apellidos_empleado') }}" required autocomplete="family-name">
                                        </div>
                                        @error('apellidos_empleado')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label for="cedula" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Cédula</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">pin</span>
                                            </span>
                                            <input id="cedula" type="text" class="form-control border-start-0 py-2 form-control-sm @error('cedula') is-invalid @enderror" name="cedula" value="{{ old('cedula') }}" placeholder="Ej: 12345678" required>
                                        </div>
                                        @error('cedula')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="telefono" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Teléfono</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">call</span>
                                            </span>
                                            <input id="telefono" type="text" class="form-control border-start-0 py-2 form-control-sm @error('telefono') is-invalid @enderror" name="telefono" value="{{ old('telefono') }}" placeholder="Opcional">
                                        </div>
                                        @error('telefono')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email_empleado" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Correo Electrónico</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-end-0 text-secondary px-2">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">mail</span>
                                        </span>
                                        <input id="email_empleado" type="email" class="form-control border-start-0 py-2 form-control-sm @error('email_empleado') is-invalid @enderror" name="email_empleado" value="{{ old('email_empleado') }}" placeholder="ej: nombre@fundicion.com" required autocomplete="email">
                                    </div>
                                    @error('email_empleado')
                                        <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label for="cargo" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Cargo a desempeñar</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">work</span>
                                            </span>
                                            <input id="cargo" type="text" class="form-control border-start-0 py-2 form-control-sm @error('cargo') is-invalid @enderror" name="cargo" value="{{ old('cargo') }}" placeholder="ej: Analista" required>
                                        </div>
                                        @error('cargo')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="rol" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Rol en Sistema</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">verified_user</span>
                                            </span>
                                            <select id="rol" class="form-select border-start-0 py-2 form-control-sm @error('rol') is-invalid @enderror" name="rol" required>
                                                <option value="" disabled selected>Seleccione</option>
                                                <option value="Administrador" {{ old('rol') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                                <option value="Empleado" {{ old('rol') == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                                            </select>
                                        </div>
                                        @error('rol')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <label for="contrasena" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Contraseña</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">lock</span>
                                            </span>
                                            <input id="contrasena" type="password" class="form-control border-start-0 py-2 form-control-sm @error('contrasena') is-invalid @enderror" name="contrasena" placeholder="Mín. 8 caract." required autocomplete="new-password">
                                        </div>
                                        @error('contrasena')
                                            <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="contrasena-confirm" class="form-label fw-bold text-dark" style="font-size: 0.8rem;">Confirmar</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 text-secondary px-2">
                                                <span class="material-symbols-outlined" style="font-size: 18px;">lock_reset</span>
                                            </span>
                                            <input id="contrasena-confirm" type="password" class="form-control border-start-0 py-2 form-control-sm" name="contrasena_confirmation" placeholder="Repita clave" required autocomplete="new-password">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <button type="submit" class="btn gradient-button w-100 py-2 text-white fw-bold d-flex justify-content-center align-items-center rounded-3">
                                        <span class="me-2 tracking-widest">REGISTRAR EMPLEADO</span>
                                        <span class="material-symbols-outlined" style="font-size: 18px;">person_add</span>
                                    </button>
                                </div>
                            </form>

                            <div class="mt-4 pt-3 border-top text-center">
                                <p class="text-muted small mb-0">
                                    ¿Ya tiene una cuenta registrada?<br>
                                    <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold mt-1 d-inline-block">Volver a Iniciar Sesión</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-auto"></div> 
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>