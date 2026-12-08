<?php

namespace App\Http\Controllers;


use App\Models\Equipo;
use App\Models\Prestamo;
use App\Services\ValidarDuracionPrestamo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with(['usuario', 'equipo'])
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

        $equipo = Equipo::with('categoria')->findOrFail($datos['equipo_id']);

        if ($equipo->estado !== 'habilitado' || !$equipo->categoria) {
            return back()->withErrors([
                'equipo_id' => 'El equipo no está disponible.',
            ])->withInput();
        }

        $dias = Carbon::parse($datos['fecha_inicio'])
            ->diffInDays(Carbon::parse($datos['fecha_fin_prevista']));

        if (!$validador->esValida((int) $dias, $equipo->categoria)) {
            return back()->withErrors([
                'fecha_fin_prevista' => 'La duración supera el máximo permitido.',
            ])->withInput();
        }

        $conflicto = Prestamo::where('equipo_id', $equipo->id)
            ->where('estado', 'activo')
            ->whereDate('fecha_inicio', '<=', $datos['fecha_fin_prevista'])
            ->whereDate('fecha_fin_prevista', '>=', $datos['fecha_inicio'])
            ->exists();

        if ($conflicto) {
            return back()->withErrors([
                'equipo_id' => 'El equipo ya tiene un préstamo activo en las fechas seleccionadas.',
            ])->withInput();
        }

        Prestamo::create([
            'usuario_id' => Auth::id(),
            'equipo_id' => $equipo->id,
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin_prevista' => $datos['fecha_fin_prevista'],
            'estado' => 'activo',
        ]);

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo registrado correctamente.');
    }

    public function devolver(Prestamo $prestamo)
    {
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
