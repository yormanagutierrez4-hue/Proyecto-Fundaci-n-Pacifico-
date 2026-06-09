<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Esto le dice a Laravel en qué orden ejecutar tus nuevos seeders
        $this->call([
            EmpleadoSeeder::class,
            ProveedorSeeder::class,
            MaterialSeeder::class,
            CriterioSeeder::class,
        ]);
    }
}