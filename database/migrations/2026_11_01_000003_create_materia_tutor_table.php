<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('materia_tutor')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('materia_tutor', function (Blueprint $table) {
            $table->foreignId('tutor_id')->constrained('tutores')->cascadeOnDelete();
            $table->foreignId('materia_id')->constrained('materias')->cascadeOnDelete();

            $table->primary(['tutor_id', 'materia_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materia_tutor');
    }
};
