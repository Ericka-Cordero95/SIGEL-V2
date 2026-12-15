<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarPrestamoRequest;
use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\User;
use App\Services\GestionarPrestamos;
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

    public function store(GuardarPrestamoRequest $request)
    {
        $datos = $request->validated();

        $usuarioId = $request->puedeSeleccionarUsuario()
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
