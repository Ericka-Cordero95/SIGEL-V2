<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $table = 'equipos';

    public $timestamps = false;

    const DELETED_AT = 'eliminado_en';

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'estado',
    ];

    protected $casts = [
        'categoria_id' => 'integer',
        'version' => 'integer',
        'eliminado_en' => 'datetime',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function prestamos()
    {
        return $this->belongsToMany(
            Prestamo::class,
            'prestamo_equipos',
            'equipo_id',
            'prestamo_id'
        );
    }

    public function imagenes()
    {
        return $this->hasMany(EquipoImagen::class, 'equipo_id');
    }
}
