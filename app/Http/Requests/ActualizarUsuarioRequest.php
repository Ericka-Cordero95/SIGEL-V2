<?php

namespace App\Http\Requests;

class ActualizarUsuarioRequest extends RegistrarUsuarioRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['password'] = 'nullable|string|min:8|confirmed';

        return $reglas;
    }
}