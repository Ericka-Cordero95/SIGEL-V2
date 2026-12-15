<?php

namespace App\Http\Requests;

use App\Models\Equipo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $equipo = $this->route('equipo');

        $codigoUnico = Rule::unique('equipos', 'codigo');

        if ($equipo instanceof Equipo) {
            $codigoUnico->ignore($equipo);
        }

        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                $codigoUnico,
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
            ],
            'categoria_id' => [
                'required',
                'integer',
                'exists:categorias,id,eliminado_en,NULL',
            ],
            'estado' => [
                'required',
                'in:habilitado,no_habilitado',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El código es obligatorio.',
            'codigo.string' => 'El código debe ser un texto.',
            'codigo.max' => 'El código no puede superar los 50 caracteres.',
            'codigo.unique' => 'Ya existe un equipo con ese código.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.integer' => 'La categoría seleccionada no es válida.',
            'categoria_id.exists' => 'La categoría seleccionada no es válida.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ];
    }
}
