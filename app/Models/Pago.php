<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;
use Carbon\Carbon;

class Pago extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'paciente';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'Pagos';
    protected $primaryKey = 'id_pago';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [

        'id_paciente',
        'mes',
        'valor_total',
        'estado',
        'fecha_pagado',
    ];

    /**
     * Relaciones
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    /**
     * Marca como "atrasado" todo pago pendiente de hace dos meses o más.
     * Devuelve cuántos pagos cambiaron. Es una sola consulta UPDATE.
     */
    public static function marcarAtrasados(): int
    {
        $limite = Carbon::now('America/Santiago')->subMonthsNoOverflow(2)->startOfMonth()->toDateString();

        return static::where('estado', 'pendiente')
            ->where('mes', '<=', $limite)
            ->update(['estado' => 'atrasado']);
    }
}
