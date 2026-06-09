@extends('layouts.app')

@section('title', 'Nueva Orden de Compra - Fundición Pacífico')

@section('content')
<div class="container-max mx-auto d-flex flex-column gap-4 pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
        <div>
            <h1 class="fw-black mb-1 text-dark" style="font-size: 2rem; letter-spacing: -0.033em;">Crear Orden de Compra</h1>
            <p class="text-secondary mb-0" style="font-size: 0.875rem;">Generación de nueva solicitud de suministros al proveedor.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ordenes.index') }}" class="btn btn-white border fw-bold text-secondary shadow-sm" style="font-size: 0.875rem;">Cancelar</a>
        </div>
    </div>

    <form action="{{ route('ordenes.store') }}" method="POST" id="form-orden" enctype="multipart/form-data" class="d-flex flex-column gap-4">
        @csrf
        
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-2">
                <strong class="d-block mb-1">No se pudo guardar la orden por lo siguiente:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger shadow-sm">
                <strong>Error del sistema:</strong> {{ session('error') }}
            </div>
        @endif

        <section class="card border-light-subtle rounded-3 shadow-sm overflow-hidden">
            <div class="card-header bg-light border-bottom p-4">
                <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">domain</span>
                    Datos Principales
                </h2>
            </div>
            <div class="card-body p-4 row g-4">
                <div class="col-12 col-md-6">
                    <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Seleccionar Proveedor</label>
                    <select class="form-select bg-light border-light-subtle" name="proveedor_id" id="proveedor_id" required>
                        <option value="" selected disabled>Elija un proveedor de la lista...</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}">{{ $proveedor->razon_social }} ({{ $proveedor->rif }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Fecha de Emisión</label>
                    <input type="date" class="form-control bg-light border-light-subtle" name="fecha_emision" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">N° de Orden</label>
                    <input type="text" class="form-control text-secondary bg-light border-light-subtle" value="Autogenerado al guardar" readonly disabled>
                </div>
            </div>
        </section>

        <section class="card border-light-subtle rounded-3 shadow-sm overflow-hidden">
            <div class="card-header bg-light border-bottom p-4">
                <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">add_shopping_cart</span>
                    Agregar Materiales a la Orden
                </h2>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 align-items-end mb-4 border-bottom pb-4">
                    <div class="col-12 col-md-5">
                        <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Material</label>
                        <select class="form-select bg-light border-light-subtle" id="selector-material">
                            <option value="">Seleccione material...</option>
                            @foreach($materiales as $material)
                                <option value="{{ $material->id }}" data-nombre="{{ $material->nombre_material }}" data-marca="{{ $material->marca }}">
                                    {{ $material->nombre_material }} ({{ $material->marca }} - {{ $material->modelo }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Cantidad</label>
                        <input type="number" id="input-cantidad" class="form-control bg-light border-light-subtle" placeholder="Ej: 100" min="1">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Precio Unit. ($)</label>
                        <input type="number" step="0.01" id="input-precio" class="form-control bg-light border-light-subtle" placeholder="0.00" min="0.01">
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="button" id="btn-agregar-item" class="btn btn-primary w-100 fw-bold d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined fs-6">add</span> Agregar
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle" id="tabla-materiales">
                        <thead class="table-light">
                            <tr>
                                <th style="font-size: 0.75rem;" class="text-secondary text-uppercase fw-bold">Material</th>
                                <th style="font-size: 0.75rem;" class="text-secondary text-uppercase fw-bold text-center">Cantidad</th>
                                <th style="font-size: 0.75rem;" class="text-secondary text-uppercase fw-bold text-end">Precio Unitario</th>
                                <th style="font-size: 0.75rem;" class="text-secondary text-uppercase fw-bold text-end">Subtotal</th>
                                <th style="font-size: 0.75rem;" class="text-secondary text-uppercase fw-bold text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="contenedor-items">
                            <tr id="fila-vacia">
                                <td colspan="5" class="text-secondary text-center py-4" style="font-size: 0.875rem;">
                                    Los materiales agregados aparecerán aquí.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold text-uppercase align-middle" style="font-size: 0.875rem;">Monto Total Estimado:</td>
                                <td class="text-end fw-black text-primary align-middle" style="font-size: 1.1rem;">
                                    <div class="d-flex justify-content-end align-items-center">
                                        <span class="me-1">$</span>
                                        <input type="number" 
                                               name="total_orden" 
                                               id="total_orden" 
                                               class="form-control form-control-sm border-0 bg-transparent text-end fw-black text-primary p-0 m-0 w-auto" 
                                               style="font-size: 1.1rem; box-shadow: none; pointer-events: none; max-width: 140px;" 
                                               step="0.01" 
                                               min="0.10" 
                                               max="99999999.99" 
                                               value="{{ old('total_orden', '0.00') }}" 
                                               required>
                                    </div>
                                    
                                    @error('total_orden')
                                        <div class="text-danger fw-bold mt-1" style="font-size: 0.75rem;">
                                            <span class="material-symbols-outlined align-middle" style="font-size: 1rem;">warning</span>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>

        <section class="card border-light-subtle rounded-3 shadow-sm overflow-hidden">
            <div class="card-header bg-light border-bottom p-4">
                <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">description</span>
                    Condiciones Técnicas y Comerciales
                </h2>
            </div>
            <div class="card-body p-4 row g-4">
                <div class="col-12 col-md-7">
                    <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Términos y Condiciones de la Compra</label>
                    <textarea class="form-control bg-light border-light-subtle" name="terminos_condiciones" rows="4" placeholder="Ej: Tiempo de entrega máximo de 15 días..." required></textarea>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">Documentación Técnica Adicional (Fichas PDF/STEP)</label>
                    <div class="border border-dashed rounded-3 p-4 bg-light d-flex flex-column align-items-center justify-content-center text-center position-relative">
                        <span class="material-symbols-outlined text-secondary fs-1 mb-2">cloud_upload</span>
                        <p class="mb-1 text-dark fw-semibold" style="font-size: 0.875rem;">Subir archivo de especificaciones</p>
                        <p class="text-secondary mb-3" style="font-size: 0.75rem;">Formatos aceptados: PDF, STEP, ZIP (Max. 10MB)</p>
                        <input type="file" class="form-control form-control-sm" name="documentacion_tecnica">
                    </div>
                </div>
            </div>
        </section>

        <div class="d-flex justify-content-end mt-2">
            <button type="submit" class="btn btn-success fw-bold px-5 py-2 shadow-sm d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">save</span> Generar Orden y Ver Resumen
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnAgregar = document.getElementById('btn-agregar-item');
        const selectorMaterial = document.getElementById('selector-material');
        const inputCantidad = document.getElementById('input-cantidad');
        const inputPrecio = document.getElementById('input-precio');
        const contenedorItems = document.getElementById('contenedor-items');
        const totalOrden = document.getElementById('total_orden'); 
        const filaVacia = document.getElementById('fila-vacia');

        const LIMITE_MAXIMO = 99999999.99;
        let itemIndex = 0;
        let montoTotal = 0; 

        recalcularTotalDesdeCero();

        btnAgregar.addEventListener('click', function() {
            const materialId = selectorMaterial.value;
            const materialText = selectorMaterial.options[selectorMaterial.selectedIndex].text;
            const cantidad = parseFloat(inputCantidad.value);
            const precio = parseFloat(inputPrecio.value);

            if (!materialId || isNaN(cantidad) || cantidad <= 0 || isNaN(precio) || precio <= 0) {
                alert('Por favor, seleccione un material y asegúrese de que la cantidad y el precio sean mayores a 0.');
                return;
            }

            const subtotal = cantidad * precio;

            if ((montoTotal + subtotal) > LIMITE_MAXIMO) {
                alert(`¡Operación denegada! Al agregar este material el total superaría el límite máximo permitido por el sistema ($${LIMITE_MAXIMO.toLocaleString('en-US')}).`);
                return; 
            }

            if (filaVacia) {
                filaVacia.style.display = 'none';
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="text-dark fw-bold" style="font-size: 0.875rem;">
                    ${materialText}
                    <input type="hidden" name="items[${itemIndex}][material_id]" value="${materialId}">
                </td>
                <td class="text-center fw-semibold">
                    ${cantidad}
                    <input type="hidden" name="items[${itemIndex}][cantidad]" value="${cantidad}">
                </td>
                <td class="text-end text-secondary">
                    $${precio.toFixed(2)}
                    <input type="hidden" name="items[${itemIndex}][precio_unitario]" value="${precio}">
                </td>
                <td class="text-end fw-bold text-dark">
                    $${subtotal.toFixed(2)}
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-item" data-subtotal="${subtotal}">
                        <span class="material-symbols-outlined fs-6 align-middle">delete</span>
                    </button>
                </td>
            `;

            contenedorItems.appendChild(tr);
            
            selectorMaterial.value = '';
            inputCantidad.value = '';
            inputPrecio.value = '';
            itemIndex++;

            recalcularTotalDesdeCero();
        });

        contenedorItems.addEventListener('click', function(e) {
            const btnEliminar = e.target.closest('.btn-eliminar-item');
            if (btnEliminar) {
                btnEliminar.closest('tr').remove();
                
                const filasRestantes = contenedorItems.querySelectorAll('tr:not(#fila-vacia)');
                if (filasRestantes.length === 0 && filaVacia) {
                    filaVacia.style.display = 'table-row';
                    contenedorItems.appendChild(filaVacia);
                }

                recalcularTotalDesdeCero();
            }
        });

        function recalcularTotalDesdeCero() {
            let nuevaSuma = 0;
            const botonesEliminar = contenedorItems.querySelectorAll('.btn-eliminar-item');
            
            botonesEliminar.forEach(btn => {
                nuevaSuma += parseFloat(btn.getAttribute('data-subtotal')) || 0;
            });

            montoTotal = nuevaSuma;
            totalOrden.value = montoTotal.toFixed(2);
        }
    });
</script>
@endsection