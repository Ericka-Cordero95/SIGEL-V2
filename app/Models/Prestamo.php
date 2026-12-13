<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    protected $fillable = [
        'usuario_id',
        'equipo_id',
        'fecha_inicio',
        'fecha_fin_prevista',
        'fecha_devolucion_real',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin_prevista' => 'date',
        'fecha_devolucion_real' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id')->withTrashed();
    }

    public function equipos()
    {
        return $this->belongsToMany(
            Equipo::class,
            'prestamo_equipos',
            'prestamo_id',
            'equipo_id'
        );
    }
}
