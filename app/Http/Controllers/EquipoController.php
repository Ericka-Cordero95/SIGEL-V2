<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Categoria;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('categoria')->orderBy('nombre')->get();
        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('equipos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:50|unique:equipos,codigo',
            'nombre' => 'required|string|max:100',
            'categoria_id' => 'required|integer|exists:categorias,id,eliminado_en,NULL',
            'estado' => 'required|in:habilitado,no_habilitado',
        ], [
            'codigo.unique' => 'Ya existe un equipo con ese código.',
            'categoria_id.exists' => 'La categoría seleccionada no es válida.',
        ]);

        Equipo::create($datos);
        return redirect()->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function edit(Equipo $equipo)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('equipos.edit', compact('equipo', 'categorias'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:50|unique:equipos,codigo,' . $equipo->id,
            'nombre' => 'required|string|max:100',
            'categoria_id' => 'required|integer|exists:categorias,id,eliminado_en,NULL',
            'estado' => 'required|in:habilitado,no_habilitado',
        ], [
            'codigo.unique' => 'Ya existe un equipo con ese código.',
            'categoria_id.exists' => 'La categoría seleccionada no es válida.',
        ]);

        $equipo->update($datos);
        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
