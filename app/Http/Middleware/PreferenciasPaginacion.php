<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class PreferenciasPaginacion
{
    public function handle(
        Request $request,
        Closure $next,
        string $modulo
    ): Response {
        $permitidos = ['5', '10', '25', '50'];

        $nombreCookie = 'paginacion_' . $modulo;

        $cantidad = $request->query(
            'por_pagina',
            $request->cookie($nombreCookie, '10')
        );

        if (!in_array($cantidad, $permitidos, true)) {
            $cantidad = '10';
        }

        $request->attributes->set('por_pagina', (int) $cantidad);

        if ($request->has('por_pagina')) {
            Cookie::queue($nombreCookie, $cantidad, 43200);
        }

        return $next($request);
    }
}