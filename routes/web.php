<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\ReporteController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->get('/inicio', function () {
    return view('inicio');
})->name('inicio');

Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');

Route::get('/categorias/crear', [CategoriaController::class, 'create'])
    ->name('categorias.create');

Route::post('/categorias', [CategoriaController::class, 'store'])
    ->name('categorias.store');

Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])
    ->name('categorias.edit');

Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
    ->name('categorias.update');

Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
    ->name('categorias.destroy');

require __DIR__ . '/auth.php';

Route::get('/equipos', [EquipoController::class, 'index'])
    ->name('equipos.index');

Route::post('/equipos', [EquipoController::class, 'store'])
    ->name('equipos.store');

Route::get('/equipos/crear', [EquipoController::class, 'create'])
    ->name('equipos.create');

Route::get('/equipos/{equipo}/editar', [EquipoController::class, 'edit'])
    ->name('equipos.edit');

Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])
    ->name('equipos.update');

Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])
    ->name('equipos.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/prestamos', [PrestamoController::class, 'index'])
        ->name('prestamos.index');

    Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
        ->name('prestamos.create');

    Route::post('/prestamos', [PrestamoController::class, 'store'])
        ->name('prestamos.store');

    Route::patch('/prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])
        ->name('prestamos.devolver');

    Route::get('/calendario', [CalendarioController::class, 'index'])
        ->name('calendario.index');

    Route::get('/reportes/equipos', [ReporteController::class, 'equiposMasUsados'])
        ->name('reportes.equipos');

    Route::get('/reportes/equipos/csv', [ReporteController::class, 'exportarEquiposCsv'])
        ->name('reportes.equipos.csv');

    Route::get('/reportes/reservas', [ReporteController::class, 'reservasPorUsuario'])
        ->name('reportes.reservas');

    Route::get('/reportes/reservas/csv', [ReporteController::class, 'exportarReservasCsv'])
        ->name('reportes.reservas.csv');
});
