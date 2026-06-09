<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Fundamental para que funcionen tus consultas

class EstadisticaController extends Controller
{
    /**
     * MÉTODOS DE INICIO (Dashboard Principal)
     * Adaptado con Query Builder para usar tus tablas y columnas reales.
     */
    public function panel_inicio() // <-- Mantuve el nombre 'panel_inicio' para que tu ruta no falle
    {
        // 1. Métricas Generales
        $totalProveedores = DB::table('proveedor')->count();
        $totalOrdenes = DB::table('orden_compra')->count();
        $totalEvaluaciones = DB::table('evaluaciones')->count();
        
        // Promedio global
        $promedioNotaGlobal = DB::table('evaluaciones')->avg('puntaje_total') ?? 0; 

        // 2. TOP 3 PROVEEDORES CON MEJOR NOTA 
        $topProveedores = DB::table('proveedor')
            ->join('orden_compra', 'proveedor.id', '=', 'orden_compra.proveedor_id')
            ->join('evaluaciones', 'orden_compra.id', '=', 'evaluaciones.orden_compra_id')
            ->select(
                'proveedor.id',
                'proveedor.razon_social',
                DB::raw('AVG(evaluaciones.puntaje_total) as promedio_puntos')
            )
            ->groupBy('proveedor.id', 'proveedor.razon_social')
            ->orderBy('promedio_puntos', 'desc')
            ->take(3)
            ->get();

        // 3. Últimos Movimientos
        $ultimosMovimientos = DB::table('orden_compra')
            ->join('proveedor', 'orden_compra.proveedor_id', '=', 'proveedor.id')
            ->select('orden_compra.*', 'proveedor.razon_social')
            ->orderBy('orden_compra.id', 'desc') 
            ->take(3)
            ->get();

        // 4. Retornamos la vista (Asumiendo que tu vista se llama inicio.blade.php)
        return view('panel_inicio', compact(
            'totalProveedores', 
            'totalOrdenes', 
            'totalEvaluaciones', 
            'promedioNotaGlobal', 
            'topProveedores',
            'ultimosMovimientos'
        ));
    }

    /**
     * INTERFAZ: Estadísticas de Proveedores
     */
    public function proveedores()
    {
        $totalProveedores = DB::table('proveedor')->count();
        $totalOrdenes = DB::table('orden_compra')->count();
        $totalEvaluaciones = DB::table('evaluaciones')->count();
        $promedioNotaGlobal = DB::table('evaluaciones')->avg('puntaje_total') ?? 0;

        $topProveedores = DB::table('proveedor')
            ->join('orden_compra', 'proveedor.id', '=', 'orden_compra.proveedor_id')
            ->join('evaluaciones', 'orden_compra.id', '=', 'evaluaciones.orden_compra_id')
            ->select(
                'proveedor.id',
                'proveedor.razon_social',
                DB::raw('AVG(evaluaciones.puntaje_total) as promedio_puntos')
            )
            ->groupBy('proveedor.id', 'proveedor.razon_social')
            ->orderBy('promedio_puntos', 'desc')
            ->take(3)
            ->get();

        return view('proveedores.estadisticas', compact(
            'totalProveedores',
            'totalOrdenes',
            'totalEvaluaciones',
            'promedioNotaGlobal',
            'topProveedores'
        ));
    }

    /**
     * INTERFAZ: Estadísticas de Compras y Costos
     */
    public function compras()
    {
        $totalOrdenes = DB::table('orden_compra')->count();

        $tablaDetalle = 'detalle_orden_compras'; 
        $tablaMaterial = 'material';

        $gastoTotal = DB::table($tablaDetalle)
            ->sum(DB::raw('cantidad_material * precio_unitario')) ?? 0;

        $costoPromedio = $totalOrdenes > 0 ? ($gastoTotal / $totalOrdenes) : 0;
        $totalPiezas = DB::table($tablaDetalle)->sum('cantidad_material') ?? 0;

        $gastosPorMes = DB::table('orden_compra')
            ->join($tablaDetalle, 'orden_compra.id', '=', $tablaDetalle.'.orden_id')
            ->select('orden_compra.mes_emision', DB::raw('SUM('.$tablaDetalle.'.cantidad_material * '.$tablaDetalle.'.precio_unitario) as total_mes'))
            ->whereNotNull('orden_compra.mes_emision')
            ->groupBy('orden_compra.mes_emision')
            ->orderBy('orden_compra.mes_emision', 'asc')
            ->get();

        $meses = [];
        $totalesMeses = [];
        $nombresMeses = [1=>'Ene', 2=>'Feb', 3=>'Mar', 4=>'Abr', 5=>'May', 6=>'Jun', 7=>'Jul', 8=>'Ago', 9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dic'];
        
        foreach ($gastosPorMes as $gasto) {
            $mesInt = (int) $gasto->mes_emision;
            $meses[] = $nombresMeses[$mesInt] ?? 'Mes '.$mesInt;
            $totalesMeses[] = $gasto->total_mes;
        }

        $topMateriales = DB::table($tablaDetalle)
            ->join($tablaMaterial, $tablaDetalle.'.material_id', '=', $tablaMaterial.'.id')
            ->select(
                $tablaMaterial.'.id',
                $tablaMaterial.'.nombre_material',
                $tablaMaterial.'.marca',
                DB::raw('SUM('.$tablaDetalle.'.cantidad_material) as volumen_total'),
                DB::raw('SUM('.$tablaDetalle.'.cantidad_material * '.$tablaDetalle.'.precio_unitario) as gasto_total')
            )
            ->groupBy($tablaMaterial.'.id', $tablaMaterial.'.nombre_material', $tablaMaterial.'.marca')
            ->orderBy('gasto_total', 'desc')
            ->take(5)
            ->get();

        return view('compras.estadisticas_com_cos', compact(
            'totalOrdenes',
            'gastoTotal',
            'costoPromedio',
            'totalPiezas',
            'meses',
            'totalesMeses',
            'topMateriales'
        ));
    }
}