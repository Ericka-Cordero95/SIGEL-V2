<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Services\ValidarDuracionPrestamo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    public function index()
    {
        $consulta = Prestamo::with(['usuario', 'equipos']);
        // Administradores y operadores pueden consultar todos los préstamos.
        // Los demás usuarios solo pueden consultar sus propios préstamos.
        if (!in_array(Auth::user()->rol, ['administrador', 'operador'], true)) {
            $consulta->where('usuario_id', Auth::id());
        }

        $prestamos = $consulta
            ->orderBy('id', 'desc')
            ->get();

        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $equipos = Equipo::where('estado', 'habilitado')
            ->orderBy('nombre')
            ->get();

        return view('prestamos.create', compact('equipos'));
    }


    public function store(Request $request, ValidarDuracionPrestamo $validador)
    {
        $datos = $request->validate([
            'equipos' => 'required|array|min:1',
            'equipos.*' => 'required|integer|distinct|exists:equipos,id,eliminado_en,NULL',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin_prevista' => 'required|date|after:fecha_inicio',
        ], [
            'equipos.required' => 'Debe seleccionar al menos un equipo.',
            'equipos.min' => 'Debe seleccionar al menos un equipo.',
            'equipos.*.exists' => 'Uno de los equipos seleccionados no está disponible.',
            'equipos.*.distinct' => 'No puede seleccionar el mismo equipo dos veces.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
            'fecha_fin_prevista.after' => 'La fecha de devolución debe ser posterior al inicio.',
        ]);

        $resultado = DB::transaction(function () use ($datos, $validador) {

            $ids = $datos['equipos'];
            sort($ids);

            $equipos = Equipo::with('categoria')
                ->whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($equipos->count() !== count($ids)) {
                return ['error' => 'Uno de los equipos no está disponible.', 'campo' => 'equipos'];
            }

            $dias = (int) Carbon::parse($datos['fecha_inicio'])
                ->startOfDay()
                ->diffInDays(
                    Carbon::parse($datos['fecha_fin_prevista'])->startOfDay()
                );

            foreach ($equipos as $equipo) {
                if ($equipo->estado !== 'habilitado' || !$equipo->categoria) {
                    return ['error' => 'Uno de los equipos no está habilitado.', 'campo' => 'equipos'];
                }

                if (!$validador->esValida($dias, $equipo->categoria)) {
                    return [
                        'error' => 'La duración supera el máximo permitido para uno de los equipos.',
                        'campo' => 'fecha_fin_prevista',
                    ];
                }

                $conflicto = Prestamo::whereHas('equipos', function ($consulta) use ($equipo) {
                    $consulta->where('equipos.id', $equipo->id);
                })
                    ->whereIn('estado', ['solicitado', 'aprobado', 'entregado'])
                    ->whereDate('fecha_inicio', '<=', $datos['fecha_fin_prevista'])
                    ->whereDate('fecha_fin_prevista', '>=', $datos['fecha_inicio'])
                    ->exists();

                if ($conflicto) {
                    return [
                        'error' => 'Uno de los equipos ya está reservado en esas fechas.',
                        'campo' => 'equipos',
                    ];
                }
            }

            $prestamo = Prestamo::create([
                'usuario_id' => Auth::id(),
                'equipo_id' => $ids[0],
                'fecha_inicio' => $datos['fecha_inicio'],
                'fecha_fin_prevista' => $datos['fecha_fin_prevista'],
                'estado' => 'solicitado',
            ]);

            $prestamo->equipos()->attach($ids);

            return ['success' => true];
        }, 3);

        if (isset($resultado['error'])) {
            return back()->withErrors([
                $resultado['campo'] => $resultado['error'],
            ])->withInput();
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Solicitud de préstamo registrada correctamente.');
    }

    public function aprobar(Prestamo $prestamo)
    {
        if ($prestamo->estado !== 'solicitado') {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden aprobar préstamos solicitados.');
        }

        $prestamo->update([
            'estado' => 'aprobado',
        ]);

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo aprobado correctamente.');
    }

    public function entregar(Prestamo $prestamo)
    {
        if ($prestamo->estado !== 'aprobado') {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden entregar préstamos aprobados.');
        }

        $prestamo->update([
            'estado' => 'entregado',
        ]);

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo entregado correctamente.');
    }

    public function cancelar(Prestamo $prestamo)
    {
        if (!in_array($prestamo->estado, ['solicitado', 'aprobado'], true)) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden cancelar préstamos solicitados o aprobados.');
        }

        $prestamo->update([
            'estado' => 'cancelado',
        ]);

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo cancelado correctamente.');
    }

    public function devolver(Prestamo $prestamo)
    {
        // Solo administradores y operadores pueden registrar devoluciones.
        if (!in_array(Auth::user()->rol, ['administrador', 'operador'], true)) {
            abort(403, 'No tiene permiso para registrar devoluciones.');
        }

        $resultado = DB::transaction(function () use ($prestamo) {

            // Bloquear el préstamo mientras se procesa la devolución.
            $prestamoActual = Prestamo::lockForUpdate()
                ->findOrFail($prestamo->id);

            if ($prestamoActual->estado !== 'entregado') {
                return false;
            }

            $prestamoActual->update([
                'estado' => 'devuelto',
                'fecha_devolucion_real' => today()->toDateString(),
            ]);

            return true;
        }, 3);

        if (!$resultado) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Este préstamo ya fue devuelto.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Devolución registrada correctamente.');
    }
}
