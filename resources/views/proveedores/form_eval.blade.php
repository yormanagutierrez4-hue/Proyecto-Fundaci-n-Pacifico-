@extends('layouts.app')

@section('title', 'Formulario Evaluación - Fundición Pacífico')

@section('content')
    <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
        <div class="w-100 d-flex flex-column gap-4" style="max-width: 1024px;">
            
            <div>
                <h1 class="fw-black mb-2" style="font-weight: 900; letter-spacing: -0.033em;">Formulario de Evaluación de Proveedores</h1>
                <p class="text-secondary fs-5">Control exhaustivo de estándares y desempeño de suministros metálicos.</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-body-tertiary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                            <span class="material-symbols-outlined fs-2 text-primary">precision_manufacturing</span>
                        </div>
                        <div>
                            <h3 class="fs-5 fw-bold mb-1">Suministros Metalúrgicos C.A.</h3>
                            <p class="small text-secondary mb-0">RIF: J-30123456-7 • Proveedor de Componentes de Latón y Bronce</p>
                        </div>
                    </div>
                    <div class="text-md-end">
                        <p class="small fw-bold text-secondary text-uppercase mb-1">Fecha de Evaluación</p>
                        <p class="fw-semibold mb-0">24 Octubre, 2023</p>
                    </div>
                </div>
            </div>

            <section class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-body-tertiary p-4 border-bottom d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">fact_check</span>
                    <h2 class="fs-5 fw-bold mb-0">Criterios de Evaluación Industrial</h2>
                </div>
                
                <ul class="list-group list-group-flush">
                    
                    {{-- 1. CALIDAD DE COMPONENTES --}}
                    <li class="list-group-item p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <h4 class="fw-bold mb-1" style="font-size: 1rem;">Calidad de Componentes</h4>
                            <p class="small text-secondary mb-0">Durabilidad del material, acabados superficiales y precisión de fundición.</p>
                        </div>
                        <div class="d-flex flex-column align-items-md-center gap-2">
                            {{-- Contenedor de estrellas interactivo --}}
                            <div class="d-flex gap-1 text-primary star-rating" data-target="input-calidad" data-label="label-calidad">
                                <span class="material-symbols-outlined star-item" data-val="1" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="2" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="3" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="4" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="5" style="cursor:pointer; font-variation-settings: 'FILL' 0;">star</span>
                            </div>
                            {{-- Etiqueta dinámica e input oculto para Laravel --}}
                            <span id="label-calidad" class="small fw-bold text-primary text-uppercase">Excelente (8/10)</span>
                            <input type="hidden" name="calidad_score" id="input-calidad" value="4">
                        </div>
                    </li>

                    {{-- 2. PRECISIÓN DE ENTREGA (Mantenemos el slider) --}}
                    <li class="list-group-item p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-1" style="font-size: 1rem;">Precisión de Entrega</h4>
                            <p class="small text-secondary mb-0">Cumplimiento con las fechas pactadas y gestión de logística nacional.</p>
                        </div>
                        <div class="d-flex flex-column align-items-center gap-1 w-100" style="max-width: 256px;">
                            <input type="range" name="entrega_score" class="form-range" min="1" max="10" value="9" id="rangeDelivery" oninput="document.getElementById('valDelivery').innerText = this.value">
                            <div class="d-flex justify-content-between w-100 px-1">
                                <span class="text-secondary fw-bold" style="font-size: 10px;">1</span>
                                <span class="text-primary fw-bold" id="valDelivery">9</span>
                                <span class="text-secondary fw-bold" style="font-size: 10px;">10</span>
                            </div>
                        </div>
                    </li>

                    {{-- 3. CUMPLIMIENTO DE ESTÁNDARES --}}
                    <li class="list-group-item p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <h4 class="fw-bold mb-1" style="font-size: 1rem;">Cumplimiento de Estándares (ISO/ASTM)</h4>
                            <p class="small text-secondary mb-0">Certificaciones de materiales actualizadas y pruebas de laboratorio.</p>
                        </div>
                        <div class="d-flex flex-column align-items-md-center gap-2">
                            {{-- Contenedor de estrellas interactivo --}}
                            <div class="d-flex gap-1 text-primary star-rating" data-target="input-estandares" data-label="label-estandares">
                                <span class="material-symbols-outlined star-item" data-val="1" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="2" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="3" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="4" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined star-item" data-val="5" style="cursor:pointer; font-variation-settings: 'FILL' 1;">star</span>
                            </div>
                            {{-- Etiqueta dinámica e input oculto para Laravel --}}
                            <span id="label-estandares" class="small fw-bold text-success text-uppercase">Sobresaliente (10/10)</span>
                            <input type="hidden" name="estandares_score" id="input-estandares" value="5">
                        </div>
                    </li>

                    {{-- 4. RESPUESTA A RECLAMOS (Mantenemos el slider) --}}
                    <li class="list-group-item p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-1" style="font-size: 1rem;">Respuesta a Reclamos (Post-Venta)</h4>
                            <p class="small text-secondary mb-0">Capacidad de respuesta técnica ante fallas o devoluciones de mercancía.</p>
                        </div>
                        <div class="d-flex flex-column align-items-center gap-1 w-100" style="max-width: 256px;">
                            <input type="range" name="reclamos_score" class="form-range" min="1" max="10" value="6" id="rangeService" oninput="document.getElementById('valService').innerText = this.value">
                            <div class="d-flex justify-content-between w-100 px-1">
                                <span class="text-secondary fw-bold" style="font-size: 10px;">1</span>
                                <span class="text-primary fw-bold" id="valService">6</span>
                                <span class="text-secondary fw-bold" style="font-size: 10px;">10</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </section>

            <div class="row g-4 mb-3">
                <div class="col-12 col-lg-8">
                    <section class="card shadow-sm border-0 h-100 overflow-hidden">
                        <div class="card-header bg-body-tertiary p-4 border-bottom d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">comment</span>
                            <h2 class="fs-5 fw-bold mb-0">Comentarios</h2>
                        </div>
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div>
                                <label class="form-label fw-bold small text-secondary text-uppercase mb-2">Comentarios Generales</label>
                                <textarea name="comentarios" class="form-control bg-body-tertiary border-0 fs-6 p-3 shadow-none" rows="5" placeholder="Escriba aquí los puntos fuertes y áreas de mejora identificadas en este periodo..."></textarea>
                            </div>
                            
                            <div class="alert alert-primary d-flex align-items-start gap-3 border-primary-subtle bg-primary-subtle mb-0 p-3" role="alert">
                                <span class="material-symbols-outlined text-primary">info</span>
                                <div>
                                    <p class="mb-0 text-primary opacity-75 small fw-medium">Este comentario será compartido con el departamento de compras y el proveedor.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-12 col-lg-4">
                    <section class="card shadow-sm border-0 h-100 p-4 d-flex flex-column justify-content-between">
                        <div class="text-center mb-4">
                            <h2 class="fs-5 fw-bold mb-4">Resultado Final</h2>
                            
                            <div class="py-4 d-flex flex-column align-items-center justify-content-center border border-primary-subtle border-2 rounded-4 bg-primary-subtle mb-4">
                                <span class="fw-black text-primary lh-1" style="font-size: 3.5rem; font-weight: 900;">8.5</span>
                                <span class="small fw-bold text-secondary mt-2 text-uppercase" style="letter-spacing: 0.05em;">Promedio Ponderado</span>
                            </div>
                            
                            <div class="d-flex flex-column gap-2 text-start">
                                <div class="d-flex justify-content-between small fw-medium">
                                    <span class="text-secondary">Categoría:</span>
                                    <span class="text-success fw-bold text-uppercase">Preferencial</span>
                                </div>
                                <div class="d-flex justify-content-between small fw-medium">
                                    <span class="text-secondary">Estatus:</span>
                                    <span class="text-primary fw-bold text-uppercase">Aprobado</span>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm mt-auto">
                            <span class="material-symbols-outlined">save</span>
                            Guardar Evaluación
                        </button>
                    </section>
                </div>
            </div>

            <div class="card shadow-sm border-0 p-4 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="material-symbols-outlined text-success fs-3">task_alt</span>
                    <p class="small text-secondary mb-0 fw-medium">Todos los campos obligatorios han sido completados correctamente.</p>
                </div>
                <div class="d-flex gap-3 w-100 w-sm-auto justify-content-end">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none fw-bold small">Descartar</button>
                    <button type="button" class="btn btn-outline-primary border-2 fw-bold small px-4">Exportar PDF</button>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SCRIPT PARA HACER LAS ESTRELLAS INTERACTIVAS --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const starGroups = document.querySelectorAll('.star-rating');

            // Función para actualizar los textos y colores dinámicamente
            const getRatingDetails = (val) => {
                if(val <= 2) return { text: `Deficiente (${val*2}/10)`, class: 'text-danger' };
                if(val == 3) return { text: `Regular (6/10)`, class: 'text-warning' };
                if(val == 4) return { text: `Excelente (8/10)`, class: 'text-primary' };
                return { text: `Sobresaliente (10/10)`, class: 'text-success' };
            };

            starGroups.forEach(group => {
                const stars = group.querySelectorAll('.star-item');
                const targetInput = document.getElementById(group.dataset.target);
                const targetLabel = document.getElementById(group.dataset.label);

                // Función para pintar las estrellas
                const fillStars = (rating) => {
                    stars.forEach(star => {
                        const starVal = parseInt(star.dataset.val);
                        star.style.fontVariationSettings = starVal <= rating ? "'FILL' 1" : "'FILL' 0";
                    });
                };

                stars.forEach(star => {
                    // Hover (Vista previa)
                    star.addEventListener('mouseover', function() {
                        fillStars(parseInt(this.dataset.val));
                    });

                    // Mouseout (Regresar al valor guardado)
                    star.addEventListener('mouseout', function() {
                        fillStars(parseInt(targetInput.value));
                    });

                    // Clic (Guardar valor)
                    star.addEventListener('click', function() {
                        const newVal = parseInt(this.dataset.val);
                        targetInput.value = newVal;
                        fillStars(newVal);

                        // Actualizar el texto debajo de las estrellas
                        if(targetLabel) {
                            const details = getRatingDetails(newVal);
                            targetLabel.innerText = details.text;
                            targetLabel.className = `small fw-bold text-uppercase ${details.class}`;
                        }
                    });
                });
            });
        });
    </script>
@endsection