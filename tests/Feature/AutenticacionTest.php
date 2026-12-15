<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(
        string $rol = 'profesor'
    ): User {
        return User::factory()->create([
            'email' => $rol . '@sigel.local',
            'password' => 'Prueba123!',
            'rol' => $rol,
        ]);
    }

    // Comprueba el inicio de sesión del administrador.
    public function test_administrador_puede_iniciar_sesion(): void
    {
        $usuario = $this->crearUsuario('administrador');

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);
    }

    // Comprueba el inicio de sesión del operador.
    public function test_operador_puede_iniciar_sesion(): void
    {
        $usuario = $this->crearUsuario('operador');

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);
    }

    // Comprueba el inicio de sesión del profesor.
    public function test_profesor_puede_iniciar_sesion(): void
    {
        $usuario = $this->crearUsuario();

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_rechaza_contrasena_incorrecta(): void
    {
        $usuario = $this->crearUsuario();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $usuario->email,
                'password' => 'Incorrecta123!',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_rechaza_correo_inexistente(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'inexistente@sigel.local',
                'password' => 'Prueba123!',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Evita revelar si un correo está registrado.
    public function test_muestra_mensaje_generico(): void
    {
        $usuario = $this->crearUsuario();

        $mensaje = 'El correo o la contraseña son incorrectos.';

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Incorrecta123!',
        ])->assertSessionHasErrors([
            'email' => $mensaje,
        ]);

        $this->post(route('login.store'), [
            'email' => 'inexistente@sigel.local',
            'password' => 'Prueba123!',
        ])->assertSessionHasErrors([
            'email' => $mensaje,
        ]);

        $this->assertGuest();
    }

    // Comprueba el bloqueo después de cinco intentos.
    public function test_bloquea_despues_de_cinco_intentos(): void
    {
        $usuario = $this->crearUsuario();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $usuario->email,
                'password' => 'Incorrecta123!',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertSessionHasErrors('email');

        $clave = $usuario->email . '|127.0.0.1';

        $this->assertTrue(
            RateLimiter::tooManyAttempts($clave, 5)
        );

        $this->assertGuest();
    }

    // Comprueba que el bloqueo sea temporal.
    public function test_permite_ingresar_despues_del_bloqueo(): void
    {
        $usuario = $this->crearUsuario();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $usuario->email,
                'password' => 'Incorrecta123!',
            ]);
        }

        $this->travel(61)->seconds();

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);

        $this->travelBack();
    }

    public function test_limpia_intentos_al_iniciar_sesion(): void
    {
        $usuario = $this->crearUsuario();

        $clave = $usuario->email . '|127.0.0.1';

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Incorrecta123!',
        ]);

        $this->assertEquals(
            1,
            RateLimiter::attempts($clave)
        );

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertRedirect(route('inicio'));

        $this->assertEquals(
            0,
            RateLimiter::attempts($clave)
        );

        $this->assertAuthenticatedAs($usuario);
    }

    // Comprueba la creación de la cookie Recordarme.
    public function test_crea_cookie_recordarme(): void
    {
        $usuario = $this->crearUsuario();

        $cookie = Auth::guard('web')->getRecallerName();

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
            'remember' => 'on',
        ])
            ->assertRedirect(route('inicio'))
            ->assertCookie($cookie);

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_no_crea_cookie_sin_recordarme(): void
    {
        $usuario = $this->crearUsuario();

        $cookie = Auth::guard('web')->getRecallerName();

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])
            ->assertRedirect(route('inicio'))
            ->assertCookieMissing($cookie);

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_usuario_puede_cerrar_sesion(): void
    {
        $usuario = $this->crearUsuario();

        $this->actingAs($usuario);

        $this->withSession([
            'dato_prueba' => 'informacion de sesion',
        ]);

        $this->post(route('logout'))
            ->assertSessionMissing('dato_prueba');

        $this->assertGuest();

        $this->get(route('inicio'))
            ->assertRedirect(route('login'));
    }

    public function test_invitado_no_puede_acceder_al_sistema(): void
    {
        $this->get(route('inicio'))
            ->assertRedirect(route('login'));

        $this->get(route('usuarios.index'))
            ->assertRedirect(route('login'));

        $this->get(route('proveedores.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // Los usuarios eliminados no pueden autenticarse.
    public function test_usuario_eliminado_no_puede_ingresar(): void
    {
        $usuario = $this->crearUsuario();

        $usuario->delete();

        $this->post(route('login.store'), [
            'email' => $usuario->email,
            'password' => 'Prueba123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

  public function test_login_requiere_correo_y_contrasena(): void
{
    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => '',
            'password' => '',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors([
            'email' => 'El correo electrónico es obligatorio.',
            'password' => 'La contraseña es obligatoria.',
        ]);

    $this->assertGuest();
}
}