<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crear tabla para asociar varios equipos a un préstamo.
        Schema::create('prestamo_equipos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prestamo_id')
                ->constrained('prestamos')
                ->cascadeOnDelete();

            $table->unsignedInteger('equipo_id');

            $table->foreign('equipo_id')
                ->references('id')
                ->on('equipos');

            $table->unique(['prestamo_id', 'equipo_id']);
        });

        // Conservar los equipos de los préstamos existentes.
        $prestamos = DB::table('prestamos')->get();

        foreach ($prestamos as $prestamo) {
            DB::table('prestamo_equipos')->insert([
                'prestamo_id' => $prestamo->id,
                'equipo_id' => $prestamo->equipo_id,
            ]);
        }

        // MariaDB permite modificar ENUM mediante ALTER TABLE.
        // SQLite no admite esta instrucción.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE prestamos
                MODIFY estado ENUM(
                    'activo',
                    'solicitado',
                    'aprobado',
                    'entregado',
                    'devuelto',
                    'cancelado'
                ) NOT NULL DEFAULT 'solicitado'
            ");
        }

        // Los préstamos activos existentes se consideran entregados.
        DB::table('prestamos')
            ->where('estado', 'activo')
            ->update(['estado' => 'entregado']);

        // Dejar únicamente los cinco estados requeridos en MariaDB.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE prestamos
                MODIFY estado ENUM(
                    'solicitado',
                    'aprobado',
                    'entregado',
                    'devuelto',
                    'cancelado'
                ) NOT NULL DEFAULT 'solicitado'
            ");
        }
    }

    public function down(): void
    {
        // Restaurar los estados anteriores en MariaDB.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE prestamos
                MODIFY estado ENUM(
                    'activo',
                    'solicitado',
                    'aprobado',
                    'entregado',
                    'devuelto',
                    'cancelado'
                ) NOT NULL DEFAULT 'activo'
            ");
        }

        DB::table('prestamos')
            ->whereIn('estado', [
                'solicitado',
                'aprobado',
                'entregado',
                'cancelado'
            ])
            ->update(['estado' => 'activo']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE prestamos
                MODIFY estado ENUM('activo', 'devuelto')
                NOT NULL DEFAULT 'activo'
            ");
        }

        Schema::dropIfExists('prestamo_equipos');
    }
};
