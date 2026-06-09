<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orden_compra', function (Blueprint $table) {
            $table->softDeletes(); // Esto crea 'deleted_at' automáticamente
        });

        Schema::table('detalle_orden_compras', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('orden_compra', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('detalle_orden_compras', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};