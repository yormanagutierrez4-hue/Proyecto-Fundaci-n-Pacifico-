@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-main fw-bold mb-1">Gestión de Empleados</h2>
            <p class="text-muted-custom small mb-0">Personal administrativo autorizado para la Fundición Pacífico</p>
        </div>
        
        {{-- Botones exclusivos del Administrador --}}
        @if(auth()->user()->rol === 'Administrador')
            <div class="d-flex gap-2">
                <a href="{{ route('empleados.papelera') }}" class="btn btn-outline-danger rounded-4 shadow-sm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">delete</span>
                    Papelera
                </a>
                <a href="{{ route('empleados.create') }}" class="btn btn-primary rounded-4 shadow-sm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">add</span>
                    Nuevo Empleado
                </a>
            </div>
        @endif
    </div>

    {{-- Alertas de Éxito o Error --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- PANEL DE FILTROS AVANZADOS --}}
    <div class="card bg-white border-custom rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('empleados.index') }}" method="GET" class="row g-2 align-items-center">
                {{-- Filtro de Texto --}}
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light-custom border-custom text-muted-custom rounded-start-4">
                            <span class="material-symbols-outlined fs-5">search</span>
                        </span>
                        <input type="text" name="search" class="form-control border-custom bg-light-custom rounded-end-4" placeholder="Buscar por nombre o correo..." value="{{ $search }}">
                    </div>
                </div>

                {{-- Filtro de Cargo --}}
                <div class="col-md-3">
                    <select name="cargo" class="form-select border-custom bg-light-custom rounded-4">
                        <option value="">-- Todos los Cargos --</option>
                        <option value="Gerente" {{ $cargo == 'Gerente' ? 'selected' : '' }}>Gerente</option>
                        <option value="Analista de Compras" {{ $cargo == 'Analista de Compras' ? 'selected' : '' }}>Analista de Compras</option>
                        <option value="Evaluador de Calidad" {{ $cargo == 'Evaluador de Calidad' ? 'selected' : '' }}>Evaluador de Calidad</option>
                        <option value="Almacenista" {{ $cargo == 'Almacenista' ? 'selected' : '' }}>Almacenista</option>
                        <option value="Trabajador" {{ $cargo == 'Trabajador' ? 'selected' : '' }}>Trabajador</option>
                    </select>
                </div>

                {{-- Filtro de Rol --}}
                <div class="col-md-3">
                    <select name="rol" class="form-select border-custom bg-light-custom rounded-4">
                        <option value="">-- Todos los Roles --</option>
                        <option value="Administrador" {{ $rol == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="Empleado" {{ $rol == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                    </select>
                </div>

                {{-- Botones de Filtrar y Limpiar --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary rounded-4 w-100">Filtrar</button>
                    <a href="{{ route('empleados.index') }}" class="btn btn-light border-custom rounded-4 text-muted" title="Limpiar Filtros">
                        <span class="material-symbols-outlined fs-5 pt-1">restart_alt</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light-custom text-main border-bottom border-custom fw-semibold">
                    <tr>
                        <th class="py-3">ID</th>
                        <th class="py-3 text-start">Nombre Completo</th>
                        <th class="py-3">Correo Electrónico</th>
                        <th class="py-3">Cargo</th>
                        <th class="py-3">Rol</th>
                        <th class="py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                        <tr class="border-bottom border-custom">
                            <td class="text-muted-custom font-monospace">#{{ $empleado->id }}</td>
                            <td class="text-start fw-medium text-dark">
                                {{ $empleado->nombres_empleado }} {{ $empleado->apellidos_empleado }}
                            </td>
                            <td>{{ $empleado->email_empleado }}</td>
                            <td>
                                <span class="badge bg-light-custom text-main border border-custom px-3 py-2 rounded-pill small">
                                    {{ $empleado->cargo }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $empleado->rol == 'Administrador' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }} px-2 py-1 small rounded">
                                    {{ $empleado->rol }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-sm btn-light border-custom rounded-3 text-muted-custom p-2 d-inline-flex" data-bs-toggle="modal" data-bs-target="#showModal{{ $empleado->id }}" title="Ver Ficha">
                                        <span class="material-symbols-outlined fs-5">visibility</span>
                                    </button>

                                    @if(auth()->user()->rol === 'Administrador')
                                        <button type="button" class="btn btn-sm btn-light border-custom rounded-3 text-main p-2 d-inline-flex" data-bs-toggle="modal" data-bs-target="#editModal{{ $empleado->id }}" title="Editar">
                                            <span class="material-symbols-outlined fs-5">edit</span>
                                        </button>

                                        <button type="button" class="btn btn-sm btn-light border-custom rounded-3 text-danger p-2 d-inline-flex" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $empleado->id }}" title="Eliminar">
                                            <span class="material-symbols-outlined fs-5">delete</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL: VER FICHA --}}
                        <div class="modal fade" id="showModal{{ $empleado->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-bottom p-4">
                                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">badge</span>
                                            Ficha del Empleado
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4 text-start">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Nombres</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->nombres_empleado }}</p>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Apellidos</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->apellidos_empleado }}</p>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Cédula</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->cedula }}</p>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Teléfono</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->telefono ?? 'No registrado' }}</p>
                                            </div>
                                            <div class="col-12">
                                                <label class="text-muted small fw-semibold text-uppercase">Correo Electrónico</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->email_empleado }}</p>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Cargo</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->cargo }}</p>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted small fw-semibold text-uppercase">Rol de Sistema</label>
                                                <p class="text-dark fw-medium mb-0">{{ $empleado->rol }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-secondary rounded-3 w-100" data-bs-dismiss="modal">Cerrar Ficha</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->rol === 'Administrador')
                            {{-- MODAL: EDITAR --}}
                            <div class="modal fade" id="editModal{{ $empleado->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom p-4">
                                                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                                                    <span class="material-symbols-outlined text-primary">edit_square</span>
                                                    Modificar Datos de Personal
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Nombres</label>
                                                        <input type="text" class="form-control rounded-3" name="nombres_empleado" value="{{ $empleado->nombres_empleado }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Apellidos</label>
                                                        <input type="text" class="form-control rounded-3" name="apellidos_empleado" value="{{ $empleado->apellidos_empleado }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Cédula de Identidad</label>
                                                        <input type="text" class="form-control rounded-3" name="cedula" value="{{ $empleado->cedula }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Teléfono</label>
                                                        <input type="text" class="form-control rounded-3" name="telefono" value="{{ $empleado->telefono }}">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold text-dark">Correo Electrónico (Usuario)</label>
                                                        <input type="email" class="form-control rounded-3" name="email_empleado" value="{{ $empleado->email_empleado }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Cargo</label>
                                                        <select class="form-select rounded-3" name="cargo" required>
                                                            <option value="Gerente" {{ $empleado->cargo == 'Gerente' ? 'selected' : '' }}>Gerente</option>
                                                            <option value="Analista de Compras" {{ $empleado->cargo == 'Analista de Compras' ? 'selected' : '' }}>Analista de Compras</option>
                                                            <option value="Evaluador de Calidad" {{ $empleado->cargo == 'Evaluador de Calidad' ? 'selected' : '' }}>Evaluador de Calidad</option>
                                                            <option value="Almacenista" {{ $empleado->cargo == 'Almacenista' ? 'selected' : '' }}>Almacenista</option>
                                                            <option value="Trabajador" {{ $empleado->cargo == 'Trabajador' ? 'selected' : '' }}>Trabajador</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark">Rol del Sistema</label>
                                                        <select class="form-select rounded-3" name="role" required>
                                                            <option value="Administrador" {{ $empleado->rol == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                                            <option value="Empleado" {{ $empleado->rol == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mt-3">
                                                        <p class="small text-muted mb-2"><em>* Deje la contraseña en blanco si no desea modificarla.</em></p>
                                                        <label class="form-label fw-semibold text-dark">Nueva Contraseña</label>
                                                        <input type="password" class="form-control rounded-3" name="contrasena" placeholder="Mínimo 8 caracteres">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2 justify-content-end">
                                                <button type="button" class="btn btn-light text-secondary px-4 rounded-3" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary px-4 rounded-3">Actualizar Cambios</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- MODAL: ELIMINAR (Hacia Papelera) --}}
                            <div class="modal fade" id="deleteModal{{ $empleado->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pt-4 px-4 pb-2">
                                            <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                                                <span class="material-symbols-outlined text-danger" style="font-size: 28px;">warning</span>
                                                ¿Enviar a la papelera?
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4 text-start text-secondary">
                                            Estás a punto de desincorporar de forma temporal a <strong>{{ $empleado->nombres_empleado }} {{ $empleado->apellidos_empleado }}</strong>. Podrás restaurar su registro o eliminarlo definitivamente desde el módulo de la <strong>Papelera</strong>.
                                        </div>
                                        <div class="modal-footer border-0 pb-4 px-4 pt-2 d-flex gap-2 justify-content-end">
                                            <button type="button" class="btn btn-light text-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                                            <form action="{{ route('empleados.destroy', $empleado->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger px-4 rounded-3">Enviar a Papelera</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-muted-custom">
                                <span class="material-symbols-outlined fs-1 d-block mb-2">person_search</span>
                                No se encontraron empleados con los filtros aplicados.
                            </td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
        
        @if($empleados->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{-- Mantenemos los filtros activos en la paginación --}}
                {{ $empleados->appends(['search' => $search, 'cargo' => $cargo, 'rol' => $rol])->links() }}
            </div>
        @endif
    </div>
</div>
@endsection