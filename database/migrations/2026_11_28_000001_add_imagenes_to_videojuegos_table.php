<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->text('imagenes')->nullable()->after('portada');
        });
    }

    public function down(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->dropColumn('imagenes');
        });
    }
};
