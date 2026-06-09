<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        Material::create([
            'nombre_material' => 'Válvula de Asiento de Bronce 1/2"',
            'marca' => 'FP Standard',
            'modelo' => 'V-01-BR',
            'unidad_medida' => 'Piezas',
        ]);

        Material::create([
            'nombre_material' => 'Cartucho Cerámico de Alta Resistencia 35mm',
            'marca' => 'Sedal',
            'modelo' => 'C-35-CER',
            'unidad_medida' => 'Unidades',
        ]);

        Material::create([
            'nombre_material' => 'Cuerpo de Monomando para Lavamanos (Zamak pesado)',
            'marca' => 'Fundición Pacífico',
            'modelo' => 'MM-LAV-2026',
            'unidad_medida' => 'Piezas',
        ]);

        Material::create([
            'nombre_material' => 'Aireador Anticalcáreo M24',
            'marca' => 'Neoperl',
            'modelo' => 'M24-Cálc',
            'unidad_medida' => 'Bolsas x 50u',
        ]);
    }
}