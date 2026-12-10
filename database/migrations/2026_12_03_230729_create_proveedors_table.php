<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla de proveedores.
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();

            // El nombre es obligatorio.
            $table->string('nombre', 150);

            // Los datos de contacto son opcionales.
            $table->string('correo', 150)->nullable();
            $table->string('telefono', 30)->nullable();

            // Permite guardar detalles adicionales del proveedor.
            $table->text('informacion_general')->nullable();

            // Guarda las fechas de creacion y actualizacion.
            $table->timestamps();
        });
    }

    // Elimina esta tabla cuando se revierte la migracion.
    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};