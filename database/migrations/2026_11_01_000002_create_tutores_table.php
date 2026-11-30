<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tutores')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('tutores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('universidad', 150);
            $table->string('carrera', 150);
            $table->string('dni_numero', 15)->nullable();
            $table->string('dni_foto')->nullable();
            $table->string('cv_archivo')->nullable();
            $table->decimal('precio_hora', 8, 2);
            $table->enum('aprobacion', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->string('motivo_rechazo')->nullable();
            $table->enum('plan', ['basico', 'destacado', 'premium'])->default('basico');
            $table->date('plan_vence')->nullable();
            $table->decimal('calificacion_promedio', 3, 2)->default(0);
            $table->unsignedInteger('total_resenas')->default(0);
            $table->timestamps();

            $table->index('aprobacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutores');
    }
};
