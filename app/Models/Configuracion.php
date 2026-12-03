<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    // Indica el nombre exacto de la tabla.
    protected $table = 'configuracion';

    // Permite asignar estos campos al crear o actualizar registros.
    protected $fillable = [
        'clave',
        'valor',
    ];
}