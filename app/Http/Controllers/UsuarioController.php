<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrarUsuarioRequest;
use App\Http\Requests\ActualizarUsuarioRequest;
use App\Http\Requests\BuscarUsuarioRequest;
use App\Models\User;
use App\Services\CorreoService;

class UsuarioController extends Controller
{
    public function index(BuscarUsuarioRequest $request)
    {
        $busqueda = trim($request->validated('buscar') ?? '');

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

    public function store(
        RegistrarUsuarioRequest $request,
        CorreoService $correoService
    ) {
        $datos = $request->validated();

        $datos['email'] = strtolower(trim($datos['email']));

        if (!$correoService->dominioPermitido($datos['email'])) {
            return back()->withErrors([
                'email' => 'El dominio del correo no está permitido.',
            ])->withInput(
                $request->except('password', 'password_confirmation')
            );
        }

        if (!$correoService->correoDisponible($datos['email'])) {
            return back()->withErrors([
                'email' => 'El correo ya está registrado.',
            ])->withInput(
                $request->except('password', 'password_confirmation')
            );
        }

        $usuario = new User();

        $usuario->name = $datos['name'];
        $usuario->email = $datos['email'];
        $usuario->password = $datos['password'];
        $usuario->rol = $datos['rol'];

        $usuario->save();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(
        ActualizarUsuarioRequest $request,
        User $usuario,
        CorreoService $correoService
    ) {
        $datos = $request->validated();

        $datos['email'] = strtolower(trim($datos['email']));

        if (!$correoService->dominioPermitido($datos['email'])) {
            return back()->withErrors([
                'email' => 'El dominio del correo no está permitido.',
            ])->withInput(
                $request->except('password', 'password_confirmation')
            );
        }

        if (!$correoService->correoDisponible(
            $datos['email'],
            $usuario->id
        )) {
            return back()->withErrors([
                'email' => 'El correo ya está registrado.',
            ])->withInput(
                $request->except('password', 'password_confirmation')
            );
        }

        if ($usuario->id === auth()->id()
            && $datos['rol'] !== $usuario->rol) {
            return back()->withErrors([
                'rol' => 'No puede modificar su propio rol.',
            ])->withInput(
                $request->except('password', 'password_confirmation')
            );
        }

        $usuario->name = $datos['name'];
        $usuario->email = $datos['email'];
        $usuario->rol = $datos['rol'];

        if (!empty($datos['password'])) {
            $usuario->password = $datos['password'];
        }

        $usuario->save();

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