<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CorreoService;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request, CorreoService $correoService)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|in:administrador,operador,profesor',
        ]);

        $datos['email'] = strtolower(trim($datos['email']));

        if (!$correoService->dominioPermitido($datos['email'])) {
            return back()->withErrors([
                'email' => 'El dominio del correo no está permitido.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        if (!$correoService->correoDisponible($datos['email'])) {
            return back()->withErrors([
                'email' => 'El correo ya está registrado.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        User::create($datos);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }
}
