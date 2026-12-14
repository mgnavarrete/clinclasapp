<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Restringe consultas a los registros cuyo alumno pertenece al usuario autenticado.
 *
 * Cada modelo define la constante RUTA_PACIENTE con la relación hasta Paciente
 * (por ejemplo 'paciente' o 'sesion.paciente'). En Paciente es null.
 *
 * Uso: Pago::delUsuario()->findOrFail($id)
 */
trait PerteneceAlUsuario
{
    public function scopeDelUsuario(Builder $query, ?int $userId = null): Builder
    {
        $userId ??= Auth::id();

        if (static::RUTA_PACIENTE === null) {
            return $query->where($this->getTable() . '.id_user', $userId);
        }

        return $query->whereHas(static::RUTA_PACIENTE, function (Builder $q) use ($userId) {
            $q->where('id_user', $userId);
        });
    }
}
