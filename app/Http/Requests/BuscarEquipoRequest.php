<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuscarEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buscar' => ['nullable', 'string'],
            'consultar' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'buscar.string' => 'La búsqueda debe ser un texto.',
            'consultar.integer' => 'El identificador del equipo debe ser un número entero.',
            'consultar.min' => 'El identificador del equipo no es válido.',
        ];
    }
}
