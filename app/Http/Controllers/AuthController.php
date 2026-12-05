<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function iniciarSesion(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $clave = strtolower($datos['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($clave, 5)) {

            return back()->withErrors([
                'email' => 'Demasiados intentos. Intente nuevamente en ' .
                    RateLimiter::availableIn($clave) . ' segundos.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($datos, $request->boolean('remember'))) {
            RateLimiter::clear($clave);
            $request->session()->regenerate();

            return redirect()->intended(route('categorias.index'));
        }

        RateLimiter::hit($clave, 60);

        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ])->onlyInput('email');
    }

    public function cerrarSesion(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
