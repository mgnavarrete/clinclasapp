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

    /**
     * Total a cobrar a un alumno por el mes de $mes: cada sesión cobrable a su
     * propio valor más las reuniones realizadas. No suma las sesiones pagadas
     * por adelantado ni las sin costo.
     */
    public static function calcularTotal(int $idPaciente, $mes): int
    {
        $inicio = Carbon::parse($mes)->startOfMonth()->toDateString();
        $fin = Carbon::parse($mes)->endOfMonth()->toDateString();

        $sesiones = EstadoSesion::with('sesion')
            ->whereHas('sesion', fn ($q) => $q->where('id_paciente', $idPaciente))
            ->whereBetween('fecha', [$inicio, $fin])
            ->whereIn('estado', EstadoSesion::COBRABLES)
            ->get()->sum(fn ($e) => intval($e->sesion->valor));

        $reuniones = Reunion::where('id_paciente', $idPaciente)
            ->whereBetween('fecha', [$inicio, $fin])
            ->where('estado', 'realizada')
            ->get()->sum(fn ($r) => intval($r->valor));

        return $sesiones + $reuniones;
    }

    /**
     * Recalcula los pagos ya generados y aún no pagados de los meses de $fechas.
     */
    public static function actualizarPendiente(?int $idPaciente, ...$fechas): void
    {
        if (!$idPaciente) {
            return;
        }

        $meses = collect($fechas)->filter()
            ->map(fn ($f) => Carbon::parse($f)->startOfMonth()->toDateString())->unique();

        static::where('id_paciente', $idPaciente)->whereIn('mes', $meses)
            ->where('estado', '!=', 'pagado')->get()
            ->each(fn ($p) => $p->update(['valor_total' => static::calcularTotal($idPaciente, $p->mes)]));
    }
}
