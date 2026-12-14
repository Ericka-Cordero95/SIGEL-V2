<?php

namespace App\Services;

use App\Models\Configuracion;

use App\Models\User;

class CorreoService
{
    public function dominioPermitido(string $correo): bool
    {
        $correo = strtolower(trim($correo));

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $configuracion = Configuracion::where(
            'clave', 'dominios_permitidos'
        )->value('valor');

        if (empty($configuracion)) {
            return false;
        }

        $dominios = explode(',', strtolower($configuracion));
        $dominios = array_map('trim', $dominios);

        $partes = explode('@', $correo);
        $dominio = $partes[1];

        return in_array($dominio, $dominios, true);
    }


public function correoDisponible(string $correo, ?int $usuarioId = null): bool
{
    $correo = strtolower(trim($correo));

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $consulta = User::withTrashed()
        ->whereRaw('LOWER(email) = ?', [$correo]);

    if ($usuarioId !== null) {
        $consulta->where('id', '!=', $usuarioId);
    }

    return !$consulta->exists();
}

}
