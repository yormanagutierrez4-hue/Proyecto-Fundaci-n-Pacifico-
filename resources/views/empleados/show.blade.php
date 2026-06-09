@extends('layouts.app')

@section('title', 'Detalles del Empleado - Fundición Pacífico')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}" class="text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" class="text-decoration-none">Gestión de Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ficha del Empleado</li>
                </ol>
            </nav>
            <h1 class="h3 mb-1 fw-bold text-dark">Ficha Técnica del Personal</h1>
            <p class="text-muted-custom mb-0">Información detallada y credenciales asignadas al trabajador.</p>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
            Volver al Listado
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">badge</span>
                {{ $empleado->nombres_empleado }} {{ $empleado->apellidos_empleado }}
            </h5>
            <span class="badge {{ $empleado->rol == 'Administrador' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }} px-3 py-2 fs-6" style="border-radius: 6px;">
                {{ $empleado->rol }}
            </span>
        </div>
        
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4 border-end-md">
                    <label class="text-muted small fw-semibold text-uppercase">Cédula de Identidad</label>
                    <p class="fs-5 fw-bold text-dark mb-0">{{ $empleado->cedula }}</p>
                </div>

                <div class="col-md-4 border-end-md">
                    <label class="text-muted small fw-semibold text-uppercase">Cargo Actual</label>
                    <p class="fs-5 fw-bold text-dark mb-0">{{ $empleado->cargo }}</p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small fw-semibold text-uppercase">Teléfono de Contacto</label>
                    <p class="fs-5 fw-bold text-dark mb-0">{{ $empleado->telefono ?? 'No registrado' }}</p>
                </div>

                <div class="col-12"><hr class="my-2 text-muted opacity-25"></div>

                <div class="col-md-6">
                    <label class="text-muted small fw-semibold text-uppercase">Correo Electrónico (Usuario)</label>
                    <p class="fs-5 text-dark mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-secondary" style="font-size: 18px;">mail</span>
                        {{ $empleado->email_empleado }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small fw-semibold text-uppercase">Fecha de Registro en Sistema</label>
                    <p class="fs-5 text-dark mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-secondary" style="font-size: 18px;">calendar_today</span>
                        {{ $empleado->created_at->format('d/m/Y h:i A') }}
                    </p>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 border-top mt-5 pt-4">
                <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center gap-2 px-4 py-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                    Eliminar del Sistema
                </button>

                <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 fw-medium shadow-none" style="border-radius: 8px;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">edit</span>
                    Editar Información
                </a>
            </div>
        </div>
    </div>
</div>

@include('empleados.partials.delete-modal', ['empleado' => $empleado])

@endsection