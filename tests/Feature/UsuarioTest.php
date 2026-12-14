<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Configuracion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Configuracion::updateOrCreate(
            ['clave' => 'dominios_permitidos'],
            ['valor' => 'utn.ac.cr,sigel.local']
        );
    }

    public function test_administrador_puede_registrar_usuario(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $respuesta = $this->post(route('usuarios.store'), [
            'name' => 'Usuario de prueba',
            'email' => 'usuario@utn.ac.cr',
            'password' => 'Prueba123',
            'password_confirmation' => 'Prueba123',
            'rol' => 'profesor',
        ]);

        $respuesta->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'usuario@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $usuario = User::where('email', 'usuario@utn.ac.cr')->first();

        $this->assertTrue(Hash::check('Prueba123', $usuario->password));
    }

    public function test_rechaza_dominio_no_permitido(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $respuesta = $this->post(route('usuarios.store'), [
            'name' => 'Usuario de prueba',
            'email' => 'usuario@gmail.com',
            'password' => 'Prueba123',
            'password_confirmation' => 'Prueba123',
            'rol' => 'profesor',
        ]);

        $respuesta->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', [
            'email' => 'usuario@gmail.com',
        ]);
    }

    public function test_rechaza_correo_duplicado(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        User::factory()->create([
            'email' => 'usuario@utn.ac.cr',
        ]);

        $respuesta = $this->post(route('usuarios.store'), [
            'name' => 'Otro usuario',
            'email' => 'usuario@utn.ac.cr',
            'password' => 'Prueba123',
            'password_confirmation' => 'Prueba123',
            'rol' => 'profesor',
        ]);

        $respuesta->assertSessionHasErrors('email');
    }

    public function test_rechaza_correo_duplicado_en_mayusculas(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        User::factory()->create([
            'email' => 'usuario@utn.ac.cr',
        ]);

        $respuesta = $this->post(route('usuarios.store'), [
            'name' => 'Otro usuario',
            'email' => 'USUARIO@UTN.AC.CR',
            'password' => 'Prueba123',
            'password_confirmation' => 'Prueba123',
            'rol' => 'profesor',
        ]);

        $respuesta->assertSessionHasErrors('email');
    }

    public function test_administrador_puede_listar_usuarios(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $this->get(route('usuarios.index'))->assertOk();
        $this->get(route('usuarios.create'))->assertOk();
    }

    public function test_administrador_puede_editar_usuario(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $usuario = User::factory()->create([
            'email' => 'original@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $this->get(route('usuarios.edit', $usuario))->assertOk();

        $respuesta = $this->put(route('usuarios.update', $usuario), [
            'name' => 'Usuario actualizado',
            'email' => 'actualizado@utn.ac.cr',
            'rol' => 'operador',
        ]);

        $respuesta->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'name' => 'Usuario actualizado',
            'email' => 'actualizado@utn.ac.cr',
            'rol' => 'operador',
        ]);
    }

    public function test_puede_conservar_correo_actual(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $usuario = User::factory()->create([
            'email' => 'usuario@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $respuesta = $this->put(route('usuarios.update', $usuario), [
            'name' => 'Nombre actualizado',
            'email' => 'usuario@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $respuesta->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'name' => 'Nombre actualizado',
            'email' => 'usuario@utn.ac.cr',
        ]);
    }

    public function test_conserva_contrasena_si_no_se_modifica(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'administrador',
        ]));

        $usuario = User::factory()->create([
            'email' => 'usuario@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $contrasenaOriginal = $usuario->password;

        $respuesta = $this->put(route('usuarios.update', $usuario), [
            'name' => 'Usuario actualizado',
            'email' => 'usuario@utn.ac.cr',
            'rol' => 'profesor',
        ]);

        $respuesta->assertRedirect(route('usuarios.index'));

        $this->assertSame(
            $contrasenaOriginal,
            $usuario->fresh()->password
        );
    }

    public function test_administrador_no_puede_cambiar_su_propio_rol(): void
    {
        $administrador = User::factory()->create([
            'email' => 'admin@utn.ac.cr',
            'rol' => 'administrador',
        ]);

        $this->actingAs($administrador);

        $respuesta = $this->put(
            route('usuarios.update', $administrador),
            [
                'name' => $administrador->name,
                'email' => $administrador->email,
                'rol' => 'profesor',
            ]
        );

        $respuesta->assertSessionHasErrors('rol');

        $this->assertDatabaseHas('users', [
            'id' => $administrador->id,
            'rol' => 'administrador',
        ]);
    }

  public function test_administrador_puede_eliminar_otro_usuario(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $usuario = User::factory()->create([
        'rol' => 'profesor',
    ]);

    $respuesta = $this->delete(
        route('usuarios.destroy', $usuario)
    );

    $respuesta->assertRedirect(route('usuarios.index'));

    $this->assertSoftDeleted('users', [
        'id' => $usuario->id,
    ]);

    $this->assertNull(User::find($usuario->id));

    $this->assertNotNull(
        User::withTrashed()->find($usuario->id)
    );
}

    public function test_administrador_no_puede_eliminar_su_cuenta(): void
    {
        $administrador = User::factory()->create([
            'rol' => 'administrador',
        ]);

        $this->actingAs($administrador);

        $respuesta = $this->delete(
            route('usuarios.destroy', $administrador)
        );

        $respuesta->assertRedirect(route('usuarios.index'));
        $respuesta->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $administrador->id,
        ]);
    }

    public function test_operador_no_puede_administrar_usuarios(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'operador',
        ]));

        $usuario = User::factory()->create([
            'rol' => 'profesor',
        ]);

        $this->get(route('usuarios.index'))->assertForbidden();
        $this->get(route('usuarios.create'))->assertForbidden();
        $this->post(route('usuarios.store'), [])->assertForbidden();

        $this->get(route('usuarios.edit', $usuario))
            ->assertForbidden();

        $this->put(route('usuarios.update', $usuario), [])
            ->assertForbidden();

        $this->delete(route('usuarios.destroy', $usuario))
            ->assertForbidden();
    }

    public function test_profesor_no_puede_administrar_usuarios(): void
    {
        $this->actingAs(User::factory()->create([
            'rol' => 'profesor',
        ]));

        $usuario = User::factory()->create([
            'rol' => 'profesor',
        ]);

        $this->get(route('usuarios.index'))->assertForbidden();
        $this->get(route('usuarios.create'))->assertForbidden();
        $this->post(route('usuarios.store'), [])->assertForbidden();

        $this->get(route('usuarios.edit', $usuario))
            ->assertForbidden();

        $this->put(route('usuarios.update', $usuario), [])
            ->assertForbidden();

        $this->delete(route('usuarios.destroy', $usuario))
            ->assertForbidden();
    }

    public function test_rechaza_correo_de_usuario_eliminado(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $usuario = User::factory()->create([
        'email' => 'eliminado@utn.ac.cr',
    ]);

    $usuario->delete();

    $respuesta = $this->post(route('usuarios.store'), [
        'name' => 'Nuevo usuario',
        'email' => 'eliminado@utn.ac.cr',
        'password' => 'Prueba123',
        'password_confirmation' => 'Prueba123',
        'rol' => 'profesor',
    ]);

    $respuesta->assertSessionHasErrors('email');
}
public function test_puede_buscar_usuarios_por_nombre(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    User::factory()->create([
        'name' => 'Maria Rodriguez',
    ]);

    User::factory()->create([
        'name' => 'Carlos Jimenez',
    ]);

    $this->get(route('usuarios.index', [
        'buscar' => 'Maria Rodriguez',
    ]))
        ->assertOk()
        ->assertSee('Maria Rodriguez')
        ->assertDontSee('Carlos Jimenez');
}

public function test_puede_buscar_usuarios_por_correo(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    User::factory()->create([
        'name' => 'Usuario Encontrado',
        'email' => 'encontrado@sigel.local',
    ]);

    User::factory()->create([
        'name' => 'Usuario Diferente',
        'email' => 'diferente@sigel.local',
    ]);

    $this->get(route('usuarios.index', [
        'buscar' => 'encontrado@sigel.local',
    ]))
        ->assertOk()
        ->assertSee('Usuario Encontrado')
        ->assertDontSee('Usuario Diferente');
}

public function test_lista_diez_usuarios_por_defecto(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    User::factory()->count(15)->create();

    $this->get(route('usuarios.index'))
        ->assertOk()
        ->assertViewHas('usuarios', function ($usuarios) {
            return $usuarios->perPage() === 10
                && $usuarios->count() === 10
                && $usuarios->total() === 16;
        });
}

public function test_puede_cambiar_cantidad_de_usuarios_por_pagina(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    User::factory()->count(12)->create();

    $this->get(route('usuarios.index', [
        'por_pagina' => 5,
    ]))
        ->assertOk()
        ->assertCookie('paginacion_usuarios', '5')
        ->assertViewHas('usuarios', function ($usuarios) {
            return $usuarios->perPage() === 5
                && $usuarios->count() === 5;
        });
}

public function test_recupera_preferencia_de_paginacion_de_usuarios(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    User::factory()->count(30)->create();

    $this->withCookie('paginacion_usuarios', '25')
        ->get(route('usuarios.index'))
        ->assertOk()
        ->assertViewHas('usuarios', function ($usuarios) {
            return $usuarios->perPage() === 25
                && $usuarios->count() === 25;
        });
}

public function test_no_muestra_usuarios_eliminados_en_el_listado(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $usuario = User::factory()->create([
        'name' => 'Usuario Eliminado',
    ]);

    $usuario->delete();

    User::factory()->create([
        'name' => 'Usuario Activo',
    ]);

    $this->get(route('usuarios.index'))
        ->assertOk()
        ->assertSee('Usuario Activo')
        ->assertDontSee('Usuario Eliminado');
}

public function test_rechaza_roles_no_permitidos(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->post(route('usuarios.store'), [
        'name' => 'Usuario de prueba',
        'email' => 'nuevo@sigel.local',
        'password' => 'Prueba123!',
        'password_confirmation' => 'Prueba123!',
        'rol' => 'superadministrador',
    ])->assertSessionHasErrors([
        'rol' => 'El rol seleccionado no es válido.',
    ]);

    $this->assertDatabaseMissing('users', [
        'email' => 'nuevo@sigel.local',
    ]);
}

public function test_rechaza_contrasenas_demasiado_cortas(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->post(route('usuarios.store'), [
        'name' => 'Usuario de prueba',
        'email' => 'nuevo@sigel.local',
        'password' => '123',
        'password_confirmation' => '123',
        'rol' => 'profesor',
    ])->assertSessionHasErrors([
        'password' => 'La contraseña debe tener al menos 8 caracteres.',
    ]);
}

public function test_rechaza_busquedas_con_datos_invalidos(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->get(route('usuarios.index', [
        'buscar' => ['dato invalido'],
    ]))
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHasErrors('buscar');
}

public function test_rechaza_busquedas_demasiado_largas(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->get(route('usuarios.index', [
        'buscar' => str_repeat('a', 256),
    ]))
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHasErrors('buscar');
}

public function test_protege_campos_sensibles_del_usuario(): void
{
    $usuario = new User();

    $this->assertFalse($usuario->isFillable('rol'));
    $this->assertFalse($usuario->isFillable('remember_token'));
    $this->assertFalse($usuario->isFillable('deleted_at'));

    $this->assertTrue($usuario->isFillable('name'));
    $this->assertTrue($usuario->isFillable('email'));
}


}
