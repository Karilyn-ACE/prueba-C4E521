<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Clase asociación entre Reserva y Salida.
     */
    public function up(): void
    {
        Schema::create('item_reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            // En cascada para no bloquear el borrado en cascada Tour -> Salida.
            $table->foreignId('salida_id')->constrained('salidas')->cascadeOnDelete();
            $table->unsignedInteger('cantidad_personas');
            $table->decimal('precio_unitario', 10, 2);
            $table->timestamps();

            $table->unique(['reserva_id', 'salida_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_reservas');
    }
};
