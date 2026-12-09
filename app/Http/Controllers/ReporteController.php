<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    private function consultarEquipos(Request $request)
    {
        $datos = $request->validate([
            'fecha_inicio' => 'nullable|required_with:fecha_fin|date',
            'fecha_fin' => 'nullable|required_with:fecha_inicio|date|after_or_equal:fecha_inicio',
        ], [
            'fecha_inicio.required_with' => 'Debe indicar la fecha de inicio.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_fin.required_with' => 'Debe indicar la fecha de fin.',
            'fecha_fin.date' => 'La fecha de fin no es válida.',
            'fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
        ]);

        $consulta = DB::table('prestamos')
            ->join('equipos', 'prestamos.equipo_id', '=', 'equipos.id')
            ->select(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre'
            )
            ->selectRaw('COUNT(prestamos.id) as total_prestamos');

        if (!empty($datos['fecha_inicio'])) {
            $consulta->whereDate(
                'prestamos.fecha_inicio',
                '>=',
                $datos['fecha_inicio']
            );
        }

        if (!empty($datos['fecha_fin'])) {
            $consulta->whereDate(
                'prestamos.fecha_inicio',
                '<=',
                $datos['fecha_fin']
            );
        }

        return $consulta
            ->groupBy(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre'
            )
            ->orderByDesc('total_prestamos')
            ->orderBy('equipos.id');
    }

    public function equiposMasUsados(Request $request)
    {
        $equipos = $this->consultarEquipos($request)
            ->paginate(10)
            ->withQueryString();

        return view('reportes.equipos', compact('equipos'));
    }

    public function exportarEquiposCsv(Request $request)
    {
        $equipos = $this->consultarEquipos($request)->get();

        return response()->streamDownload(function () use ($equipos) {
            $archivo = fopen('php://output', 'w');

            // Facilita que Excel reconozca las tildes y la ñ.
            fwrite($archivo, "\xEF\xBB\xBF");

            fputcsv($archivo, [
                'Código',
                'Equipo',
                'Total de préstamos',
            ], ';');

            foreach ($equipos as $equipo) {
                fputcsv($archivo, [
                    $equipo->codigo,
                    $equipo->nombre,
                    $equipo->total_prestamos,
                ], ';');
            }

            fclose($archivo);
        }, 'equipos_mayor_uso.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
