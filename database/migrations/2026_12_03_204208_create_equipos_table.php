<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('categoria_id');
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 100);
            $table->enum('estado', ['habilitado', 'no_habilitado'])
                ->default('habilitado');
            $table->unsignedInteger('version')->default(1);
            $table->dateTime('eliminado_en')->nullable();

            $table->foreign('categoria_id')
                ->references('id')
                ->on('categorias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
