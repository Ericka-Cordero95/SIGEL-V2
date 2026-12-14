<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PreferenciasPaginacionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'paginacion:usuarios'])
            ->get('/prueba-paginacion-usuarios', function (Request $request) {
                return response()->json([
                    'por_pagina' => $request->attributes->get('por_pagina'),
                ]);
            });

        Route::middleware(['web', 'paginacion:equipos'])
            ->get('/prueba-paginacion-equipos', function (Request $request) {
                return response()->json([
                    'por_pagina' => $request->attributes->get('por_pagina'),
                ]);
            });
    }

    public function test_utiliza_diez_registros_por_defecto(): void
    {
        $this->get('/prueba-paginacion-usuarios')
            ->assertOk()
            ->assertJson(['por_pagina' => 10]);
    }

    public function test_permite_cinco_registros(): void
    {
        $this->get('/prueba-paginacion-usuarios?por_pagina=5')
            ->assertOk()
            ->assertJson(['por_pagina' => 5])
            ->assertCookie('paginacion_usuarios', '5');
    }

    public function test_permite_veinticinco_registros(): void
    {
        $this->get('/prueba-paginacion-usuarios?por_pagina=25')
            ->assertOk()
            ->assertJson(['por_pagina' => 25])
            ->assertCookie('paginacion_usuarios', '25');
    }

    public function test_permite_cincuenta_registros(): void
    {
        $this->get('/prueba-paginacion-usuarios?por_pagina=50')
            ->assertOk()
            ->assertJson(['por_pagina' => 50])
            ->assertCookie('paginacion_usuarios', '50');
    }

    public function test_rechaza_cantidad_no_permitida(): void
    {
        $this->get('/prueba-paginacion-usuarios?por_pagina=1000')
            ->assertOk()
            ->assertJson(['por_pagina' => 10])
            ->assertCookie('paginacion_usuarios', '10');
    }

    public function test_recupera_preferencia_guardada(): void
    {
        $this->withCookie('paginacion_usuarios', '25')
            ->get('/prueba-paginacion-usuarios')
            ->assertOk()
            ->assertJson(['por_pagina' => 25]);
    }

    public function test_rechaza_cookie_con_valor_invalido(): void
    {
        $this->withCookie('paginacion_usuarios', '999')
            ->get('/prueba-paginacion-usuarios')
            ->assertOk()
            ->assertJson(['por_pagina' => 10]);
    }

    public function test_preferencias_son_independientes_por_modulo(): void
    {
        $this->withCookie('paginacion_usuarios', '25')
            ->withCookie('paginacion_equipos', '5')
            ->get('/prueba-paginacion-usuarios')
            ->assertOk()
            ->assertJson(['por_pagina' => 25]);

        $this->get('/prueba-paginacion-equipos')
            ->assertOk()
            ->assertJson(['por_pagina' => 5]);
    }
}