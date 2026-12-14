<?php

namespace Tests\Feature;

use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProveedorTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_registrar_un_proveedor(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'administrador']));

        $respuesta = $this->post(route('proveedores.store'), [
            'nombre' => 'Proveedor de prueba',
            'correo' => 'proveedor@gmail.com',
            'telefono' => '88888888',
            'informacion_general' => 'Proveedor de equipos',
        ]);

        $respuesta->assertRedirect(route('proveedores.index'));

        $this->assertDatabaseHas('proveedores', [
            'nombre' => 'Proveedor de prueba',
            'correo' => 'proveedor@gmail.com',
        ]);
    }

    public function test_nombre_es_obligatorio(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'administrador']));

        $respuesta = $this->post(route('proveedores.store'), [
            'nombre' => '',
            'correo' => 'proveedor@gmail.com',
        ]);

        $respuesta->assertSessionHasErrors('nombre');
    }

    public function test_puede_actualizar_un_proveedor(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'administrador']));

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor original',
        ]);

        $respuesta = $this->put(route('proveedores.update', $proveedor), [
            'nombre' => 'Proveedor actualizado',
            'correo' => 'actualizado@gmail.com',
        ]);

        $respuesta->assertRedirect(route('proveedores.index'));

        $this->assertDatabaseHas('proveedores', [
            'id' => $proveedor->id,
            'nombre' => 'Proveedor actualizado',
        ]);
    }

    public function test_puede_eliminar_un_proveedor(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'administrador']));

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor para eliminar',
        ]);

        $respuesta = $this->delete(route('proveedores.destroy', $proveedor));

        $respuesta->assertRedirect(route('proveedores.index'));

        $this->assertDatabaseMissing('proveedores', [
            'id' => $proveedor->id,
        ]);
    }

    public function test_administrador_puede_consultar_y_abrir_formularios(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'administrador']));

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor de prueba',
        ]);

        $this->get(route('proveedores.index'))->assertOk();
        $this->get(route('proveedores.create'))->assertOk();
        $this->get(route('proveedores.edit', $proveedor))->assertOk();
    }

    public function test_operador_solo_puede_consultar_proveedores(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'operador']));

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor original',
        ]);

        $respuesta = $this->get(route('proveedores.index'));

        $respuesta->assertOk();
        $respuesta->assertDontSee('Registrar proveedor');
        $respuesta->assertDontSee('Eliminar');

        $this->get(route('proveedores.create'))->assertForbidden();

        $this->post(route('proveedores.store'), [
            'nombre' => 'Proveedor nuevo',
        ])->assertForbidden();

        $this->get(route('proveedores.edit', $proveedor))
            ->assertForbidden();

        $this->put(route('proveedores.update', $proveedor), [
            'nombre' => 'Proveedor modificado',
        ])->assertForbidden();

        $this->delete(route('proveedores.destroy', $proveedor))
            ->assertForbidden();

        $this->assertDatabaseHas('proveedores', [
            'id' => $proveedor->id,
            'nombre' => 'Proveedor original',
        ]);
    }

    public function test_profesor_no_puede_acceder_a_proveedores(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'profesor']));

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor original',
        ]);

        $this->get(route('proveedores.index'))->assertForbidden();

        $this->get(route('proveedores.create'))->assertForbidden();

        $this->post(route('proveedores.store'), [
            'nombre' => 'Proveedor nuevo',
        ])->assertForbidden();

        $this->get(route('proveedores.edit', $proveedor))
            ->assertForbidden();

        $this->put(route('proveedores.update', $proveedor), [
            'nombre' => 'Proveedor modificado',
        ])->assertForbidden();

        $this->delete(route('proveedores.destroy', $proveedor))
            ->assertForbidden();
    }

    public function test_lista_diez_proveedores_por_defecto(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    for ($i = 1; $i <= 15; $i++) {
        Proveedor::create([
            'nombre' => 'Proveedor ' . $i,
        ]);
    }

    $this->get(route('proveedores.index'))
        ->assertOk()
        ->assertViewHas('proveedores', function ($proveedores) {
            return $proveedores->perPage() === 10
                && $proveedores->count() === 10
                && $proveedores->total() === 15;
        });
}

public function test_puede_cambiar_cantidad_de_proveedores_por_pagina(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    for ($i = 1; $i <= 12; $i++) {
        Proveedor::create([
            'nombre' => 'Proveedor ' . $i,
        ]);
    }

    $this->get(route('proveedores.index', [
        'por_pagina' => 5,
    ]))
        ->assertOk()
        ->assertCookie('paginacion_proveedores', '5')
        ->assertViewHas('proveedores', function ($proveedores) {
            return $proveedores->perPage() === 5
                && $proveedores->count() === 5;
        });
}

public function test_recupera_preferencia_de_paginacion_de_proveedores(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    for ($i = 1; $i <= 30; $i++) {
        Proveedor::create([
            'nombre' => 'Proveedor ' . $i,
        ]);
    }

    $this->withCookie('paginacion_proveedores', '25')
        ->get(route('proveedores.index'))
        ->assertOk()
        ->assertViewHas('proveedores', function ($proveedores) {
            return $proveedores->perPage() === 25
                && $proveedores->count() === 25;
        });
}

public function test_operador_puede_configurar_paginacion_de_proveedores(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'operador',
    ]));

    $this->get(route('proveedores.index', [
        'por_pagina' => 25,
    ]))
        ->assertOk()
        ->assertCookie('paginacion_proveedores', '25')
        ->assertViewHas('proveedores', function ($proveedores) {
            return $proveedores->perPage() === 25;
        });
}


public function test_utiliza_diez_proveedores_si_la_preferencia_es_invalida(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->get(route('proveedores.index', [
        'por_pagina' => 999,
    ]))
        ->assertOk()
        ->assertCookie('paginacion_proveedores', '10')
        ->assertViewHas('proveedores', function ($proveedores) {
            return $proveedores->perPage() === 10;
        });
}

public function test_muestra_mensaje_personalizado_de_nombre_obligatorio(): void
{
    $this->actingAs(User::factory()->create([
        'rol' => 'administrador',
    ]));

    $this->post(route('proveedores.store'), [
        'nombre' => '',
    ])->assertSessionHasErrors([
        'nombre' => 'El nombre del proveedor es obligatorio.',
    ]);
}
}
