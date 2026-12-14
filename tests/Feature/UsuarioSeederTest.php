<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_usuarios_para_los_tres_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'administrador@sigel.local',
            'rol' => 'administrador',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'operador@sigel.local',
            'rol' => 'operador',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'profesor@sigel.local',
            'rol' => 'profesor',
        ]);
    }

    public function test_no_duplica_usuarios(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 3);
    }

    public function test_contrasenas_se_guardan_con_hash(): void
    {
        $this->seed(DatabaseSeeder::class);

        $administrador = User::where(
            'email', 'administrador@sigel.local'
        )->firstOrFail();

        $operador = User::where(
            'email', 'operador@sigel.local'
        )->firstOrFail();

        $profesor = User::where(
            'email', 'profesor@sigel.local'
        )->firstOrFail();

        $this->assertTrue(
            Hash::check('Admin123!', $administrador->password)
        );

        $this->assertTrue(
            Hash::check('Operador123!', $operador->password)
        );

        $this->assertTrue(
            Hash::check('Profesor123!', $profesor->password)
        );
    }

    public function test_no_reactiva_usuarios_eliminados(): void
    {
        $this->seed(DatabaseSeeder::class);

        $usuario = User::where(
            'email', 'profesor@sigel.local'
        )->firstOrFail();

        $usuario->delete();

        $this->seed(DatabaseSeeder::class);

        $this->assertSoftDeleted('users', [
            'id' => $usuario->id,
        ]);

        $this->assertDatabaseCount('users', 3);
    }
}