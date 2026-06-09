@extends('layouts.app') {{-- Reemplaza 'layouts.app' por el nombre real de tu layout de cabecera si es diferente --}}

@section('title', 'Mi Perfil - Fundición Pacífico')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <h1 class="h3 mb-1 fw-bold text-dark">Mi Perfil</h1>
                    <p class="text-muted-custom mb-0">Visualiza la información de tu cuenta en el sistema.</p>
                </div>
                <div>
                    <a href="{{ url('/inicio') }}" class="btn btn-light border d-flex align-items-center gap-2 shadow-sm text-dark">
                        <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
                        Volver
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden text-center p-4 bg-white">
                <div class="my-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($empleado->nombres_empleado . ' ' . $empleado->apellidos_empleado) }}&background=137fec&color=ffffff&size=128" 
                         alt="Foto de Perfil" 
                         class="rounded-circle border border-4 border-white shadow-sm"
                         width="128" 
                         height="128">
                </div>
                <h4 class="fw-bold text-dark mb-1">{{ $empleado->nombres_empleado }} {{ $empleado->apellidos_empleado }}</h4>
                <p class="text-muted-custom mb-3">{{ $empleado->cargo }}</p>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-primary-light rounded-pill text-primary fw-medium mx-auto" style="font-size: 14px;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">verified_user</span>
                    {{ $empleado->rol }}
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">Información Personal</h5>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-primary-light text-primary">
                                <span class="material-symbols-outlined">badge</span>
                            </div>
                            <div>
                                <span class="d-block text-muted-custom text-uppercase fw-bold" style="letter-spacing: 0.05em; font-size: 11px;">Cédula de Identidad</span>
                                <span class="fs-6 fw-semibold text-dark">{{ $empleado->cedula }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-primary-light text-primary">
                                <span class="material-symbols-outlined">mail</span>
                            </div>
                            <div>
                                <span class="d-block text-muted-custom text-uppercase fw-bold" style="letter-spacing: 0.05em; font-size: 11px;">Correo Electrónico</span>
                                <span class="fs-6 fw-semibold text-dark">{{ $empleado->email_empleado }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-primary-light text-primary">
                                <span class="material-symbols-outlined">call</span>
                            </div>
                            <div>
                                <span class="d-block text-muted-custom text-uppercase fw-bold" style="letter-spacing: 0.05em; font-size: 11px;">Teléfono de Contacto</span>
                                <span class="fs-6 fw-semibold text-dark">{{ $empleado->telefono ?? 'No registrado' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-primary-light text-primary">
                                <span class="material-symbols-outlined">calendar_today</span>
                            </div>
                            <div>
                                <span class="d-block text-muted-custom text-uppercase fw-bold" style="letter-spacing: 0.05em; font-size: 11px;">Miembro Desde</span>
                                <span class="fs-6 fw-semibold text-dark">{{ $empleado->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection