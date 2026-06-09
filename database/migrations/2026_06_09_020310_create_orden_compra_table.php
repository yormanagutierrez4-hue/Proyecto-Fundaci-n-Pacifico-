<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orden_compra', function (Blueprint $table) {
            $table->id(); 
            
            $table->string('codigo_orden')->unique(); // Ej: OC-2026-0001
            $table->date('fecha_emision');
            $table->integer('dia_emision');
            $table->integer('mes_emision');
            $table->integer('anio_emision');
            $table->decimal('total_orden', 12, 2)->default(0.00);
            $table->string('estado_orden')->default('Emitida'); // Emitida, Recibida, Cancelada
            
            // 💡 SOLUCIÓN: Campos de condiciones y legalidad agregados
            $table->text('terminos_condiciones')->nullable(); 
            $table->string('documentacion_tecnica')->nullable(); 

            // Relaciones en singular
            $table->foreignId('proveedor_id')->constrained('proveedor')->onDelete('cascade');
            $table->foreignId('empleado_id')->constrained('empleado')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_compra');
    }
};