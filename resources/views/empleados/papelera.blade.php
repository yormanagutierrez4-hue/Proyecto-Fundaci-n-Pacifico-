@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-danger fw-bold mb-1">Papelera de Reciclaje</h2>
            <p class="text-muted-custom small mb-0">Empleados desincorporados del sistema</p>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary rounded-4 shadow-sm d-flex align-items-center gap-2">
            <span class="material-symbols-outlined">arrow_back</span>
            Volver al Listado
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="card bg-white border-custom rounded-4 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light-custom text-main border-bottom fw-semibold">
                    <tr>
                        <th class="py-3">Cédula</th>
                        <th class="py-3 text-start">Nombre Completo</th>
                        <th class="py-3">Eliminado el</th>
                        <th class="py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleadosEliminados as $empleado)
                        <tr class="border-bottom">
                            <td>{{ $empleado->cedula }}</td>
                            <td class="text-start fw-medium">{{ $empleado->nombres_empleado }} {{ $empleado->apellidos_empleado }}</td>
                            <td>{{ $empleado->deleted_at->format('d/m/Y h:i A') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Botón Restaurar --}}
                                    <form action="{{ route('empleados.restaurar', $empleado->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-3 d-inline-flex px-3 py-2" title="Restaurar al sistema">
                                            <span class="material-symbols-outlined fs-6 me-1">restore</span> Restaurar
                                        </button>
                                    </form>

                                    {{-- Botón Eliminar Físicamente --}}
                                    <form action="{{ route('empleados.destruir', $empleado->id) }}" method="POST" onsubmit="return confirm('¿Seguro? Esto borrará al empleado de la base de datos para siempre.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-3 d-inline-flex px-3 py-2" title="Eliminar para siempre">
                                            <span class="material-symbols-outlined fs-6 me-1">delete_forever</span> Destruir
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-muted">La papelera está vacía.</td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection