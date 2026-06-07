@extends('layouts.app') @section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Registrar Nuevo Material</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('materiales.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nombre del Material <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_material" class="form-control" required placeholder="Ej. Tubo de Cobre">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Marca <span class="text-danger">*</span></label>
                        <input type="text" name="marca" class="form-control" required placeholder="Ej. Fundición Pacífico">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Modelo <span class="text-danger">*</span></label>
                        <input type="text" name="modelo" class="form-control" required placeholder="Ej. A1-X">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Unidad de Medida <span class="text-danger">*</span></label>
                        <select name="unidad_medida" class="form-select" required>
                            <option value="">Seleccione una unidad...</option>
                            <option value="Piezas">Piezas</option>
                            <option value="Metros">Metros</option>
                            <option value="Litros">Litros</option>
                            <option value="Cajas">Cajas</option>
                            <option value="Kilos">Kilos</option>
                        </select>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success">Guardar Material</button>
                    <a href="{{ route('proveedores.create') }}" class="btn btn-secondary">Volver a Proveedores</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection