<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    use SoftDeletes;

    protected $table = 'categorias';

    public $timestamps = false;

    const DELETED_AT = 'eliminado_en';

    protected $fillable = [
        'nombre',
        'dias_max_prestamo',
    ];

    protected $casts = [
        'dias_max_prestamo' => 'integer',
        'eliminado_en' => 'datetime',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'categoria_id');
    }
}