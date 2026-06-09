<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluacion_criterio', function (Blueprint $table) {
            $table->id(); 
           
            $table->integer('puntaje_obt'); 
            
            // Foránea de evaluaciones
            $table->unsignedBigInteger('evaluacion_id');
            // Aquí le decimos que apunte a la columna 'id' literal de la tabla evaluaciones
            $table->foreign('evaluacion_id')->references('id')->on('evaluaciones')->onDelete('cascade');
            
            // Foránea de criterios
            $table->unsignedBigInteger('criterio_id');
            // Aquí le decimos que apunte a la columna 'id' literal de la tabla criterios
            $table->foreign('criterio_id')->references('id')->on('criterio')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluacion_criterio');
    }
};