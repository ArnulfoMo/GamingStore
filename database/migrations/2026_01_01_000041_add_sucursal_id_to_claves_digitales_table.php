<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claves_digitales', function (Blueprint $table) {
            $table->foreignId('sucursal_id')->nullable()->after('producto_variante_id')
                ->constrained('sucursales')->restrictOnDelete();
            $table->index(['sucursal_id', 'producto_variante_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::table('claves_digitales', function (Blueprint $table) {
            $table->dropForeign(['sucursal_id']);
            $table->dropIndex(['sucursal_id', 'producto_variante_id', 'estado']);
            $table->dropColumn('sucursal_id');
        });
    }
};