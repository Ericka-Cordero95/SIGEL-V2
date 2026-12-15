<?php

namespace App\Http\Requests;

use App\Models\Categoria;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class GuardarCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoria = $this->route('categoria');

        $nombreUnico = Rule::unique('categorias', 'nombre');

        if ($categoria instanceof Categoria) {
            $nombreUnico->ignore($categoria);
        }

        return [
            'nombre' => [
                'required',
                'string',
                'max:100',
                $nombreUnico,
            ],
            'dias_max_prestamo' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'dias_max_prestamo.required' => 'Los días máximos son obligatorios.',
            'dias_max_prestamo.integer' => 'Los días máximos deben ser un número entero.',
            'dias_max_prestamo.min' => 'Los días máximos deben ser al menos 1.',
        ];
    }
}
