<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de categorias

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


// Rutas de proveedores

// El administrador y el operador pueden consultar proveedores.
Route::middleware(['auth', 'rol:administrador,operador'])->group(function () {
    Route::get('/proveedores', [ProveedorController::class, 'index'])
        ->middleware('paginacion:proveedores')
        ->name('proveedores.index');
});

// Solo el administrador puede gestionar proveedores.
Route::middleware(['auth', 'rol:administrador'])->group(function () {
    Route::get('/proveedores/crear', [ProveedorController::class, 'create'])
        ->name('proveedores.create');

    Route::post('/proveedores', [ProveedorController::class, 'store'])
        ->name('proveedores.store');

    Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class, 'edit'])
        ->name('proveedores.edit');

    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])
        ->name('proveedores.update');

    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])
        ->name('proveedores.destroy');
});


// Rutas de usuarios

// Solo el administrador puede gestionar usuarios.
Route::middleware(['auth', 'rol:administrador'])->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->middleware('paginacion:usuarios')
        ->name('usuarios.index');

    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
        ->name('usuarios.create');

    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->name('usuarios.store');

    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])
        ->name('usuarios.edit');

    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
        ->name('usuarios.update');

    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
        ->name('usuarios.destroy');
});