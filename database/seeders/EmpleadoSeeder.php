<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('empleado')->insert([
            [
                'nombres_empleado'   => 'Admin',
                'apellidos_empleado' => 'Principal',
                'cedula'             => 'V-10000000',
                'email_empleado'     => 'admin@fundicionpacifico.com',
                'telefono'           => '0414-1111111',
                'cargo'              => 'Gerente',
                'rol'                => 'Administrador',
                'contrasena'         => Hash::make('admin12345'), // Contraseña encriptada
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'nombres_empleado'   => 'Juan Carlos',
                'apellidos_empleado' => 'Pérez Gómez',
                'cedula'             => 'V-20000000',
                'email_empleado'     => 'jperez@fundicionpacifico.com',
                'telefono'           => '0412-2222222',
                'cargo'              => 'Analista de Compras',
                'rol'                => 'Empleado',
                'contrasena'         => Hash::make('usuario12345'), // Contraseña encriptada
                'created_at'         => now(),
                'updated_at'         => now(),
            ]
        ]);
    }
}