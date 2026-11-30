<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('resenas')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('resenas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->unique()->constrained('clases')->cascadeOnDelete();
            $table->foreignId('estudiante_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_id')->constrained('tutores')->cascadeOnDelete();
            $table->unsignedTinyInteger('calificacion'); // 1 a 5
            $table->text('comentario')->nullable();
            $table->text('respuesta_tutor')->nullable();
            $table->enum('estado', ['visible', 'oculta'])->default('visible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resenas');
    }
};
