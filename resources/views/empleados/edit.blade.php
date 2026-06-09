@extends('layouts.app')

@section('title', 'Editar Usuario - Fundición Pacífico')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" class="text-decoration-none">Gestión de Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar Usuario</li>
                </ol>
            </nav>
            <h1 class="h3 mb-1 fw-bold text-dark">Modificar Usuario / Empleado</h1>
            <p class="text-muted-custom mb-0">Actualiza los datos del personal o modifica sus permisos de acceso.</p>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
            Volver al Listado
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">edit_square</span>
                Actualizar Datos de {{ $empleado->nombres_empleado }}
            </h5>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Directiva obligatoria de Laravel para actualizaciones --}}

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="nombres_empleado" class="form-label fw-semibold text-dark">Nombres</label>
                        <input type="text" class="form-control @error('nombres_empleado') is-invalid @enderror" id="nombres_empleado" name="nombres_empleado" value="{{ old('nombres_empleado', $empleado->nombres_empleado) }}" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('nombres_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="apellidos_empleado" class="form-label fw-semibold text-dark">Apellidos</label>
                        <input type="text" class="form-control @error('apellidos_empleado') is-invalid @enderror" id="apellidos_empleado" name="apellidos_empleado" value="{{ old('apellidos_empleado', $empleado->apellidos_empleado) }}" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('apellidos_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cedula" class="form-label fw-semibold text-dark">Cédula de Identidad</label>
                        <input type="text" class="form-control @error('cedula') is-invalid @enderror" id="cedula" name="cedula" value="{{ old('cedula', $empleado->cedula) }}" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('cedula')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label fw-semibold text-dark">Teléfono</label>
                        <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono', $empleado->telefono) }}" style="border-radius: 8px; padding: 10px 12px;">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email_empleado" class="form-label fw-semibold text-dark">Correo Electrónico (Usuario)</label>
                        <input type="email" class="form-control @error('email_empleado') is-invalid @enderror" id="email_empleado" name="email_empleado" value="{{ old('email_empleado', $empleado->email_empleado) }}" required style="border-radius: 8px; padding: 10px 12px;">
                        @error('email_empleado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cargo" class="form-label fw-semibold text-dark">Cargo</label>
                        <select class="form-select @error('cargo') is-invalid @enderror" id="cargo" name="cargo" required style="border-radius: 8px; padding: 10px 12px;">
                            @php $cargoActual = old('cargo', $empleado->cargo); @endphp
                            <option value="Gerente" {{ $cargoActual == 'Gerente' ? 'selected' : '' }}>Gerente</option>
                            <option value="Analista de Compras" {{ $cargoActual == 'Analista de Compras' ? 'selected' : '' }}>Analista de Compras</option>
                            <option value="Evaluador de Calidad" {{ $cargoActual == 'Evaluador de Calidad' ? 'selected' : '' }}>Evaluador de Calidad</option>
                            <option value="Almacenista" {{ $cargoActual == 'Almacenista' ? 'selected' : '' }}>Almacenista</option>
                            <option value="Trabajador" {{ $cargoActual == 'Trabajador' ? 'selected' : '' }}>Trabajador</option>
                        </select>
                        @error('cargo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label fw-semibold text-dark">Rol del Sistema</label>
                        <select class="form-select @error('rol') is-invalid @enderror" id="rol" name="rol" required style="border-radius: 8px; padding: 10px 12px;">
                            @php $rolActual = old('rol', $empleado->rol); @endphp
                            <option value="Administrador" {{ $rolActual == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                            <option value="Empleado" {{ $rolActual == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                        </select>
                        @error('rol')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-12 my-2">
                        <div class="p-3 bg-light rounded-3 border-start border-primary border-3">
                            <p class="small text-secondary mb-0"><strong>Nota sobre seguridad:</strong> Deje los campos de contraseña vacíos si no desea cambiar la clave actual del usuario.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="contrasena" class="form-label fw-semibold text-dark">Nueva Contraseña de Acceso</label>
                        <input type="password" class="form-control @error('contrasena') is-invalid @enderror" id="contrasena" name="contrasena" placeholder="Llenar solo si desea cambiarla" style="border-radius: 8px; padding: 10px 12px;">
                        @error('contrasena')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="contrasena_confirmation" class="form-label fw-semibold text-dark">Confirmar Nueva Contraseña</label>
                        <input type="password" class="form-control" id="contrasena_confirmation" name="contrasena_confirmation" placeholder="Repita la nueva contraseña" style="border-radius: 8px; padding: 10px 12px;">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 border-top mt-5 pt-4">
                    <a href="{{ route('empleados.index') }}" class="btn btn-light px-4 py-2 fw-medium text-secondary" style="border-radius: 8px;">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 fw-medium shadow-none" style="border-radius: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">refresh</span>
                        Actualizar Empleado
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection