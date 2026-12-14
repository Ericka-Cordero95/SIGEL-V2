<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Services\GestionarPrestamos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PrestamoController extends Controller
{
    public function __construct(
        private GestionarPrestamos $servicio
    ) {}

    public function index()
    {
        $consulta = Prestamo::with(['usuario', 'equipos']);

        // Los usuarios sin permisos de gestión solo ven sus préstamos.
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

    public function store(Request $request)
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

        $this->servicio->crear($datos, Auth::id());

        return redirect()->route('prestamos.index')
            ->with('success', 'Solicitud de préstamo registrada correctamente.');
    }

    public function aprobar(Prestamo $prestamo)
    {
        if (!$this->servicio->cambiarEstado($prestamo, 'aprobado')) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden aprobar préstamos solicitados.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo aprobado correctamente.');
    }

    public function entregar(Prestamo $prestamo)
    {
        if (!$this->servicio->cambiarEstado($prestamo, 'entregado')) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden entregar préstamos aprobados.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo entregado correctamente.');
    }

    public function cancelar(Prestamo $prestamo)
    {
        if (!$this->servicio->cambiarEstado($prestamo, 'cancelado')) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden cancelar préstamos solicitados o aprobados.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Préstamo cancelado correctamente.');
    }

    public function devolver(Prestamo $prestamo)
    {
        if (!$this->servicio->cambiarEstado($prestamo, 'devuelto')) {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden devolver préstamos entregados.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', 'Devolución registrada correctamente.');
    }
}
