<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarPrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function puedeSeleccionarUsuario(): bool
    {
        return in_array(
            $this->user()->rol,
            ['administrador', 'operador'],
            true
        );
    }

    public function rules(): array
    {
        return [
            'usuario_id' => $this->puedeSeleccionarUsuario()
                ? 'required|integer|exists:users,id,deleted_at,NULL'
                : 'prohibited',

            'equipos' => [
                'required',
                'array',
                'min:1',
            ],

            'equipos.*' => [
                'required',
                'integer',
                'distinct',
                'exists:equipos,id,eliminado_en,NULL',
            ],

            'fecha_inicio' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'fecha_fin_prevista' => [
                'required',
                'date',
                'after:fecha_inicio',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'Debe seleccionar al destinatario del préstamo.',
            'usuario_id.integer' => 'El usuario seleccionado no es válido.',
            'usuario_id.exists' => 'El usuario seleccionado no existe o ha sido eliminado.',
            'usuario_id.prohibited' => 'No puede solicitar préstamos para otro usuario.',

            'equipos.required' => 'Debe seleccionar al menos un equipo.',
            'equipos.array' => 'Los equipos deben enviarse como una lista.',
            'equipos.min' => 'Debe seleccionar al menos un equipo.',

            'equipos.*.required' => 'Debe seleccionar un equipo.',
            'equipos.*.integer' => 'El equipo seleccionado no es válido.',
            'equipos.*.exists' => 'Uno de los equipos seleccionados no está disponible.',
            'equipos.*.distinct' => 'No puede seleccionar el mismo equipo dos veces.',

            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',

            'fecha_fin_prevista.required' => 'La fecha de devolución es obligatoria.',
            'fecha_fin_prevista.date' => 'La fecha de devolución no es válida.',
            'fecha_fin_prevista.after' => 'La fecha de devolución debe ser posterior al inicio.',
        ];
    }
}
