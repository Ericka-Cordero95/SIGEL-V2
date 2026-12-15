<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuscarCategoriaRequest;
use App\Http\Requests\GuardarCategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index(BuscarCategoriaRequest $request)
    {
        $busqueda = trim($request->validated('buscar') ?? '');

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

    public function store(GuardarCategoriaRequest $request)
    {
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(
        GuardarCategoriaRequest $request,
        Categoria $categoria
    ) {
        $categoria->update($request->validated());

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
