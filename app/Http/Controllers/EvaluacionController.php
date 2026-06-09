<?php

namespace App\Http\Controllers;

use App\Models\Proveedor; 
use App\Models\OrdenCompra;
use App\Models\Criterio;
use App\Models\Evaluacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluacionController extends Controller
{
    // 1. Listar todos los proveedores
    public function index() {
        $proveedores = Proveedor::all(); 
        return view('evaluaciones.index', compact('proveedores'));
    }

    // 2. Mostrar el Historial / Órdenes del proveedor seleccionado con Eager Loading
    public function historial($id)
    {
        // 1. Buscamos al proveedor usando ID estándar
        $proveedor = Proveedor::findOrFail($id);

        // 2. [OPTIMIZACIÓN] Obtenemos sus órdenes trayendo las evaluaciones al mismo tiempo
        $ordenes = OrdenCompra::with('evaluacion')->where('proveedor_id', $id)->get(); 

        // 3. Separamos por el campo unificado 'estado_orden'
        $ordenesPendientes = $ordenes->where('estado_orden', 'Emitida'); 
        $ordenesEvaluadas  = $ordenes->where('estado_orden', 'Evaluada'); 

        // 4. Enviamos TODO a la vista mediante compact
        return view('evaluaciones.historial', compact(
            'proveedor', 
            'ordenes', 
            'ordenesPendientes', 
            'ordenesEvaluadas'
        ));
    }

    // 3. Mostrar el Formulario Blade para una orden específica
    public function crearFormulario($id_orden) {
        $orden = OrdenCompra::findOrFail($id_orden);
        $proveedor = $orden->proveedor; 
        
        $criterios = Criterio::all();

        return view('evaluaciones.form_eval', compact('orden', 'proveedor', 'criterios'));
    }

    // 4. Procesar y guardar el formulario en la base de datos
    public function guardarEvaluacion(Request $request, $id_orden) {
        $request->validate([
            'puntajes' => 'required|array',
            'comentarios' => 'nullable|string'
        ]);

        // 1. Buscamos la orden de compra para obtener a qué proveedor le pertenece
        $orden = OrdenCompra::findOrFail($id_orden); 

        // Pasamos la variable $orden a la transacción usando "use"
        DB::transaction(function () use ($request, $orden) {
            
            // Calcular promedio real en base 10
            $puntajes = $request->input('puntajes'); 
            $totalEstrellas = 0;
            $itemsContados = 0;

            foreach($puntajes as $puntos) {
                if($puntos > 0) {
                    $totalEstrellas += ($puntos * 2); 
                    $itemsContados++;
                }
            }
            
            $promedioReal = $itemsContados > 0 ? ($totalEstrellas / $itemsContados) : 0;

            // 2. Creamos la evaluación incluyendo el proveedor_id
            $evaluacion = Evaluacion::create([
                'orden_compra_id' => $orden->id, 
                'proveedor_id'    => $orden->proveedor_id, 
                'dia_evaluacion'  => now()->day,
                'mes_evaluacion'  => now()->month,
                'anio_evaluacion' => now()->year,
                'puntaje_total'   => $promedioReal,
                'comentarios'     => $request->input('comentarios')
            ]);

            // Guardar en tabla pivote
            foreach($puntajes as $criterio_id => $puntos) {
                $evaluacion->criterios()->attach($criterio_id, [
                    'puntaje_obt' => $puntos 
                ]);
            }

            // 3. [CORRECCIÓN OPTIMIZADA] Actualizar la cabecera de la orden
            $orden->update([
                'estado_orden' => 'Evaluada'
            ]);
        });

        return redirect()->route('proveedores.eval_general')->with('success', 'Evaluación industrial consolidada con éxito.');
    }

    // ==========================================
    // MÉTODOS CRUD DE EVALUACIONES (Ver, Editar, Eliminar)
    // ==========================================

    // 5. Mostrar detalle de la evaluación
    public function show($id)
    {
        $evaluacion = Evaluacion::with('orden.proveedor')->findOrFail($id);
        return view('evaluaciones.show', compact('evaluacion'));
    }

    // 6. Mostrar formulario de edición
    public function edit($id)
    {
        $evaluacion = Evaluacion::with('orden.proveedor')->findOrFail($id);
        return view('evaluaciones.edit', compact('evaluacion'));
    }

    // 7. Procesar la actualización
    public function update(Request $request, $id)
    {
        // Unificado el campo 'observaciones' a 'comentarios' según el esquema
        $request->validate([
            'puntaje_total' => 'required|numeric|min:0|max:10',
            'comentarios'   => 'nullable|string|max:1000',
        ]);

        $evaluacion = Evaluacion::findOrFail($id);
        $evaluacion->update([
            'puntaje_total' => $request->puntaje_total,
            'comentarios'   => $request->comentarios,
        ]);

        return redirect()->route('evaluaciones.historial', $evaluacion->orden->proveedor_id)
                         ->with('success', 'Evaluación actualizada correctamente.');
    }

    // 8. Eliminar la evaluación
    public function destroy($id)
    {
        $evaluacion = Evaluacion::findOrFail($id);
        $proveedor_id = $evaluacion->orden->proveedor_id;
        
        // Revertimos el estado de la orden para que vuelva a aparecer como pendiente
        $evaluacion->orden->update([
            'estado_orden' => 'Emitida'
        ]);
        
        $evaluacion->delete();

        return redirect()->route('evaluaciones.historial', $proveedor_id)
                         ->with('success', 'Evaluación eliminada correctamente.');
    }
}