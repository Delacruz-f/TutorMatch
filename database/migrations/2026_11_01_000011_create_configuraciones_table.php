<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('configuraciones')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('configuraciones', function (Blueprint $table) {
            $table->string('clave', 60)->primary();
            $table->string('valor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
