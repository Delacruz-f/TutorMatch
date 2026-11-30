<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pagos')) {
            return; // ya existe (base de datos previa): no se toca
        }

        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->nullable()->constrained('clases')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('concepto', ['clase', 'suscripcion'])->default('clase');
            $table->enum('metodo', ['yape', 'plin', 'tarjeta']);
            $table->decimal('monto', 8, 2);
            $table->enum('estado', ['pendiente', 'pagado', 'fallido', 'reembolsado'])->default('pendiente');
            $table->string('referencia', 100)->nullable();
            $table->string('comprobante_imagen')->nullable();
            $table->dateTime('pagado_en')->nullable();
            $table->timestamps();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
