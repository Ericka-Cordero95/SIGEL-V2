<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    // Muestra los proveedores registrados.
    // Muestra los proveedores registrados.
public function index(Request $request)
{
    $cantidad = $request->attributes->get('por_pagina', 10);

    $proveedores = Proveedor::orderBy('nombre')
        ->paginate($cantidad)
        ->withQueryString();

    return view('proveedores.index', compact(
        'proveedores',
        'cantidad'
    ));
}

    // Muestra el formulario de registro.
    public function create()
    {
        return view('proveedores.create');
    }

    // Guarda un proveedor nuevo.
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'correo' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:30',
            'informacion_general' => 'nullable|string',
        ]);

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }


    // Muestra el formulario de edición.
    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    // Actualiza los datos del proveedor.
    public function update(Request $request, Proveedor $proveedor)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'correo' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:30',
            'informacion_general' => 'nullable|string',
        ]);

        $proveedor->update($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    // Elimina un proveedor.
public function destroy(Proveedor $proveedor)
{
    $proveedor->delete();

    return redirect()->route('proveedores.index')
        ->with('success', 'Proveedor eliminado correctamente.');
}

}
