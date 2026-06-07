@extends('layouts.app')

@section('title', 'Proveedores - Fundición Pacífico')

@section('content')
    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-4" style="max-width: 1200px;">
            
            <div>
                <h1 class="fw-black mb-2" style="font-weight: 900; letter-spacing: -0.033em;">Proveedores Registrados</h1>
                <p class="text-secondary fs-5">Portal de homologación y control para la cadena de suministro metalúrgico.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-body-tertiary p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h2 class="fs-4 fw-bold mb-1 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">list_alt</span>
                            Listado de Proveedores
                        </h2>
                        <p class="text-secondary small mb-0">Detalles de los proveedores activos en el sistema.</p>
                    </div>
                    <a href="{{ route('proveedores.create') }}" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">add</span> Nuevo Proveedor
                    </a>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-4">ID</th>
                                    <th scope="col">Razón Social</th>
                                    <th scope="col">Teléfono</th>
                                    <th scope="col">Correo</th>
                                    <th scope="col">RIF</th>
                                    <th scope="col">Dirección</th>
                                    <th scope="col">Tipo de Material</th>
                                    <th scope="col">Materiales Específicos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proveedores as $proveedor)
                                <tr>
                                    <td class="px-4 fw-medium">{{ $proveedor->ID_proveedor }}</td>
                                    <td>{{ $proveedor->razon_social }}</td>
                                    <td>{{ $proveedor->telefono_proveedor }}</td>
                                    <td>{{ $proveedor->correo_proveedor }}</td>
                                    <td>{{ $proveedor->rif }}</td>
                                    <td>{{ $proveedor->direccion }}</td>
                                    <td>{{ $proveedor->tipo_material }}</td>
                                    <td>
                                        @if($proveedor->materiales->count())
                                            @foreach($proveedor->materiales as $material)
                                                {{ $material->nombre_material }}{{ !$loop->last ? ', ' : '' }}
                                            @endforeach
                                        @else
                                            No asignado
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-secondary">
                                        <span class="material-symbols-outlined fs-1">inbox</span><br>
                                        No hay proveedores registrados.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer bg-body-tertiary p-3 d-flex justify-content-between align-items-center border-top">
                    <div class="text-secondary small">
                        Mostrando {{ $proveedores->count() }} registros
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection