<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuscarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->rol === 'administrador';
    }

    public function rules(): array
    {
        return [
            'buscar' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'buscar.string' => 'La búsqueda debe ser un texto.',
            'buscar.max' => 'La búsqueda no puede superar los 255 caracteres.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('usuarios.index');
    }
}