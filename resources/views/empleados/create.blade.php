@extends('layouts.app')

@section('title', 'Registrar Usuario - Fundición Pacífico')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" class="text-decoration-none">Gestión de Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Registrar Nuevo</li>
                </ol>
            </nav>
            <h1 class="h3 mb-1 fw-bold text-dark">Registrar Nuevo Usuario / Empleado</h1>
            <p class="text-muted-custom mb-0">Crea las credenciales de acceso y asigna un rol dentro del sistema industrial.</p>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
            Volver al Listado
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">person_add</span>
                Datos del Personal
            </h5>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('empleados.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="nombres_empleado" class="form-label fw-semibold text-dark">Nombres</label>
                        <input type="text" class="form-control @error('nombres_empleado') is-invalid @enderror" id="nombres_empleado" name="nombres_empleado" value="{{ old('nombres_empleado') }}" placeholder="Ej. Juan Carlos" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('nombres_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="apellidos_empleado" class="form-label fw-semibold text-dark">Apellidos</label>
                        <input type="text" class="form-control @error('apellidos_empleado') is-invalid @enderror" id="apellidos_empleado" name="apellidos_empleado" value="{{ old('apellidos_empleado') }}" placeholder="Ej. Pérez Gómez" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('apellidos_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cedula" class="form-label fw-semibold text-dark">Cédula de Identidad</label>
                        <input type="text" class="form-control @error('cedula') is-invalid @enderror" id="cedula" name="cedula" value="{{ old('cedula') }}" placeholder="Ej. V-12345678" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('cedula')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label fw-semibold text-dark">Teléfono</label>
                        <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 0414-1234567" style="border-radius: 8px; padding: 10px 12px;">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email_empleado" class="form-label fw-semibold text-dark">Correo Electrónico (Usuario)</label>
                        <input type="email" class="form-control @error('email_empleado') is-invalid @enderror" id="email_empleado" name="email_empleado" value="{{ old('email_empleado') }}" placeholder="juan.perez@fundicionpacifico.com" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('email_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cargo" class="form-label fw-semibold text-dark">Cargo</label>
                        <select class="form-select @error('cargo') is-invalid @enderror" id="cargo" name="cargo" required style="border-radius: 8px; padding: 10px 12px;">
                            <option value="" selected disabled>Seleccione un cargo...</option>
                            <option value="Gerente" {{ old('cargo') == 'Gerente' ? 'selected' : '' }}>Gerente</option>
                            <option value="Analista de Compras" {{ old('cargo') == 'Analista de Compras' ? 'selected' : '' }}>Analista de Compras</option>
                            <option value="Evaluador de Calidad" {{ old('cargo') == 'Evaluador de Calidad' ? 'selected' : '' }}>Evaluador de Calidad</option>
                            <option value="Almacenista" {{ old('cargo') == 'Almacenista' ? 'selected' : '' }}>Almacenista</option>
                            <option value="Trabajador" {{ old('cargo') == 'Trabajador' ? 'selected' : '' }}>Trabajador</option>
                        </select>
                        @error('cargo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label fw-semibold text-dark">Rol del Sistema</label>
                        <select class="form-select @error('rol') is-invalid @enderror" id="rol" name="rol" required style="border-radius: 8px; padding: 10px 12px;">
                            <option value="" selected disabled>Seleccione un rol...</option>
                            <option value="Administrador" {{ old('rol') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                            <option value="Empleado" {{ old('rol') == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                        </select>
                        @error('rol')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 d-none d-md-block"></div>

                    <div class="col-md-6">
                        <label for="contrasena" class="form-label fw-semibold text-dark">Contraseña de Acceso</label>
                        <input type="password" class="form-control @error('contrasena') is-invalid @enderror" id="contrasena" name="contrasena" placeholder="Mínimo 8 caracteres" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('contrasena')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="contrasena_confirmation" class="form-label fw-semibold text-dark">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="contrasena_confirmation" name="contrasena_confirmation" placeholder="Repita la contraseña" required style="border-radius: 8px; padding: 10px 12px;">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 border-top mt-5 pt-4">
                    <a href="{{ route('empleados.index') }}" class="btn btn-light px-4 py-2 fw-medium text-secondary" style="border-radius: 8px;">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 fw-medium shadow-none" style="border-radius: 8px; background-color: var(--bs-primary); border-color: var(--bs-primary);">
                        <span class="material-symbols-outlined" style="font-size: 20px;">save</span>
                        Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection