<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class VerificarRolTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/prueba-login', function () {
            return 'Login';
        })->name('login');

        Route::middleware(['web', 'rol:administrador'])
            ->get('/prueba-rol', function () {
                return 'Acceso permitido';
            });

            Route::getRoutes()->refreshNameLookups();
    }

    public function test_administrador_puede_entrar(): void
    {
        $usuario = User::factory()->create([
            'rol' => 'administrador'
        ]);

        $this->actingAs($usuario)
            ->get('/prueba-rol')
            ->assertOk();
    }

    public function test_operador_no_puede_entrar(): void
    {
        $usuario = User::factory()->create([
            'rol' => 'operador'
        ]);

        $this->actingAs($usuario)
            ->get('/prueba-rol')
            ->assertForbidden();
    }

    public function test_profesor_no_puede_entrar(): void
    {
        $usuario = User::factory()->create([
            'rol' => 'profesor'
        ]);

        $this->actingAs($usuario)
            ->get('/prueba-rol')
            ->assertForbidden();
    }

    public function test_invitado_va_al_login(): void
    {
        $this->get('/prueba-rol')
            ->assertRedirect(route('login'));
    }
}
