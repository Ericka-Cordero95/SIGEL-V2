<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\User;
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

        $puedeSeleccionarUsuario = in_array(
            Auth::user()->rol,
            ['administrador', 'operador'],
            true
        );

        $usuarios = $puedeSeleccionarUsuario
            ? User::orderBy('name')->get(['id', 'name', 'email'])
            : collect();

        return view('prestamos.create', compact(
            'equipos',
            'usuarios',
            'puedeSeleccionarUsuario'
        ));
    }

    public function store(Request $request)
    {
        $puedeSeleccionarUsuario = in_array(
            Auth::user()->rol,
            ['administrador', 'operador'],
            true
        );

        $datos = $request->validate([
            'usuario_id' => $puedeSeleccionarUsuario
                ? 'required|integer|exists:users,id,deleted_at,NULL'                : 'prohibited',
            'equipos' => 'required|array|min:1',
            'equipos.*' => 'required|integer|distinct|exists:equipos,id,eliminado_en,NULL',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin_prevista' => 'required|date|after:fecha_inicio',
        ], [
            'usuario_id.required' => 'Debe seleccionar al destinatario del préstamo.',
            'usuario_id.integer' => 'El usuario seleccionado no es válido.',
            'usuario_id.exists' => 'El usuario seleccionado no existe o ha sido eliminado.',
            'usuario_id.prohibited' => 'No puede solicitar préstamos para otro usuario.',
            'equipos.required' => 'Debe seleccionar al menos un equipo.',
            'equipos.min' => 'Debe seleccionar al menos un equipo.',
            'equipos.*.exists' => 'Uno de los equipos seleccionados no está disponible.',
            'equipos.*.distinct' => 'No puede seleccionar el mismo equipo dos veces.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
            'fecha_fin_prevista.after' => 'La fecha de devolución debe ser posterior al inicio.',
        ]);

        $usuarioId = $puedeSeleccionarUsuario
            ? (int) $datos['usuario_id']
            : Auth::id();

        $this->servicio->crear($datos, $usuarioId);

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
