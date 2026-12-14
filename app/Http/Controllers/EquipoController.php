<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Models\Equipo;
use App\Models\Categoria;

class EquipoController extends Controller
{

    public function index(Request $request)
    {
        $datos = $request->validate([
            'consultar' => 'nullable|integer|min:1',
        ]);

        $busqueda = trim($request->input('buscar', ''));
        $cantidad = $request->attributes->get('por_pagina', 10);
        $nombreCookie = 'equipos_recientes_' . $request->user()->id;
        $ids = json_decode(
            (string) $request->cookie($nombreCookie, '[]'),
            true
        );

        if (!is_array($ids)) {
            $ids = [];
        }

        $ids = array_values(array_unique(array_filter(
            $ids,
            fn($id) => is_int($id) && $id > 0
        )));

        $ids = array_slice($ids, 0, 5);

        $consulta = Equipo::with(['categoria', 'imagenes']);

        if (!empty($datos['consultar'])) {
            $consultado = Equipo::findOrFail($datos['consultar']);

            array_unshift($ids, $consultado->id);

            $ids = array_slice(
                array_values(array_unique($ids)),
                0,
                5
            );

            $consulta->whereKey($consultado->id);
        } elseif ($busqueda !== '') {
            $consulta->where(function ($query) use ($busqueda) {
                $query->where('codigo', 'like', "%{$busqueda}%")
                    ->orWhere('nombre', 'like', "%{$busqueda}%");
            });
        }

        $encontrados = Equipo::whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $recientes = collect($ids)
            ->map(fn($id) => $encontrados->get($id))
            ->filter()
            ->values();

        if (!empty($datos['consultar'])) {
            Cookie::queue(
                $nombreCookie,
                json_encode($recientes->pluck('id')->all()),
                60 * 24 * 14
            );
        }

        $equipos = $consulta
            ->orderBy('nombre')
            ->paginate($cantidad)
            ->withQueryString();

        return view('equipos.index', compact(
            'equipos',
            'busqueda',
            'recientes',
            'cantidad'
        ));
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
        $equipo->load('imagenes');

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
        $eliminado = DB::transaction(function () use ($equipo) {
            $equipoActual = Equipo::lockForUpdate()
                ->findOrFail($equipo->id);

            $tienePrestamosActivos = $equipoActual->prestamos()
                ->whereIn('estado', [
                    'solicitado',
                    'aprobado',
                    'entregado',
                ])
                ->exists();

            if ($tienePrestamosActivos) {
                return false;
            }

            $equipoActual->delete();

            return true;
        }, 3);

        if (!$eliminado) {
            return redirect()->route('equipos.index')
                ->with('error', 'No se puede eliminar un equipo con préstamos activos.');
        }

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
