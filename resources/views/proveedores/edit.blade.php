@extends('layouts.app') @section('content')
<div class="container px-2 mt-4 mb-4">
    <div class="card bg-white border-custom rounded-4 shadow-sm">
        <div class="card-header bg-white border-bottom border-custom pb-0 pt-3">
            <h5 class="fw-bold text-main">Editar Proveedor: {{ $proveedor->razon_social }}</h5>
        </div>
        <div class="card-body mt-2">
            
            <form action="{{ route('proveedores.update', $proveedor->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="row g-3">
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted-custom">Razón Social</label>
                        <input type="text" name="razon_social" class="form-control border-custom" value="{{ old('razon_social', $proveedor->razon_social) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted-custom">RIF</label>
                        <input type="text" name="rif" class="form-control border-custom bg-light" value="{{ old('rif', $proveedor->rif) }}" readonly>
                        <small class="text-muted" style="font-size: 12px;">Por seguridad, el RIF no se puede editar.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted-custom">Teléfono</label>
                        <input type="text" name="telefono_proveedor" class="form-control border-custom" value="{{ old('telefono_proveedor', $proveedor->telefono_proveedor) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted-custom">Correo Electrónico</label>
                        <input type="email" name="correo_proveedor" class="form-control border-custom" value="{{ old('correo_proveedor', $proveedor->correo_proveedor) }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-muted-custom">Localización / Dirección</label>
                        <textarea name="direccion" class="form-control border-custom" rows="2" required>{{ old('direccion', $proveedor->direccion) }}</textarea>
                    </div>

                    <div class="col-md-12 mt-4">
                        <label class="form-label fw-bold text-muted-custom">Materiales que provee</label>
                        <div class="border border-custom rounded-3 p-3 bg-light-custom d-flex flex-wrap gap-4">
                            @foreach($materiales as $material)
                                <div class="form-check">
                                    <input class="form-check-input border-custom" type="checkbox" name="materiales[]" value="{{ $material->id }}" id="mat_{{ $material->id }}"
                                        {{ in_array($material->id, old('materiales', $proveedor->materiales->pluck('id')->toArray())) ? 'checked' : '' }}>
                                    <label class="form-check-label text-sm mt-1" for="mat_{{ $material->id }}">
                                        {{ $material->nombre_material }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary bg-main border-0 rounded-3 px-4">Guardar Cambios</button>
                        <a href="{{ route('proveedores.index') }}" class="btn btn-light border-custom rounded-3 px-4">Cancelar</a>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
@endsection