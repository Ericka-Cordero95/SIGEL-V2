<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\Prestamo;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GestionarPrestamos
{
    public function __construct(
        private ValidarDuracionPrestamo $validador
    ) {}

    public function crear(array $datos, int $usuarioId): Prestamo
    {
        return DB::transaction(function () use ($datos, $usuarioId) {

            $ids = $datos['equipos'];
            sort($ids);

            $equipos = Equipo::with('categoria')
                ->whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($equipos->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'equipos' => 'Uno de los equipos no está disponible.',
                ]);
            }

            $dias = (int) Carbon::parse($datos['fecha_inicio'])
                ->startOfDay()
                ->diffInDays(
                    Carbon::parse($datos['fecha_fin_prevista'])->startOfDay()
                );

            foreach ($equipos as $equipo) {
                if ($equipo->estado !== 'habilitado' || !$equipo->categoria) {
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos no está habilitado.',
                    ]);
                }

                if (!$this->validador->esValida($dias, $equipo->categoria)) {
                    throw ValidationException::withMessages([
                        'fecha_fin_prevista' => 'La duración supera el máximo permitido para uno de los equipos.',
                    ]);
                }

                $conflicto = Prestamo::whereHas(
                    'equipos',
                    function ($consulta) use ($equipo) {
                        $consulta->where('equipos.id', $equipo->id);
                    }
                )
                    ->whereIn('estado', [
                        'solicitado',
                        'aprobado',
                        'entregado',
                    ])
                    ->whereDate('fecha_inicio', '<', $datos['fecha_fin_prevista'])
                    ->whereDate('fecha_fin_prevista', '>', $datos['fecha_inicio'])
                    ->exists();

                if ($conflicto) {
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos ya está reservado en esas fechas.',
                    ]);
                }
            }

            $prestamo = new Prestamo();

            $prestamo->usuario_id = $usuarioId;
            $prestamo->equipo_id = $ids[0];
            $prestamo->fecha_inicio = $datos['fecha_inicio'];
            $prestamo->fecha_fin_prevista = $datos['fecha_fin_prevista'];
            $prestamo->estado = 'solicitado';

            $prestamo->save();

            $prestamo->equipos()->attach($ids);

            return $prestamo;
        }, 3);
    }

    public function cambiarEstado(
        Prestamo $prestamo,
        string $nuevoEstado
    ): bool {
        return DB::transaction(function () use ($prestamo, $nuevoEstado) {

            $prestamoActual = Prestamo::lockForUpdate()
                ->findOrFail($prestamo->id);

            $transiciones = [
                'solicitado' => ['aprobado', 'cancelado'],
                'aprobado' => ['entregado', 'cancelado'],
                'entregado' => ['devuelto'],
            ];

            $permitidos = $transiciones[$prestamoActual->estado] ?? [];

            if (!in_array($nuevoEstado, $permitidos, true)) {
                return false;
            }

            $prestamoActual->estado = $nuevoEstado;

            if ($nuevoEstado === 'devuelto') {
                $prestamoActual->fecha_devolucion_real =
                    today()->toDateString();
            }

            $prestamoActual->save();

            return true;
        }, 3);
    }
}
