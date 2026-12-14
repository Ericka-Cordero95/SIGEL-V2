<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->rol === 'administrador';
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:150',
            'correo' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:30',
            'informacion_general' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',

            'correo.email' => 'Debe ingresar un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 150 caracteres.',

            'telefono.string' => 'El teléfono debe ser un texto.',
            'telefono.max' => 'El teléfono no puede superar los 30 caracteres.',

            'informacion_general.string' => 'La información general debe ser un texto.',
        ];
    }
}