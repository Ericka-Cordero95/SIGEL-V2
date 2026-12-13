<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'semana' => 'nullable|date_format:Y-m-d',
            'equipo_id' => 'nullable|integer|exists:equipos,id,eliminado_en,NULL',
        ]);

        $inicio = Carbon::parse($datos['semana'] ?? today())
            ->startOfWeek(Carbon::MONDAY);

        $fin = $inicio->copy()->addDays(6);

        $dias = [];

        for ($i = 0; $i < 7; $i++) {
            $dias[] = $inicio->copy()->addDays($i);
        }

        // Equipos disponibles para el filtro.
        $todosEquipos = Equipo::orderBy('nombre')->get();

        // Equipos que se mostrarán en el calendario.
        $equipos = Equipo::when(
            isset($datos['equipo_id']),
            function ($consulta) use ($datos) {
                $consulta->where('id', $datos['equipo_id']);
            }
        )
            ->orderBy('nombre')
            ->get();

        // Cargar todos los equipos asociados a cada préstamo.
        $prestamos = Prestamo::whereIn('estado', [
            'solicitado',
            'aprobado',
            'entregado'
        ])->whereDate('fecha_inicio', '<=', $fin->toDateString())
            ->whereDate('fecha_fin_prevista', '>=', $inicio->toDateString())
            ->with('equipos')
            ->get();

        $ocupacion = [];

        foreach ($equipos as $equipo) {
            foreach ($dias as $dia) {
                $fecha = $dia->toDateString();

                $ocupado = $prestamos->contains(
                    function ($prestamo) use ($equipo, $fecha) {
                        return $prestamo->equipos->contains('id', $equipo->id)
                            && $prestamo->fecha_inicio->toDateString() <= $fecha
                            && $prestamo->fecha_fin_prevista->toDateString() >= $fecha;
                    }
                );

                $ocupacion[$equipo->id][$fecha] =
                    $equipo->estado !== 'habilitado' || $ocupado;
            }
        }

        return view('calendario.index', compact(
            'todosEquipos',
            'equipos',
            'dias',
            'inicio',
            'fin',
            'ocupacion'
        ));
    }
}
