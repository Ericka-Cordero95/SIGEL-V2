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
        $consulta = Prestamo::with(['usuario', 'equipo']);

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
            'equipo_id' => 'required|integer|exists:equipos,id,eliminado_en,NULL',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin_prevista' => 'required|date|after:fecha_inicio',
        ], [
            'equipo_id.required' => 'Debe seleccionar un equipo.',
            'equipo_id.integer' => 'El equipo seleccionado no es válido.',
            'equipo_id.exists' => 'El equipo seleccionado no está disponible.',
            'fecha_inicio.required' => 'Debe ingresar la fecha de inicio.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
            'fecha_fin_prevista.required' => 'Debe ingresar la fecha de devolución prevista.',
            'fecha_fin_prevista.date' => 'La fecha de devolución prevista no es válida.',
            'fecha_fin_prevista.after' => 'La fecha de devolución prevista debe ser posterior a la fecha de inicio.',
        ]);

        $resultado = DB::transaction(function () use ($datos, $validador) {

            // Bloquear el equipo durante el registro del préstamo.
            $equipo = Equipo::with('categoria')
                ->lockForUpdate()
                ->find($datos['equipo_id']);

            if (!$equipo || $equipo->estado !== 'habilitado' || !$equipo->categoria) {
                return [
                    'error' => 'El equipo no está disponible.',
                    'campo' => 'equipo_id',
                ];
            }

            // Validar la duración máxima.
            $dias = Carbon::parse($datos['fecha_inicio'])
                ->diffInDays(Carbon::parse($datos['fecha_fin_prevista']));

            if (!$validador->esValida((int) $dias, $equipo->categoria)) {
                return [
                    'error' => 'La duración supera el máximo permitido.',
                    'campo' => 'fecha_fin_prevista',
                ];
            }

            // Evitar préstamos activos con fechas superpuestas.
            $conflicto = Prestamo::where('equipo_id', $equipo->id)
                ->where('estado', 'activo')
                ->whereDate('fecha_inicio', '<=', $datos['fecha_fin_prevista'])
                ->whereDate('fecha_fin_prevista', '>=', $datos['fecha_inicio'])
                ->exists();

            if ($conflicto) {
                return [
                    'error' => 'El equipo ya tiene un préstamo activo en las fechas seleccionadas.',
                    'campo' => 'equipo_id',
                ];
            }

            // El préstamo pertenece al usuario que inició sesión.
            Prestamo::create([
                'usuario_id' => Auth::id(),
                'equipo_id' => $equipo->id,
                'fecha_inicio' => $datos['fecha_inicio'],
                'fecha_fin_prevista' => $datos['fecha_fin_prevista'],
                'estado' => 'activo',
            ]);

            return ['success' => true];
        }, 3);

        if (isset($resultado['error'])) {
            return back()->withErrors([
                $resultado['campo'] => $resultado['error'],
            ])->withInput();
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo registrado correctamente.');
    }

    public function devolver(Prestamo $prestamo)
    {
        // Solo administradores y operadores pueden registrar devoluciones.
        if (!in_array(Auth::user()->rol, ['administrador', 'operador'], true)) {
            abort(403, 'No tiene permiso para registrar devoluciones.');
        }

        if ($prestamo->estado !== 'activo') {
            return redirect()->route('prestamos.index')
                ->with('error', 'Este préstamo ya fue devuelto.');
        }

        $prestamo->update([
            'estado' => 'devuelto',
            'fecha_devolucion_real' => today()->toDateString(),
        ]);

        return redirect()->route('prestamos.index')
            ->with('success', 'Devolución registrada correctamente.');
    }
}
