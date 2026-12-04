<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    // Indica el nombre exacto de la tabla.
    protected $table = 'proveedores';

    // Permite asignar estos campos al crear o actualizar registros.
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'informacion_general',
    ];
}