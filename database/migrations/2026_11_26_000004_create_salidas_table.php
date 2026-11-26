<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            // Composición: si se borra el Tour, se borran sus Salidas.
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            // Multiplicidad 0..1: la salida puede no tener guía asignado.
            $table->foreignId('guia_id')->nullable()->constrained('guias')->nullOnDelete();
            $table->dateTime('fecha');
            $table->unsignedInteger('cupos_disponibles');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
