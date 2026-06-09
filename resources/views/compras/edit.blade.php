@extends('layouts.app')

@section('title', 'Editar Orden de Compra - Fundición Pacífico')

@section('content')
<div class="container-fluid animate-fade-in">
    
    <div class="mb-4">
        <a href="{{ route('ordenes.index') }}" class="btn btn-link text-secondary p-0 d-inline-flex align-items-center gap-1 text-decoration-none small fw-semibold">
            <span class="material-symbols-outlined fs-6">arrow_back</span> Volver al listado
        </a>
        <h1 class="fw-black text-dark m-0 mt-2" style="font-size: 1.85rem; letter-spacing: -0.02em;">
            Editar Orden: <span class="text-primary">{{ $orden->codigo_orden }}</span>
        </h1>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm mb-4">
            <p class="fw-bold mb-1">Por favor corrige los siguientes errores:</p>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ordenes.update', $orden->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-light-subtle rounded-3 shadow-sm bg-white p-4 h-100">
                    <h3 class="fw-bold text-dark mb-4 style-title" style="font-size: 1.15rem;">Datos de Cabecera</h3>
                    
                    <div class="mb-3">
                        <label for="proveedor_id" class="form-label text-secondary small fw-bold">Proveedor</label>
                        <select name="proveedor_id" id="proveedor_id" class="form-select rounded-2" required>
                            <option value="">Seleccione un proveedor</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" {{ old('proveedor_id', $orden->proveedor_id) == $proveedor->id ? 'selected' : '' }}>
                                    {{ $proveedor->razon_social }} (RIF: {{ $proveedor->rif }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_emision" class="form-label text-secondary small fw-bold">Fecha de Emisión</label>
                        <input type="date" name="fecha_emision" id="fecha_emision" class="form-control rounded-2" value="{{ old('fecha_emision', \Carbon\Carbon::parse($orden->fecha_emision)->format('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="estado_orden" class="form-label text-secondary small fw-bold">Estado de la Orden</label>
                        <select name="estado_orden" id="estado_orden" class="form-select rounded-2 fw-semibold" required>
                            <option value="Emitida" {{ old('estado_orden', $orden->estado_orden) == 'Emitida' ? 'selected' : '' }}>Emitida</option>
                            <option value="Aprobada" {{ old('estado_orden', $orden->estado_orden) == 'Aprobada' ? 'selected' : '' }}>Aprobada</option>
                            <option value="Denegada" {{ old('estado_orden', $orden->estado_orden) == 'Denegada' ? 'selected' : '' }}>Denegada</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="documentacion_tecnica" class="form-label text-secondary small fw-bold">Documentación Técnica (PDF, ZIP, STEP)</label>
                        <input type="file" name="documentacion_tecnica" id="documentacion_tecnica" class="form-control rounded-2" accept=".pdf,.zip,.step">
                        @if($orden->documentacion_tecnica)
                            <div class="mt-2 d-flex align-items-center gap-1 small">
                                <span class="material-symbols-outlined text-primary fs-6">description</span>
                                <a href="{{ asset('storage/' . $orden->documentacion_tecnica) }}" target="_blank" class="text-decoration-none fw-medium">Ver archivo técnico actual</a>
                            </div>
                        @endif
                    </div>

                    <div class="mb-0">
                        <label for="terminos_condiciones" class="form-label text-secondary small fw-bold">Términos y Cláusulas Comerciales</label>
                        <textarea name="terminos_condiciones" id="terminos_condiciones" class="form-control rounded-2 small" rows="4" placeholder="Escriba aquí los acuerdos de entrega, penalizaciones, etc...">{{ old('terminos_condiciones', $orden->terminos_condiciones) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-light-subtle rounded-3 shadow-sm bg-white p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-dark m-0" style="font-size: 1.15rem;">Materiales y Suministros</h3>
                        <button type="button" id="btn-add-item" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 fw-bold rounded-2">
                            <span class="material-symbols-outlined fs-6">add</span> Agregar Ítems
                        </button>
                    </div>

                    <div class="table-responsive flex-grow-1">
                        <table class="table align-middle" id="table-items">
                            <thead class="table-light border-bottom small">
                                <tr>
                                    <th class="text-secondary fw-bold" style="width: 50%;">Material / Materia Prima</th>
                                    <th class="text-secondary fw-bold text-end" style="width: 20%;">Cantidad</th>
                                    <th class="text-secondary fw-bold text-end" style="width: 20%;">Precio Unitario ($)</th>
                                    <th class="text-secondary fw-bold text-center" style="width: 10%;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orden->detalles as $index => $detalle)
                                <tr>
                                    <td>
                                        <select name="items[{{ $index }}][material_id]" class="form-select rounded-2 small" required>
                                            <option value="">Seleccione suministro</option>
                                            @foreach($materiales as $material)
                                                <option value="{{ $material->id }}" {{ $detalle->material_id == $material->id ? 'selected' : '' }}>
                                                    {{ $material->nombre_material ?? $material->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $index }}][cantidad]" class="form-control text-end rounded-2 input-calc quantity" min="1" step="any" value="{{ $detalle->cantidad_material }}" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $index }}][precio_unitario]" class="form-control text-end rounded-2 input-calc price" min="0.01" step="0.01" value="{{ $detalle->precio_unitario }}" required>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-light border text-danger btn-remove-item" title="Quitar">
                                            <span class="material-symbols-outlined fs-6">delete</span>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center">
                        <span class="text-secondary fw-bold">Monto Total de la Orden:</span>
                        <input type="hidden" name="total_orden" id="total_orden" value="{{ old('total_orden', $orden->total_orden ?? 0) }}">
                        <span class="fs-4 fw-black text-dark" id="grand-total">$0.00</span>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">Guardar Cambios</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#table-items tbody');
    const btnAddItem = document.querySelector('#btn-add-item');
    const grandTotalSpan = document.querySelector('#grand-total');
    const inputTotalOrden = document.querySelector('#total_orden');
    
    const LIMITE_MAXIMO = 99999999.99;
    let itemIndex = {{ $orden->detalles->count() }};

    const materialesOptions = `
        <option value="">Seleccione suministro</option>
        @foreach($materiales as $material)
            <option value="{{ $material->id }}">{{ $material->nombre_material ?? $material->nombre }}</option>
        @endforeach
    `;

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('#table-items tbody tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.quantity').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            total += qty * price;
        });

        if (total > LIMITE_MAXIMO) {
            alert(`¡Atención! El total actual superaría el límite máximo permitido por el sistema ($${LIMITE_MAXIMO.toLocaleString('en-US')}). Por favor, ajuste las cantidades o precios.`);
        }

        grandTotalSpan.textContent = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        inputTotalOrden.value = total.toFixed(2);
    }

    btnAddItem.addEventListener('click', function () {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="items[${itemIndex}][material_id]" class="form-select rounded-2 small" required>
                    ${materialesOptions}
                </select>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][cantidad]" class="form-control text-end rounded-2 input-calc quantity" min="1" step="any" value="1" required>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][precio_unitario]" class="form-control text-end rounded-2 input-calc price" min="0.01" step="0.01" value="0.00" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-light border text-danger btn-remove-item" title="Quitar">
                    <span class="material-symbols-outlined fs-6">delete</span>
                </button>
            </td>
        `;
        tableBody.appendChild(newRow);
        itemIndex++;
        calculateTotal();
    });

    tableBody.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.btn-remove-item');
        if (removeBtn) {
            const row = removeBtn.closest('tr');
            if (document.querySelectorAll('#table-items tbody tr').length > 1) {
                row.remove();
                calculateTotal();
            } else {
                alert('La orden de compra debe poseer al menos un (1) material.');
            }
        }
    });

    tableBody.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-calc')) {
            calculateTotal();
        }
    });

    calculateTotal();
});
</script>
@endsection