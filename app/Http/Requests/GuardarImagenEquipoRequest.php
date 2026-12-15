<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class GuardarImagenEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'imagenes' => [
                'required',
                'array',
                'min:1',
            ],
            'imagenes.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'imagenes.required' => 'Debe seleccionar al menos una imagen.',
            'imagenes.array' => 'Las imágenes deben enviarse como una lista de archivos.',
            'imagenes.min' => 'Debe seleccionar al menos una imagen.',
            'imagenes.*.required' => 'Debe seleccionar una imagen.',
            'imagenes.*.image' => 'El archivo debe ser una imagen válida.',
            'imagenes.*.mimes' => 'Solo se permiten imágenes JPG, PNG y WEBP.',
            'imagenes.*.extensions' => 'La extensión del archivo no está permitida.',
            'imagenes.*.max' => 'Cada imagen debe pesar como máximo 2 MB.',
        ];
    }
}
