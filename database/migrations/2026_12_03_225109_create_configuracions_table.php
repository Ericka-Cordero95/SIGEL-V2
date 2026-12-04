<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla para guardar las reglas configurables.
    public function up(): void
    {
        Schema::create('configuracion', function (Blueprint $table) {
            $table->id();

            // Cada regla tiene una clave que no se puede repetir.
            $table->string('clave', 100)->unique();

            // Permite guardar numeros como texto y listas de dominios.
            $table->text('valor');

            // Guarda las fechas de creacion y actualizacion.
            $table->timestamps();
        });
    }

    // Elimina esta tabla cuando se revierte la migracion.
    public function down(): void
    {
        Schema::dropIfExists('configuracion');
    }
};