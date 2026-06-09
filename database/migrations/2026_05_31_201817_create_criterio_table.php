<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('criterio', function (Blueprint $table) {
        $table->id(); // PK personalizada
        $table->string('nombre_criterio', 150);
        $table->integer('puntaje_max')->default(5); // 5 estrellas
        $table->text('descripcion_criterio');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criterio');
    }
};
