<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->text('requisitos_tecnicos')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->json('requisitos_tecnicos')->nullable()->change();
        });
    }
};
