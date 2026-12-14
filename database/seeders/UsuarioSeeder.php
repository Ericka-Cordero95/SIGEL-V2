<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::withTrashed()->firstOrCreate(
            ['email' => 'administrador@sigel.local'],
            [
                'name' => 'Administrador SIGEL',
                'password' => 'Admin123!',
                'rol' => 'administrador',
            ]
        );

        User::withTrashed()->firstOrCreate(
            ['email' => 'operador@sigel.local'],
            [
                'name' => 'Operador SIGEL',
                'password' => 'Operador123!',
                'rol' => 'operador',
            ]
        );

        User::withTrashed()->firstOrCreate(
            ['email' => 'profesor@sigel.local'],
            [
                'name' => 'Profesor SIGEL',
                'password' => 'Profesor123!',
                'rol' => 'profesor',
            ]
        );
    }
}