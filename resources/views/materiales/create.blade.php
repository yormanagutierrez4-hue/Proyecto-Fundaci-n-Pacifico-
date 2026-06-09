@extends('layouts.app')

@section('title', 'Nuevo Material - Fundición Pacífico')

@section('content')
    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-4" style="max-width: 1000px;">
            
            <div>
                <h1 class="fw-black mb-2" style="font-weight: 900; letter-spacing: -0.033em;">Registro de Nuevo Material</h1>
                <p class="text-secondary fs-5">Catálogo de insumos y especificaciones técnicas para la producción.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> Por favor corrige los siguientes campos:
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 overflow-hidden">
                <form method="POST" action="{{ route('materiales.store') }}" class="row g-0">
                    @csrf

                    <div class="card-header bg-body-tertiary p-4 border-bottom">
                        <h2 class="fs-4 fw-bold mb-1 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">category</span>
                            Especificaciones del Insumo
                        </h2>
                        <p class="text-secondary small mb-0">Detalles técnicos y categorización del nuevo material.</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre del Material <span class="text-danger">*</span></label>
                                <input type="text" name="nombre_material" class="form-control form-control-lg fs-6" 
                                       placeholder="Ej. Tubo de Cobre" value="{{ old('nombre_material') }}" required>
                                @error('nombre_material')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Marca <span class="text-danger">*</span></label>
                                <input type="text" name="marca" class="form-control form-control-lg fs-6" 
                                       placeholder="Ej. Fundición Pacífico" value="{{ old('marca') }}" required>
                                @error('marca')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Modelo <span class="text-danger">*</span></label>
                                <input type="text" name="modelo" class="form-control form-control-lg fs-6" 
                                       placeholder="Ej. A1-X" value="{{ old('modelo') }}" required>
                                @error('modelo')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Unidad de Medida <span class="text-danger">*</span></label>
                                <select name="unidad_medida" class="form-select form-select-lg fs-6" required>
                                    <option value="" disabled {{ old('unidad_medida') ? '' : 'selected' }}>Seleccione una unidad...</option>
                                    <option value="Piezas" {{ old('unidad_medida') == 'Piezas' ? 'selected' : '' }}>Piezas</option>
                                    <option value="Metros" {{ old('unidad_medida') == 'Metros' ? 'selected' : '' }}>Metros</option>
                                    <option value="Litros" {{ old('unidad_medida') == 'Litros' ? 'selected' : '' }}>Litros</option>
                                    <option value="Cajas" {{ old('unidad_medida') == 'Cajas' ? 'selected' : '' }}>Cajas</option>
                                    <option value="Kilos" {{ old('unidad_medida') == 'Kilos' ? 'selected' : '' }}>Kilos</option>
                                </select>
                                @error('unidad_medida')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                        </div>
                    </div>
                    
                    <div class="card-footer bg-body-tertiary p-4 d-flex justify-content-between align-items-center border-top">
                        <a href="{{ route('proveedores.create') }}" class="btn btn-link text-secondary text-decoration-none fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">arrow_back</span> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                            Guardar Material <span class="material-symbols-outlined fs-5">save</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="alert alert-primary d-flex align-items-start gap-3 border-primary-subtle bg-primary-subtle" role="alert">
                <span class="material-symbols-outlined fs-2 text-primary">tips_and_updates</span>
                <div>
                    <h6 class="alert-heading fw-bold text-primary mb-1">Estandarización de Nombres</h6>
                    <p class="mb-0 text-primary opacity-75 small">Procura utilizar nombres descriptivos y genéricos para los materiales, dejando los detalles específicos para los campos de "Marca" y "Modelo" para evitar la duplicidad de insumos en el sistema.</p>
                </div>
            </div>
        </div>
    </main>
@endsection