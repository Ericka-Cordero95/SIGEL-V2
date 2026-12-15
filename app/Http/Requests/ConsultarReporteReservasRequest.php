<?php

namespace App\Http\Requests;

class ConsultarReporteReservasRequest extends ConsultarReporteEquiposRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'usuario_id' => 'nullable|integer|exists:users,id',
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'usuario_id.integer' => 'El usuario seleccionado no es válido.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',
        ]);
    }
}
