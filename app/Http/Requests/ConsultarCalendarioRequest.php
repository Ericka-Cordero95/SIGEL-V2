<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class ConsultarCalendarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semana' => 'nullable|date_format:Y-m-d',
            'equipo_id' => 'nullable|integer|exists:equipos,id,eliminado_en,NULL',
        ];
    }

    public function messages(): array
    {
        return [
            'semana.date_format' => 'La fecha de la semana no es válida.',
            'equipo_id.integer' => 'El identificador del equipo no es válido.',
            'equipo_id.exists' => 'El equipo seleccionado no existe o ha sido eliminado.',
        ];
    }
}
