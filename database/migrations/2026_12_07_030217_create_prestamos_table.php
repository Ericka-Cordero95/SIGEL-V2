
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedInteger('equipo_id');
            $table->foreign('usuario_id')
                ->references('id')
                ->on('users');
            $table->foreign('equipo_id')
                ->references('id')
                ->on('equipos');
            $table->date('fecha_inicio');
            $table->date('fecha_fin_prevista');
            $table->date('fecha_devolucion_real')->nullable();
            $table->enum('estado', ['activo', 'devuelto'])
                ->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
