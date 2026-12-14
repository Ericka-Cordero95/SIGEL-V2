<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CorreoService;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
   public function index(Request $request)
{
    $busqueda = trim($request->input('buscar', ''));

    $cantidad = $request->attributes->get('por_pagina', 10);

    $consulta = User::query();

    if ($busqueda !== '') {
        $consulta->where(function ($query) use ($busqueda) {
            $query->where('name', 'like', "%{$busqueda}%")
                ->orWhere('email', 'like', "%{$busqueda}%");
        });
    }

    $usuarios = $consulta
        ->orderBy('name')
        ->paginate($cantidad)
        ->withQueryString();

    return view('usuarios.index', compact(
        'usuarios',
        'busqueda',
        'cantidad'
    ));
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


    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario, CorreoService $correoService)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => 'required|in:administrador,operador,profesor',
        ]);

        $datos['email'] = strtolower(trim($datos['email']));

        if (!$correoService->dominioPermitido($datos['email'])) {
            return back()->withErrors([
                'email' => 'El dominio del correo no está permitido.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        if (!$correoService->correoDisponible($datos['email'], $usuario->id)) {
            return back()->withErrors([
                'email' => 'El correo ya está registrado.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        if ($usuario->id === auth()->id() && $datos['rol'] !== $usuario->rol) {
            return back()->withErrors([
                'rol' => 'No puede modificar su propio rol.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puede eliminar su propia cuenta.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }

}
