<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstadisticaController extends Controller
{
    public function proveedores()
    {
        // 1. Contador de proveedores
        $totalProveedores = DB::table('proveedor')->count();

        // 2. Contador de órdenes de compra
        $totalOrdenes = DB::table('orden_compra')->count();

        // 3. Total de evaluaciones
        $totalEvaluaciones = DB::table('evaluaciones')->count();

        // 4. Calificación promedio global
        $promedioNotaGlobal = DB::table('evaluaciones')->avg('puntaje_total') ?? 0;

        // 5. TOP 3 PROVEEDORES CON MEJOR NOTA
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

    public function compras()
    {
        // 1. Contador de órdenes de compra
        $totalOrdenes = DB::table('orden_compra')->count();

        // Nombres de tus tablas reales de la base de datos
        $tablaDetalle = 'detalle_orden_compras'; 
        $tablaMaterial = 'material';

        // 2. Gasto total
        $gastoTotal = DB::table($tablaDetalle)
            ->sum(DB::raw('cantidad_material * precio_unitario')) ?? 0;

        // 3. Costo promedio por orden (Evitando división por cero)
        $costoPromedio = $totalOrdenes > 0 ? ($gastoTotal / $totalOrdenes) : 0;

        // 4. Total de piezas solicitadas
        $totalPiezas = DB::table($tablaDetalle)->sum('cantidad_material') ?? 0;

        // GRÁFICO: Agrupar el gasto por el mes_emision real
        // CORRECCIÓN: Relación corregida usando 'orden_id'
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

        // TABLA TOP: Los 5 materiales con mayor inversión económica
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