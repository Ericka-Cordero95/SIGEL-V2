<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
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
    public function store(GuardarProveedorRequest $request)
    {
        $datos = $request->validated();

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
    public function update(
        GuardarProveedorRequest $request,
        Proveedor $proveedor
    ) {
        $datos = $request->validated();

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