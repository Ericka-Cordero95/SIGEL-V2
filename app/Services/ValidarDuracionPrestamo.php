<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Configuracion;

class ValidarDuracionPrestamo
{
    public function esValida(int $diasSolicitados, Categoria $categoria): bool
    {
        $maximoGeneral = Configuracion::where('clave', 'duracion_max_dias')
            ->value('valor');

        if ($maximoGeneral === null) {
            return false;
        }

        $limite = min((int) $maximoGeneral, $categoria->dias_max_prestamo);

        return $diasSolicitados >= 1 && $diasSolicitados <= $limite;
    }
}
