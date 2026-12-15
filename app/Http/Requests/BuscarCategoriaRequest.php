<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuscarCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buscar' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'buscar.string' => 'La búsqueda debe ser un texto.',
        ];
    }
}
