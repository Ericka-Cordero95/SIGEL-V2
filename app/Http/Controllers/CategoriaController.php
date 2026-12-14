<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = trim($request->input('buscar', ''));

        $cantidad = $request->attributes->get('por_pagina', 10);

        $consulta = Categoria::query();

        if ($busqueda !== '') {
            $consulta->where('nombre', 'like', "%{$busqueda}%");
        }

        $categorias = $consulta
            ->orderBy('nombre')
            ->paginate($cantidad)
            ->withQueryString();

        return view('categorias.index', compact(
            'categorias',
            'busqueda',
            'cantidad'
        ));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'dias_max_prestamo' => 'required|integer|min:1',
        ], [
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'dias_max_prestamo.min' => 'Los días máximos deben ser al menos 1.',
        ]);

        Categoria::create($datos);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre,' . $categoria->id,
            'dias_max_prestamo' => 'required|integer|min:1',
        ], [
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'dias_max_prestamo.min' => 'Los días máximos deben ser al menos 1.',
        ]);

        $categoria->update($datos);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->equipos()->exists()) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar una categoría con equipos registrados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
