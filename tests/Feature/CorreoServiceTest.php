<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Configuracion;
use App\Services\CorreoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorreoServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_valida_dominios_permitidos(): void
    {
        Configuracion::create([
            'clave' => 'dominios_permitidos',
            'valor' => 'utn.ac.cr,sigel.local'
        ]);

        $servicio = new CorreoService();

        $this->assertTrue($servicio->dominioPermitido('prueba@utn.ac.cr'));
        $this->assertTrue($servicio->dominioPermitido('PRUEBA@UTN.AC.CR'));
        $this->assertFalse($servicio->dominioPermitido('prueba@gmail.com'));
        $this->assertFalse($servicio->dominioPermitido('prueba@utn.ac.cr.falso.com'));
    }

    public function test_rechaza_correos_duplicados(): void
    {
        $usuario = User::create([
            'name' => 'Usuario Prueba',
            'email' => 'prueba@utn.ac.cr',
            'password' => 'Prueba12345!',
            'rol' => 'profesor'
        ]);

        $servicio = new CorreoService();

        $this->assertFalse($servicio->correoDisponible('prueba@utn.ac.cr'));
        $this->assertFalse($servicio->correoDisponible('PRUEBA@UTN.AC.CR'));
        $this->assertTrue($servicio->correoDisponible('nuevo@utn.ac.cr'));
        $this->assertTrue($servicio->correoDisponible('prueba@utn.ac.cr', $usuario->id));
    }

    public function test_reconoce_cambios_en_configuracion(): void
    {
        Configuracion::create([
            'clave' => 'dominios_permitidos',
            'valor' => 'utn.ac.cr'
        ]);

        $servicio = new CorreoService();

        $this->assertFalse($servicio->dominioPermitido('prueba@sigel.local'));

        Configuracion::where('clave', 'dominios_permitidos')
            ->update(['valor' => 'utn.ac.cr,sigel.local']);

        $this->assertTrue($servicio->dominioPermitido('prueba@sigel.local'));
    }
}
