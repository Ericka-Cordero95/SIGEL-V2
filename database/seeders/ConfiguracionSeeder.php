<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        Configuracion::firstOrCreate(
            ['clave' => 'duracion_max_dias'],
            ['valor' => '10']
        );

        Configuracion::firstOrCreate(
            ['clave' => 'dominios_permitidos'],
            ['valor' => 'utn.ac.cr,sigel.local']
        );
    }
}
