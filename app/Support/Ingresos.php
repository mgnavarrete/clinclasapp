<?php

namespace App\Support;

use App\Models\EstadoSesion;
use App\Models\Pago;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Ingresos recibidos del usuario conectado: pagos mensuales ya pagados más las
 * sesiones pagadas por adelantado (que esos pagos no incluyen). Ambos se
 * cuentan en el mes de la atención, no en la fecha de la transferencia.
 */
class Ingresos
{
    /** Total por mes entre $desde y $hasta: ['2026-11' => 165000, ...]. Los meses sin ingresos no vienen. */
    public static function porMes($desde, $hasta): Collection
    {
        $rango = self::rango($desde, $hasta);

        $pagos = Pago::delUsuario()->where('estado', 'pagado')->whereBetween('mes', $rango)->get()
            ->map(fn ($p) => [substr($p->mes, 0, 7), (int) $p->valor_total]);
        $adelantos = self::adelantadas($desde, $hasta)
            ->map(fn ($e) => [substr($e->fecha, 0, 7), (int) $e->sesion->valor]);

        return $pagos->toBase()->concat($adelantos)->groupBy(0)->map(fn ($filas) => $filas->sum(1));
    }

    public static function delMes($mes): int
    {
        return self::porMes($mes, $mes)->sum();
    }

    /** Lo pagado por adelantado entre dos meses (ya incluido en porMes). */
    public static function adelantado($desde, $hasta): int
    {
        return self::adelantadas($desde, $hasta)->sum(fn ($e) => (int) $e->sesion->valor);
    }

    private static function adelantadas($desde, $hasta): Collection
    {
        return EstadoSesion::delUsuario()->with('sesion')->where('estado', 'realizada-pagada')
            ->whereBetween('fecha', self::rango($desde, $hasta))->get()->toBase();
    }

    private static function rango($desde, $hasta): array
    {
        return [Carbon::parse($desde)->startOfMonth()->toDateString(), Carbon::parse($hasta)->endOfMonth()->toDateString()];
    }
}
