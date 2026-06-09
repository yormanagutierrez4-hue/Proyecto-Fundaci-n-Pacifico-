<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criterio; 
use App\Models\Proveedor;
use App\Models\Evaluacion;
use App\Models\EvaluacionCriterio;

class CriterioController extends Controller
{
    // Muestra la lista de proveedores para seleccionar cuál evaluar
    public function mostrarFormulario()
    {
        $proveedores = Proveedor::all();
        return view('proveedores.seleccionar_eval', compact('proveedores'));
    }

    // Muestra el formulario para el proveedor seleccionado
    public function evaluar($id) 
    {
        $proveedor = Proveedor::findOrFail($id); // Busca directamente por 'id'
        $criterios = Criterio::all();
        
        return view('proveedores.form_eval', compact('proveedor', 'criterios'));
    }

    // Guarda la evaluación en la Base de Datos
    public function store(Request $request, $id)
    {
        $request->validate([
            'puntajes' => 'required|array',
            'puntajes.*' => 'required|integer|min:1|max:5',
        ]);

        // Calcular promedio en base 10
        $coleccionPuntajes = collect($request->puntajes);
        $puntajeFinalBase10 = $coleccionPuntajes->avg() * 2; 

        // 1. Guardar Evaluación Principal
        $evaluacion = new Evaluacion();
        $evaluacion->dia_evaluacion = now()->day;
        $evaluacion->mes_evaluacion = now()->month;
        $evaluacion->anio_evaluacion = now()->year;
        $evaluacion->puntaje_total  = $puntajeFinalBase10;
        $evaluacion->proveedor_id   = $id; // El ID estándar del proveedor
        $evaluacion->orden_id       = null; 
        $evaluacion->save();

        // 2. Guardar el desglose en la tabla pivote
        foreach ($request->puntajes as $criterio_id => $estrellaSeleccionada) {
            EvaluacionCriterio::create([
                'puntaje_obt'   => $estrellaSeleccionada,
                'evaluacion_id' => $evaluacion->id, // El ID estándar autogenerado
                'criterio_id'   => $criterio_id
            ]);
        }

        return redirect()->route('proveedores.eval_general')
                         ->with('success', 'La evaluación ha sido guardada exitosamente.');
    }
}