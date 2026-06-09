<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        Proveedor::create([
            'razon_social' => 'Corporación Metalúrgica del Centro C.A.',
            'rif' => 'J-30123456-7',
            'telefono_proveedor' => '+58 212-5551234', // Usando tu fallback de campo
            'correo_proveedor' => 'Griferia@fundicionpacifico.com',
            'direccion' => 'Caracas',
        ]);

        Proveedor::create([
            'razon_social' => 'Suministros Industriales y Griferías Pacific, J.V.',
            'rif' => 'J-40567890-1',
            'telefono_proveedor' => '+58 241-8884321',
            'correo_proveedor' => 'Griferia@fundicionpacifico.com',
            'direccion' => 'Caracas',
        ]);

        Proveedor::create([
            'razon_social' => 'Fundiciones Al開ación Avanzada S.A.',
            'rif' => 'J-29987654-3',
            'telefono_proveedor' => '+58 251-7776565',
            'correo_proveedor' => 'Griferia@fundicionpacifico.com',
            'direccion' => 'Caracas',
        ]);
    }
}