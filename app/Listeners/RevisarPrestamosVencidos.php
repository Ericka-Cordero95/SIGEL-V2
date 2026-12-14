<?php

namespace App\Listeners;

use App\Events\RevisionPrestamosSolicitada;
use App\Models\Prestamo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;


class RevisarPrestamosVencidos implements ShouldQueue
{
    public function handle(RevisionPrestamosSolicitada $event): void
    {
        // Buscar préstamos entregados cuya fecha de devolución ya pasó.
        $prestamos = Prestamo::where('estado', 'entregado')
            ->whereDate('fecha_fin_prevista', '<', today())
            ->get();

        // Registrar el resultado de la revisión.
        Log::info('Revisión automática de préstamos vencidos.', [
            'total' => $prestamos->count(),
            'prestamos' => $prestamos->pluck('id')->toArray(),
        ]);
    }
}
