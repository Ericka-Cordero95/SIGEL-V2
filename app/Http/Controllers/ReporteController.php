<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    private function protegerCsv(string $valor): string
    {
        if (preg_match('/^[\s\x00-\x1F]*[=+\-@＝＋－＠]|^[\x00-\x1F]/u', $valor)) {
            return "'" . $valor;
        }

        return $valor;
    }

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
            ->join('prestamo_equipos', 'prestamos.id', '=', 'prestamo_equipos.prestamo_id')
            ->join('equipos', 'prestamo_equipos.equipo_id', '=', 'equipos.id')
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
        $consulta = $this->consultarEquipos($request);

        return response()->streamDownload(function () use ($consulta) {
            $archivo = fopen('php://output', 'w');

            // Facilita que Excel reconozca las tildes y la ñ.
            fwrite($archivo, "\xEF\xBB\xBF");

            fputcsv($archivo, [
                'Código',
                'Equipo',
                'Total de préstamos',
            ], ',');

            foreach ($consulta->cursor() as $equipo) {
                fputcsv($archivo, [
                    $this->protegerCsv($equipo->codigo),
                    $this->protegerCsv($equipo->nombre),
                    $equipo->total_prestamos,
                ], ',', '"', '');
            }

            fclose($archivo);
        }, 'equipos_mayor_uso.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // SEGUNDO REPORTE: DISPOSITIVOS RESERVADOS POR USUARIO

    private function consultarReservas(Request $request)
    {
        $datos = $request->validate([
            'usuario_id' => 'nullable|integer|exists:users,id',
            'fecha_inicio' => 'nullable|required_with:fecha_fin|date',
            'fecha_fin' => 'nullable|required_with:fecha_inicio|date|after_or_equal:fecha_inicio',
        ], [
            'usuario_id.integer' => 'El usuario seleccionado no es válido.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',
            'fecha_inicio.required_with' => 'Debe indicar la fecha de inicio.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_fin.required_with' => 'Debe indicar la fecha de fin.',
            'fecha_fin.date' => 'La fecha de fin no es válida.',
            'fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
        ]);

        $consulta = DB::table('prestamos')
            ->join('users', 'prestamos.usuario_id', '=', 'users.id')
            ->join('prestamo_equipos', 'prestamos.id', '=', 'prestamo_equipos.prestamo_id')
            ->join('equipos', 'prestamo_equipos.equipo_id', '=', 'equipos.id')
            ->select(
                'prestamos.id',
                'users.name as usuario',
                'equipos.codigo',
                'equipos.nombre as equipo',
                'prestamos.fecha_inicio',
                'prestamos.fecha_fin_prevista',
                'prestamos.estado'
            );

        if (!empty($datos['usuario_id'])) {
            $consulta->where(
                'prestamos.usuario_id',
                $datos['usuario_id']
            );
        }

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
            ->orderByDesc('prestamos.fecha_inicio')
            ->orderByDesc('prestamos.id');
    }

    public function reservasPorUsuario(Request $request)
    {
        $reservas = $this->consultarReservas($request)
            ->paginate(10)
            ->withQueryString();

        $usuarios = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('reportes.reservas', compact('reservas', 'usuarios'));
    }

    public function exportarReservasCsv(Request $request)
    {
        $consulta = $this->consultarReservas($request);

        return response()->streamDownload(function () use ($consulta) {
            $archivo = fopen('php://output', 'w');

            // Permite reconocer correctamente los caracteres en Excel.
            fwrite($archivo, "\xEF\xBB\xBF");

            fputcsv($archivo, [
                'Usuario',
                'Código',
                'Equipo',
                'Fecha de inicio',
                'Fecha de devolución prevista',
                'Estado',
            ], ',');

            foreach ($consulta->cursor() as $reserva) {
                fputcsv($archivo, [
                    $this->protegerCsv($reserva->usuario),
                    $this->protegerCsv($reserva->codigo),
                    $this->protegerCsv($reserva->equipo),
                    $reserva->fecha_inicio,
                    $reserva->fecha_fin_prevista,
                    $reserva->estado,
                ], ',', '"', '');
            }

            fclose($archivo);
        }, 'reservas_por_usuario.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
