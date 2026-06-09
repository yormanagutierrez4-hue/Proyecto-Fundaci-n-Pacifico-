<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Material;
use App\Models\Evaluacion;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    // 1. Mostrar directorio y aplicar filtros
    public function index(Request $request)
    {
        $materiales = Material::all();

        // --- 1. CÁLCULO DE ESTADÍSTICAS GLOBALES ---
        $estadisticas = [
            'total_proveedores'     => Proveedor::count(),
            'promedio_global'       => Evaluacion::avg('puntaje_total') ?? 0,
            'proveedores_evaluados' => Evaluacion::distinct('proveedor_id')->count('proveedor_id'),
            'total_evaluaciones'    => Evaluacion::count(),
        ];

        // --- 2. CONSTRUCCIÓN DE LA CONSULTA ---
        // Usamos withAvg para calcular dinámicamente el promedio de las evaluaciones de cada proveedor
        $query = Proveedor::with('materiales')->withAvg('evaluaciones', 'puntaje_total');

        // Filtro por Búsqueda (Texto)
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('razon_social', 'like', '%' . $request->buscar . '%')
                ->orWhere('rif', 'like', '%' . $request->buscar . '%');
            });
        }

        // Filtro por Material
        if ($request->filled('material_id')) {
            $query->whereHas('materiales', function($q) use ($request) {
                $q->where('material_id', $request->material_id); 
            });
        }

        // Filtro por Nota (Calificación)
        if ($request->filled('orden_nota')) {
            if ($request->orden_nota === 'desc') {
                // Notas más altas primero
                $query->orderBy('evaluaciones_avg_puntaje_total', 'desc');
            } else {
                // Notas más bajas primero 
                // Usamos una consulta Raw para que los proveedores "Sin evaluación" (NULL) salgan al final
                $query->orderByRaw('evaluaciones_avg_puntaje_total IS NULL, evaluaciones_avg_puntaje_total ASC');
            }
        } else {
            // Orden por defecto: los agregados más recientemente primero
            $query->latest();
        }

        $proveedores = $query->get();

        return view('proveedores.index', compact('proveedores', 'materiales', 'estadisticas'));
    }

    // 2. Mostrar formulario de creación
    public function create()
    {
        $materiales = Material::all(); 
        return view('proveedores.create', compact('materiales'));
    }

    // 3. Guardar nuevo proveedor
    public function store(Request $request)
    {
        $rif_completo = $request->rif_letra . '-' . $request->rif_numero;
        $request->merge(['rif' => $rif_completo]);

        $request->validate([
            'razon_social'       => 'required|string|max:255',
            'rif'                => 'required|string|max:20|unique:proveedor,rif', 
            'telefono_proveedor' => 'required|string|max:50',
            'correo_proveedor'   => 'required|email|max:255',
            'direccion'          => 'required|string',
            'materiales'         => 'required|array|min:1',
            'precios'            => 'nullable|array',
        ]);

        $proveedor = Proveedor::create([
            'razon_social'       => $request->razon_social,
            'rif'                => $request->rif,
            'telefono_proveedor' => $request->telefono_proveedor,
            'correo_proveedor'   => $request->correo_proveedor,
            'direccion'          => $request->direccion,
        ]);

        $materialesSeleccionados = $request->input('materiales', []);
        $preciosArr = $request->input('precios', []);
        $pivotData = [];

        foreach ($materialesSeleccionados as $materialId) {
            $precio = !empty($preciosArr[$materialId]) ? $preciosArr[$materialId] : null;
            $pivotData[$materialId] = ['precio_actual' => $precio];
        }

        $proveedor->materiales()->sync($pivotData);

        return redirect()->route('proveedores.index')
                        ->with('success', '¡Proveedor registrado exitosamente!');
    }

    // 4. Mostrar detalles del proveedor (Perfil completo)
    public function show(Proveedor $proveedor)
    {
        // Cargamos los materiales, las evaluaciones globales, y las órdenes junto con su evaluación
        // (Asegúrate de que en tu modelo Proveedor la relación se llame 'ordenes')
        $proveedor->load(['materiales', 'evaluaciones', 'ordenes.evaluacion']); 
        
        return view('proveedores.show', compact('proveedor'));
    }

    // 5. Mostrar formulario de edición
    public function edit(Proveedor $proveedor)
    {
        $materiales = Material::all();
        return view('proveedores.edit', compact('proveedor', 'materiales'));
    }

    // 6. Actualizar datos en la base de datos
    public function update(Request $request, Proveedor $proveedor)
    {
        // Validamos los campos que sí permitimos editar, agregando la validación de materiales y precios
        $request->validate([
            'razon_social'       => 'required|string|max:255',
            'telefono_proveedor' => 'required|string|max:20',
            'correo_proveedor'   => 'required|email|max:255',
            'direccion'          => 'required|string',
            'materiales'         => 'nullable|array',
            'precios'            => 'nullable|array',
        ]);

        // Actualizamos la información del proveedor
        $proveedor->update([
            'razon_social'       => $request->razon_social,
            'telefono_proveedor' => $request->telefono_proveedor,
            'correo_proveedor'   => $request->correo_proveedor,
            'direccion'          => $request->direccion
        ]);

        // Sincronizamos los materiales CON sus respectivos precios actualizados
        $materialesSeleccionados = $request->input('materiales', []);
        $preciosArr = $request->input('precios', []);
        $pivotData = [];

        if (!empty($materialesSeleccionados)) {
            foreach ($materialesSeleccionados as $materialId) {
                // Buscamos si existe un precio para este material, si no, lo dejamos nulo
                $precio = !empty($preciosArr[$materialId]) ? $preciosArr[$materialId] : null;
                $pivotData[$materialId] = ['precio_actual' => $precio];
            }
            // Hacemos el sync enviando el arreglo estructurado
            $proveedor->materiales()->sync($pivotData);
        } else {
            // Si desmarcó todos los materiales, vaciamos sus relaciones
            $proveedor->materiales()->sync([]);
        }

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    // 7. Enviar a la papelera (Soft Delete)
    public function destroy(Proveedor $proveedor)
    {
        // Llena la columna 'deleted_at' con la fecha actual.
        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'El proveedor ha sido enviado a la papelera de reciclaje correctamente.');
    }
}