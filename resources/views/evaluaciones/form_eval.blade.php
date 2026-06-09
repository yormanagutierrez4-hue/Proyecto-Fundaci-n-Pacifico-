@extends('layouts.app')

@section('title', 'Formulario Evaluación - Fundición Pacífico')

@section('content')
    <form action="{{ route('ordenes.evaluar_store', $orden->id) }}" method="POST" class="w-100">
        @csrf
        <main class="flex-grow-1 d-flex justify-content-center py-5 px-3">
            <div class="w-100 d-flex flex-column gap-4" style="max-width: 1024px;">
                
                <div>
                    <h1 class="fw-black mb-2" style="font-weight: 900; letter-spacing: -0.033em;">Formulario de Evaluación de Criterios</h1>
                    <p class="text-secondary fs-5">Control exhaustivo de estándares y desempeño de suministros metálicos.</p>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-body-tertiary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                                <span class="material-symbols-outlined fs-2 text-primary">precision_manufacturing</span>
                            </div>
                            <div>
                                <h3 class="fs-5 fw-bold mb-1">{{ $proveedor->razon_social }}</h3>
                                <p class="small text-secondary mb-0">
                                    RIF: {{ $proveedor->rif }} • 
                                    Contacto: {{ $proveedor->telefono_proveedor }} • 
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Orden de Compra: #{{ $orden->id }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="text-md-end">
                            <p class="small fw-bold text-secondary text-uppercase mb-1">Fecha de Evaluación</p>
                            <p class="fw-semibold mb-0">{{ date('d M, Y') }}</p>
                        </div>
                    </div>
                </div>

                <section class="card shadow-sm border-0 overflow-hidden">
                    <div class="card-header bg-body-tertiary p-4 border-bottom d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary">fact_check</span>
                        <h2 class="fs-5 fw-bold mb-0">Criterios de Evaluación Industrial</h2>
                    </div>
                    
                    <ul class="list-group list-group-flush">
                        @foreach($criterios as $criterio)
                            <li class="list-group-item p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div>
                                    <h4 class="fw-bold mb-1" style="font-size: 1rem;">{{ $criterio->nombre_criterio }}</h4>
                                    <p class="small text-secondary mb-0">{{ $criterio->descripcion_criterio }}</p>
                                </div>
                                
                                <div class="d-flex flex-column align-items-md-center gap-2">
                                    <div class="d-flex gap-1 text-primary star-rating" 
                                         data-target="input-criterio-{{ $criterio->id }}" 
                                         data-label="label-criterio-{{ $criterio->id }}">
                                        
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="material-symbols-outlined star-item" data-val="{{ $i }}" style="cursor:pointer; font-variation-settings: 'FILL' 0;">star</span>
                                        @endfor
                                    </div>
                                    
                                    <span id="label-criterio-{{ $criterio->id }}" class="small fw-bold text-secondary text-uppercase">Sin evaluar</span>
                                    <input type="hidden" name="puntajes[{{ $criterio->id }}]" id="input-criterio-{{ $criterio->id }}" value="0">
                                </div>
                            </li>
                        @endforeach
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
                                    <textarea name="comentarios" class="form-control bg-body-tertiary border-0 fs-6 p-3 shadow-none" rows="5" placeholder="Escriba aquí los puntos fuertes y áreas de mejora..."></textarea>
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
                                    <span id="promedio-ponderado" class="fw-black text-primary lh-1" style="font-size: 3.5rem; font-weight: 900;">0.0</span>
                                    <span class="small fw-bold text-secondary mt-2 text-uppercase" style="letter-spacing: 0.05em;">Promedio Ponderado</span>
                                </div>
                                
                                <div class="d-flex flex-column gap-2 text-start">
                                    <div class="d-flex justify-content-between small fw-medium">
                                        <span class="text-secondary">Categoría:</span>
                                        <span id="categoria-status" class="text-secondary fw-bold text-uppercase">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between small fw-medium">
                                        <span class="text-secondary">Estatus:</span>
                                        <span id="estatus-text" class="text-secondary fw-bold text-uppercase">-</span>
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
                        <a href="{{ route('proveedores.eval_general') }}" class="btn btn-link text-secondary text-decoration-none fw-bold small">Cancelar</a>
                    </div>
                </div>

            </div>
        </main>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const starGroups = document.querySelectorAll('.star-rating');
            const promedioSpan = document.getElementById('promedio-ponderado');
            const categoriaSpan = document.getElementById('categoria-status');
            const estatusSpan = document.getElementById('estatus-text');

            const getRatingDetails = (val) => {
                if(val <= 2) return { text: `Deficiente (${val*2}/10)`, class: 'text-danger' };
                if(val == 3) return { text: `Regular (6/10)`, class: 'text-warning' };
                if(val == 4) return { text: `Excelente (8/10)`, class: 'text-primary' };
                return { text: `Sobresaliente (10/10)`, class: 'text-success' };
            };

            const calcularGlobal = () => {
                const inputs = document.querySelectorAll('input[type="hidden"]');
                let total = 0;
                let contados = 0;

                inputs.forEach(input => {
                    let val = parseInt(input.value);
                    if(val > 0) {
                        total += (val * 2);
                        contados++;
                    }
                });

                if(contados > 0) {
                    let prom = (total / contados).toFixed(1);
                    promedioSpan.innerText = prom;

                    if(prom >= 8.0) {
                        categoriaSpan.innerText = "Preferencial";
                        categoriaSpan.className = "text-success fw-bold text-uppercase";
                        estatusSpan.innerText = "Aprobado";
                        estatusSpan.className = "text-primary fw-bold text-uppercase";
                    } else if (prom >= 5.0) {
                        categoriaSpan.innerText = "Regular";
                        categoriaSpan.className = "text-warning fw-bold text-uppercase";
                        estatusSpan.innerText = "En Observación";
                        estatusSpan.className = "text-warning fw-bold text-uppercase";
                    } else {
                        categoriaSpan.innerText = "No Apto";
                        categoriaSpan.className = "text-danger fw-bold text-uppercase";
                        estatusSpan.innerText = "Rechazado";
                        estatusSpan.className = "text-danger fw-bold text-uppercase";
                    }
                }
            };

            starGroups.forEach(group => {
                const stars = group.querySelectorAll('.star-item');
                const targetInput = document.getElementById(group.dataset.target);
                const targetLabel = document.getElementById(group.dataset.label);

                const fillStars = (rating) => {
                    stars.forEach(star => {
                        const starVal = parseInt(star.dataset.val);
                        star.style.fontVariationSettings = starVal <= rating ? "'FILL' 1" : "'FILL' 0";
                    });
                };

                stars.forEach(star => {
                    star.addEventListener('mouseover', function() {
                        fillStars(parseInt(this.dataset.val));
                    });

                    star.addEventListener('mouseout', function() {
                        fillStars(parseInt(targetInput.value));
                    });

                    star.addEventListener('click', function() {
                        const newVal = parseInt(this.dataset.val);
                        targetInput.value = newVal;
                        fillStars(newVal);

                        if(targetLabel) {
                            const details = getRatingDetails(newVal);
                            targetLabel.innerText = details.text;
                            targetLabel.className = `small fw-bold text-uppercase ${details.class}`;
                        }
                        calcularGlobal();
                    });
                });
            });
        });
    </script>
@endsection