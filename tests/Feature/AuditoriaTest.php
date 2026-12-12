<?php

namespace Tests\Feature;

use App\Models\Auditoria;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditoriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_creacion_de_usuario(): void
    {
        $usuario = User::factory()->create();

        $this->assertDatabaseHas('auditorias', [
            'accion' => 'creacion',
            'modelo' => 'User',
            'registro_id' => $usuario->id,
        ]);
    }

    public function test_registra_actualizacion_de_usuario(): void
    {
        $usuario = User::factory()->create([
            'name' => 'Nombre original',
        ]);

        $usuario->update([
            'name' => 'Nombre actualizado',
        ]);

        $auditoria = Auditoria::where('modelo', 'User')
            ->where('registro_id', $usuario->id)
            ->where('accion', 'actualizacion')
            ->firstOrFail();

        $this->assertEquals(
            'Nombre original',
            $auditoria->datos_anteriores['name']
        );

        $this->assertEquals(
            'Nombre actualizado',
            $auditoria->datos_nuevos['name']
        );
    }

    public function test_registra_eliminacion_de_usuario(): void
    {
        $usuario = User::factory()->create();

        $id = $usuario->id;

        $usuario->delete();

        $this->assertDatabaseHas('auditorias', [
            'accion' => 'eliminacion',
            'modelo' => 'User',
            'registro_id' => $id,
        ]);
    }

    public function test_registra_creacion_de_proveedor(): void
    {
        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor de prueba',
        ]);

        $this->assertDatabaseHas('auditorias', [
            'accion' => 'creacion',
            'modelo' => 'Proveedor',
            'registro_id' => $proveedor->id,
        ]);
    }

    public function test_registra_actualizacion_de_proveedor(): void
    {
        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor original',
        ]);

        $proveedor->update([
            'nombre' => 'Proveedor actualizado',
        ]);

        $auditoria = Auditoria::where('modelo', 'Proveedor')
            ->where('registro_id', $proveedor->id)
            ->where('accion', 'actualizacion')
            ->firstOrFail();

        $this->assertEquals(
            'Proveedor original',
            $auditoria->datos_anteriores['nombre']
        );

        $this->assertEquals(
            'Proveedor actualizado',
            $auditoria->datos_nuevos['nombre']
        );
    }

    public function test_registra_eliminacion_de_proveedor(): void
    {
        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor para eliminar',
        ]);

        $id = $proveedor->id;

        $proveedor->delete();

        $this->assertDatabaseHas('auditorias', [
            'accion' => 'eliminacion',
            'modelo' => 'Proveedor',
            'registro_id' => $id,
        ]);
    }

    public function test_no_registra_contrasenas_ni_tokens(): void
    {
        $usuario = User::factory()->create([
            'remember_token' => 'token-de-prueba',
        ]);

        $usuario->update([
            'password' => 'NuevaClave123',
            'remember_token' => 'nuevo-token',
        ]);

        $id = $usuario->id;

        $usuario->delete();

        $auditorias = Auditoria::where('modelo', 'User')
            ->where('registro_id', $id)
            ->get();

        $this->assertCount(3, $auditorias);

        foreach ($auditorias as $auditoria) {
            foreach ([
                $auditoria->datos_anteriores,
                $auditoria->datos_nuevos,
            ] as $datos) {
                if ($datos !== null) {
                    $this->assertArrayNotHasKey('password', $datos);
                    $this->assertArrayNotHasKey('remember_token', $datos);
                    $this->assertArrayNotHasKey('password_confirmation', $datos);
                }
            }
        }
    }

    public function test_identifica_usuario_responsable(): void
    {
        $administrador = User::factory()->create([
            'rol' => 'administrador',
        ]);

        $this->actingAs($administrador);

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor de prueba',
        ]);

        $this->assertDatabaseHas('auditorias', [
            'usuario_id' => $administrador->id,
            'accion' => 'creacion',
            'modelo' => 'Proveedor',
            'registro_id' => $proveedor->id,
        ]);
    }
}