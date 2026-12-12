<?php

namespace App\Observers;

use App\Models\Auditoria;
use Illuminate\Database\Eloquent\Model;

class AuditoriaObserver
{
    public function created(Model $modelo): void
    {
        $this->registrar(
            $modelo,
            'creacion',
            null,
            $modelo->getAttributes()
        );
    }

    public function updated(Model $modelo): void
    {
        $this->registrar(
            $modelo,
            'actualizacion',
            $modelo->getOriginal(),
            $modelo->getAttributes()
        );
    }

    public function deleted(Model $modelo): void
    {
        $this->registrar(
            $modelo,
            'eliminacion',
            $modelo->getOriginal(),
            null
        );
    }

    private function registrar(
        Model $modelo,
        string $accion,
        ?array $anteriores,
        ?array $nuevos
    ): void {
        Auditoria::create([
            'usuario_id' => auth()->id(),
            'accion' => $accion,
            'modelo' => class_basename($modelo),
            'registro_id' => $modelo->getKey(),
            'datos_anteriores' => $this->limpiarDatos($anteriores),
            'datos_nuevos' => $this->limpiarDatos($nuevos),
        ]);
    }

    private function limpiarDatos(?array $datos): ?array
    {
        if ($datos === null) {
            return null;
        }

        unset(
            $datos['password'],
            $datos['remember_token'],
            $datos['password_confirmation']
        );

        return $datos;
    }
}