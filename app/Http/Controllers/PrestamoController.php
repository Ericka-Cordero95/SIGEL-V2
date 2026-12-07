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
        ]);

        $equipo = Equipo::with('categoria')->findOrFail($datos['equipo_id']);

        if ($equipo->estado !== 'habilitado' || !$equipo->categoria) {
            return back()->withErrors([
                'equipo_id' => 'El equipo no está disponible.',
            ])->withInput();
        }

        $prestamoActivo = Prestamo::where('equipo_id', $equipo->id)
            ->where('estado', 'activo')
            ->exists();

        if ($prestamoActivo) {
            return back()->withErrors([
                'equipo_id' => 'El equipo ya tiene un préstamo activo.',
            ])->withInput();
        }

        $dias = Carbon::parse($datos['fecha_inicio'])
            ->diffInDays(Carbon::parse($datos['fecha_fin_prevista']));

        if (!$validador->esValida((int) $dias, $equipo->categoria)) {
            return back()->withErrors([
                'fecha_fin_prevista' => 'La duración supera el máximo permitido.',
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
}
