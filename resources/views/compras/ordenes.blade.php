@extends('layouts.app')

@section('title', 'Gestión de Órdenes de Compra - Fundición Pacífico')

@section('content')
 <div class="container-max mx-auto d-flex flex-column gap-4 pb-5">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
                    <div>

                        <h1 class="fw-black mb-1 text-dark" style="font-size: 2rem; letter-spacing: -0.033em;">Gestión de Órdenes de Compra</h1>
                        <p class="text-secondary mb-0" style="font-size: 0.875rem;">Control y análisis detallado de suministros industriales de grifería.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-white border fw-bold d-flex align-items-center gap-2 shadow-sm" style="font-size: 0.875rem;">
                            <span class="material-symbols-outlined fs-6">download</span> Exportar PDF
                        </button>
                        <button class="btn btn-primary fw-bold d-flex align-items-center gap-2 shadow-sm" style="font-size: 0.875rem;">
                            <span class="material-symbols-outlined fs-6">send</span> Procesar Orden
                        </button>
                    </div>
                </div>

                <section class="card border-light-subtle rounded-3 shadow-sm overflow-hidden">
                    <div class="card-header bg-light border-bottom p-4 d-flex align-items-center justify-content-between">
                        <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">store</span>
                            Información del Proveedor
                        </h2>
                        <button class="btn btn-link text-decoration-none p-0 fw-bold" style="font-size: 0.875rem;">Editar</button>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-12 col-md-6 col-lg-3 d-flex flex-column gap-1">
                                <p class="text-secondary fw-medium text-uppercase mb-0" style="font-size: 0.75rem; letter-spacing: 0.05em;">Razón Social</p>
                                <p class="fw-semibold mb-0" style="font-size: 0.875rem;">Suministros Metalúrgicos C.A.</p>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3 d-flex flex-column gap-1">
                                <p class="text-secondary fw-medium text-uppercase mb-0" style="font-size: 0.75rem; letter-spacing: 0.05em;">RIF</p>
                                <p class="fw-semibold mb-0" style="font-size: 0.875rem;">J-30123456-7</p>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3 d-flex flex-column gap-1">
                                <p class="text-secondary fw-medium text-uppercase mb-0" style="font-size: 0.75rem; letter-spacing: 0.05em;">Persona de Contacto</p>
                                <p class="fw-semibold mb-0" style="font-size: 0.875rem;">Ing. Ricardo Rivas</p>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3 d-flex flex-column gap-1">
                                <p class="text-secondary fw-medium text-uppercase mb-0" style="font-size: 0.75rem; letter-spacing: 0.05em;">Teléfono / Email</p>
                                <p class="fw-semibold mb-0" style="font-size: 0.875rem;">+58 212-555-0199 / rrivas@sumimet.com</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card border-light-subtle rounded-3 shadow-sm overflow-hidden">
                    <div class="card-header bg-light border-bottom p-4 d-flex align-items-center justify-content-between">
                        <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">list_alt</span>
                            Detalles del Pedido de Grifería
                        </h2>
                        <button class="btn btn-primary bg-opacity-10 text-primary border-0 fw-bold d-flex align-items-center gap-1 py-1 px-3" style="font-size: 0.75rem;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add_circle</span> Añadir Componente
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4" style="font-size: 0.75rem;">Ítem / Componente</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4" style="font-size: 0.75rem;">Especificación</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4" style="font-size: 0.75rem;">Material</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4 text-center" style="font-size: 0.75rem;">Cant.</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4" style="font-size: 0.75rem;">Precio Unit.</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4" style="font-size: 0.75rem;">Calidad (ISO/ASTM)</th>
                                    <th class="text-secondary fw-bold text-uppercase py-3 px-4 text-end" style="font-size: 0.75rem;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold" style="font-size: 0.875rem;">Válvula de Cerámica 1/2"</span>
                                            <span class="text-secondary" style="font-size: 0.75rem;">Cod: VAL-220</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">Cierre 1/4 de vuelta</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 0.65rem;">Latón H59</span>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-medium" style="font-size: 0.875rem;">500</td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">$4.20</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-success bg-opacity-25 text-success" style="font-size: 0.65rem;">ISO 9001</span>
                                    </td>
                                    <td class="px-4 py-3 text-end fw-bold" style="font-size: 0.875rem;">$2,100.00</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold" style="font-size: 0.875rem;">Cuerpo de Monomando Cocina</span>
                                            <span class="text-secondary" style="font-size: 0.75rem;">Cod: COR-552</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">Fundición por gravedad</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 0.65rem;">Bronce Industrial</span>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-medium" style="font-size: 0.875rem;">150</td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">$18.75</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-success bg-opacity-25 text-success" style="font-size: 0.65rem;">ASTM B584</span>
                                    </td>
                                    <td class="px-4 py-3 text-end fw-bold" style="font-size: 0.875rem;">$2,812.50</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold" style="font-size: 0.875rem;">Manilla de Zamak - Serie Lux</span>
                                            <span class="text-secondary" style="font-size: 0.75rem;">Cod: MAN-901</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">Acabado Cromo Espejo</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 0.65rem;">Zamak 5</span>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-medium" style="font-size: 0.875rem;">300</td>
                                    <td class="px-4 py-3" style="font-size: 0.875rem;">$3.15</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-success bg-opacity-25 text-success" style="font-size: 0.65rem;">ISO 14001</span>
                                    </td>
                                    <td class="px-4 py-3 text-end fw-bold" style="font-size: 0.875rem;">$945.00</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light border-top">
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-end text-secondary fw-bold" style="font-size: 0.875rem;">Total de la Orden:</td>
                                    <td class="px-4 py-4 text-end text-primary fw-black fs-5">$5,857.50</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <div class="row g-4">
                    <div class="col-12 col-lg-6">
                        <section class="card border-light-subtle rounded-3 shadow-sm h-100 p-4">
                            <h2 class="h5 fw-bold mb-4 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary">gavel</span>
                                Términos y Condiciones
                            </h2>
                            <div class="d-flex flex-column gap-3">
                                <div>
                                    <label class="form-label text-secondary fw-bold text-uppercase mb-1" style="font-size: 0.75rem;">Tiempos de Entrega</label>
                                    <div class="d-flex align-items-center gap-2 bg-light border rounded p-2">
                                        <span class="material-symbols-outlined text-primary fs-5">calendar_today</span>
                                        <span class="fw-medium" style="font-size: 0.875rem;">45 días hábiles después de confirmación</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label text-secondary fw-bold text-uppercase mb-1" style="font-size: 0.75rem;">Condiciones de Pago</label>
                                    <select class="form-select bg-light border-light-subtle" style="font-size: 0.875rem;">
                                        <option>Neto 30 días</option>
                                        <option selected>Neto 60 días</option>
                                        <option>Contra Entrega</option>
                                        <option>50% Adelanto / 50% Saldo</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label text-secondary fw-bold text-uppercase mb-1" style="font-size: 0.75rem;">Notas Adicionales</label>
                                    <textarea class="form-control bg-light border-light-subtle" rows="3" placeholder="Instrucciones especiales de empaque o logística..." style="font-size: 0.875rem;"></textarea>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-12 col-lg-6">
                        <section class="card border-light-subtle rounded-3 shadow-sm h-100 p-4">
                            <h2 class="h5 fw-bold mb-4 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary">upload_file</span>
                                Documentación Técnica
                            </h2>
                           
                            <div class="drag-drop-zone border border-2 border-dashed border-light-subtle rounded-3 p-4 d-flex flex-column align-items-center justify-content-center text-center mb-3" style="cursor: pointer;">
                                <div class="upload-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3">
                                    <span class="material-symbols-outlined fs-2">cloud_upload</span>
                                </div>
                                <p class="fw-bold mb-1" style="font-size: 0.875rem;">Arrastra tus archivos aquí</p>
                                <p class="text-secondary mb-0" style="font-size: 0.75rem;">Certificados de calidad, planos técnicos (PDF, STEP, JPG)</p>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded border border-light-subtle">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-danger fs-5">picture_as_pdf</span>
                                        <span class="fw-medium" style="font-size: 0.75rem;">Especificacion_Valvula_V2.pdf</span>
                                    </div>
                                    <button class="btn btn-link text-secondary hover-text-danger p-0 border-0">
                                        <span class="material-symbols-outlined fs-5">delete</span>
                                    </button>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded border border-light-subtle">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-primary fs-5">draw</span>
                                        <span class="fw-medium" style="font-size: 0.75rem;">Plano_Cuerpo_Monomando_3D.step</span>
                                    </div>
                                    <button class="btn btn-link text-secondary hover-text-danger p-0 border-0">
                                        <span class="material-symbols-outlined fs-5">delete</span>
                                    </button>
                                </div>
                            </div>
                        </section>
                    </div>

                </div>

                <div class="card flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-4 rounded-3 border-light-subtle shadow-sm mt-2">
                    <div class="d-flex align-items-center gap-3">
                        <span class="material-symbols-outlined text-success fs-4">check_circle</span>
                        <p class="mb-0 text-secondary" style="font-size: 0.875rem;">Validación de materiales completada: <strong class="text-dark">ASTM/ISO Cumplidos</strong></p>
                    </div>
                    <div class="d-flex gap-3 w-100" style="max-width: fit-content;">
                        <button class="btn btn-white border border-light-subtle text-secondary fw-bold px-4 w-100" style="font-size: 0.875rem;">Guardar Borrador</button>
                        <button class="btn btn-primary fw-bold px-4 w-100 text-nowrap shadow-sm" style="font-size: 0.875rem;">Generar Orden de Compra</button>
                    </div>
                </div>
@endsection