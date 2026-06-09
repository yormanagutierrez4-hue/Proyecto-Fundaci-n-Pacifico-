@extends('layouts.app')

@section('title', 'Nuevo Proveedor - Fundición Pacífico')

@section('content')
    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-4" style="max-width: 1000px;">
            
            <div>
                <h1 class="fw-black mb-2" style="font-weight: 900; letter-spacing: -0.033em;">Registro de Nuevo Proveedor</h1>
                <p class="text-secondary fs-5">Portal de homologación y control para la cadena de suministro metalúrgico.</p>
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
                <form method="POST" action="{{ route('proveedores.store') }}" class="row g-0">
                    @csrf

                    <div class="card-header bg-body-tertiary p-4 border-bottom">
                        <h2 class="fs-4 fw-bold mb-1 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">business</span>
                            Información General de la Empresa
                        </h2>
                        <p class="text-secondary small mb-0">Identificación legal y especialización productiva.</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Razón Social <span class="text-danger">*</span></label>
                                <input type="text" name="razon_social" class="form-control form-control-lg fs-6" 
                                       placeholder="Nombre legal completo" value="{{ old('razon_social') }}" required>
                                @error('razon_social')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">RIF <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="rif_letra" class="form-select form-select-lg fs-6" style="max-width: 80px;" required>
                                        <option value="J" {{ old('rif_letra') == 'J' ? 'selected' : '' }}>J</option>
                                        <option value="G" {{ old('rif_letra') == 'G' ? 'selected' : '' }}>G</option>
                                        <option value="V" {{ old('rif_letra') == 'V' ? 'selected' : '' }}>V</option>
                                        <option value="E" {{ old('rif_letra') == 'E' ? 'selected' : '' }}>E</option>
                                    </select>
                                    <input type="text" name="rif_numero" class="form-control form-control-lg fs-6" 
                                           placeholder="123456780" value="{{ old('rif_numero') }}" 
                                           pattern="\d+" title="Solo números" required>
                                </div>
                                @error('rif')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-secondary">Seleccione letra e ingrese números sin guiones.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Teléfono <span class="text-danger">*</span></label>
                                <input type="text" name="telefono_proveedor" class="form-control form-control-lg fs-6" 
                                       placeholder="Ej: 0212-5551234" value="{{ old('telefono_proveedor') }}" required>
                                @error('telefono_proveedor')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="correo_proveedor" class="form-control form-control-lg fs-6" 
                                       placeholder="contacto@empresa.com" value="{{ old('correo_proveedor') }}" required>
                                @error('correo_proveedor')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Dirección <span class="text-danger">*</span></label>
                                <textarea name="direccion" class="form-control" rows="2" 
                                          placeholder="Dirección fiscal completa" required>{{ old('direccion') }}</textarea>
                                @error('direccion')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- MATERIALES ESPECÍFICOS Y PRECIOS --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Materiales Disponibles y Precios <span class="text-danger">*</span></label>
                                <div class="row g-3">
                                    @foreach($materiales as $material)
                                        <div class="col-md-6">
                                            <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input" type="checkbox" name="materiales[]" value="{{ $material->id }}" id="material_{{ $material->id }}" {{ in_array($material->id, old('materiales', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-medium" for="material_{{ $material->id }}">
                                                        {{ $material->nombre_material }} <small class="text-muted">({{ $material->marca ?: 'Sin marca' }})</small>
                                                    </label>
                                                </div>
                                                <div class="input-group input-group-sm" style="width: 140px;">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" step="0.01" name="precios[{{ $material->id }}]" class="form-control" placeholder="0.00" value="{{ old('precios.'.$material->id) }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('materiales')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            
                        </div>
                    </div>
                    
                    <div class="card-footer bg-body-tertiary p-4 d-flex justify-content-between align-items-center border-top">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-link text-secondary text-decoration-none fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">arrow_back</span> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                            Registrar Proveedor <span class="material-symbols-outlined fs-5">save</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="alert alert-primary d-flex align-items-start gap-3 border-primary-subtle bg-primary-subtle" role="alert">
                <span class="material-symbols-outlined fs-2 text-primary">info</span>
                <div>
                    <h6 class="alert-heading fw-bold text-primary mb-1">Formato del RIF</h6>
                    <p class="mb-0 text-primary opacity-75 small">Debe comenzar con J-, G- o V-, seguido de 8 dígitos, un guión y un dígito verificador (ej: J-12345678-0).</p>
                </div>
            </div>
        </div>
    </main>
@endsection