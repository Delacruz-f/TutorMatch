<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('retiros')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('retiros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('tutores')->cascadeOnDelete();
            $table->decimal('monto', 8, 2);
            $table->enum('metodo', ['yape', 'plin']);
            $table->string('numero_cuenta', 20);
            $table->enum('estado', ['pendiente', 'pagado', 'rechazado'])->default('pendiente');
            $table->dateTime('procesado_en')->nullable();
            $table->timestamps();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retiros');
    }
};
