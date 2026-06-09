<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluaciones', function (Blueprint $table) {
            // 1. Llave primaria de la evaluación
            $table->id(); 
            
            // 2. Llaves foráneas con nombres claros y únicos
            $table->unsignedBigInteger('orden_compra_id'); // <-- ¡Aquí está la que Laravel no encontraba!
            $table->foreign('orden_compra_id')->references('id')->on('orden_compra')->onDelete('cascade');
            
            $table->unsignedBigInteger('proveedor_id'); // <-- ¡La que causó tu primer error!
            // (Opcional) Si tienes tabla de proveedores, descomenta la siguiente línea:
            // $table->foreign('proveedor_id')->references('id')->on('proveedores')->onDelete('cascade');

            // 3. Resto de los campos
            $table->integer('dia_evaluacion');
            $table->integer('mes_evaluacion');
            $table->integer('anio_evaluacion');
            $table->decimal('puntaje_total', 4, 2); 
            $table->text('comentarios')->nullable(); // Agregada porque la envías desde el form
            
            // 4. Fechas de creación y actualización
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones');
    }
};