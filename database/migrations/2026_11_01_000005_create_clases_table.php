<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('clases')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('clases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_id')->constrained('tutores')->cascadeOnDelete();
            $table->foreignId('materia_id')->constrained('materias')->cascadeOnDelete();
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->unsignedSmallInteger('duracion_min');
            $table->decimal('precio_total', 8, 2);
            $table->decimal('comision_porcentaje', 5, 2);
            $table->decimal('comision_monto', 8, 2);
            $table->decimal('monto_tutor', 8, 2);
            $table->enum('estado', ['pendiente_pago', 'pendiente', 'aceptada', 'rechazada', 'cancelada', 'completada'])
                  ->default('pendiente_pago');
            $table->string('sala_jitsi', 100)->nullable();
            $table->string('notas')->nullable();
            $table->boolean('pago_liberado')->default(false);
            $table->boolean('recordatorio_enviado')->default(false);
            $table->timestamps();

            $table->index(['tutor_id', 'fecha']);
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clases');
    }
};
