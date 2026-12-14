<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class EquipoImagenController extends Controller
{
    public function store(Request $request, Equipo $equipo)
    {
        $datos = $request->validate([
            'imagenes' => 'required|array|min:1',
            'imagenes.*' => 'required|image|mimes:jpg,jpeg,png,webp|extensions:jpg,jpeg,png,webp|max:2048',
        ], [
            'imagenes.required' => 'Debe seleccionar al menos una imagen.',
            'imagenes.*.image' => 'El archivo debe ser una imagen válida.',
            'imagenes.*.mimes' => 'Solo se permiten imágenes JPG, PNG y WEBP.',
            'imagenes.*.extensions' => 'La extensión del archivo no está permitida.',
            'imagenes.*.max' => 'Cada imagen debe pesar como máximo 2 MB.',
        ]);

        $rutas = [];

        try {
            DB::transaction(function () use ($datos, $equipo, &$rutas) {
                foreach ($datos['imagenes'] as $imagen) {
                    $ruta = $imagen->store('equipos', 'local');

                    if (!$ruta) {
                        throw new RuntimeException(
                            'No se pudo almacenar la imagen.'
                        );
                    }

                    $rutas[] = $ruta;

                    $equipo->imagenes()->create([
                        'ruta' => $ruta,
                    ]);
                }
            });
        } catch (Throwable $error) {
            if (!empty($rutas)) {
                Storage::disk('local')->delete($rutas);
            }

            throw $error;
        }

        return redirect()->route('equipos.edit', $equipo->id)
            ->with('success', 'Imágenes registradas correctamente.');
    }

    public function show(Equipo $equipo, int $imagen)
    {
        $registro = $equipo->imagenes()->findOrFail($imagen);

        abort_unless(
            Storage::disk('local')->exists($registro->ruta),
            404
        );

        return response()->file(
            Storage::disk('local')->path($registro->ruta),
            [
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    public function destroy(Equipo $equipo, int $imagen)
    {
        $registro = $equipo->imagenes()->findOrFail($imagen);

        $ruta = $registro->ruta;

        $registro->delete();

        Storage::disk('local')->delete($ruta);

        return redirect()->route('equipos.edit', $equipo->id)
            ->with('success', 'Imagen eliminada correctamente.');
    }
}
