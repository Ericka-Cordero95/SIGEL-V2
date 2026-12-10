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
}
