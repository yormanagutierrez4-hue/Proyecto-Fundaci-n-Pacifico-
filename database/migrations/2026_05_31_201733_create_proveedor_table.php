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
    Schema::create('proveedor', function (Blueprint $table) {
        $table->id();
        $table->string('razon_social');
        $table->string('telefono_proveedor'); 
        $table->string('correo_proveedor');
        $table->string('rif');
        $table->text('direccion');
        $table->string('tipo_material');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedor');
    }
};
