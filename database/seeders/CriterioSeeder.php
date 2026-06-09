<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CriterioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('criterio')->insert([
            [
                'nombre_criterio' => 'Calidad de Materiales y Materia Prima',
                'descripcion_criterio' => 'Evaluación del grado de pureza de los metales, aleaciones e insumos entregados, verificando que cumplan con las tolerancias y especificaciones técnicas requeridas por los hornos.',
                'puntaje_max' => 5, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nombre_criterio' => 'Confiabilidad en Tiempos de Entrega',
                'descripcion_criterio' => 'Nivel de cumplimiento de los plazos estipulados en las órdenes de compra. Crucial para evitar paradas forzadas en las líneas de colada y moldeo.',
                'puntaje_max' => 5, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nombre_criterio' => 'Soporte y Documentación Técnica',
                'descripcion_criterio' => 'Entrega oportuna de certificados de análisis químico de colada (Mill Test Reports), guías de despacho claras y eficiencia en el manejo de reclamos por materiales defectuosos.',
                'puntaje_max' => 5, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nombre_criterio' => 'Competitividad y Condiciones Comerciales',
                'descripcion_criterio' => 'Estabilidad de las cotizaciones ante las fluctuaciones del mercado metalúrgico, plazos de financiamiento otorgados y flexibilidad ante cambios en los volúmenes solicitados.',
                'puntaje_max' => 5, 'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }
}