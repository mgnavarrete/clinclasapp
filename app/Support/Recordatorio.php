<?php

namespace App\Support;

use App\Models\EstadoSesion;
use App\Models\Pago;
use App\Models\Reunion;
use App\Models\Tutor;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

/** Recordatorio de pago por WhatsApp: a quién, el mensaje y los datos de la imagen. */
class Recordatorio
{
    /** Primer apoderado con teléfono válido. */
    public static function apoderado(Pago $pago): ?Tutor
    {
        return $pago->paciente->tutores->first(fn ($t) => Telefono::whatsapp($t->telefono));
    }

    public static function profesional(): string
    {
        return trim(explode('|', Auth::user()->name)[0]);
    }

    public static function mensaje(Pago $pago): string
    {
        $primero = fn ($nombre) => explode(' ', trim((string) $nombre))[0];
        $mes = Carbon::parse($pago->mes)->locale('es')->translatedFormat('F');

        return 'Hola ' . $primero(self::apoderado($pago)?->nombre) . ', ¿cómo estás? Te escribo para recordarte el pago de las sesiones de '
            . $primero($pago->paciente->nombre) . " correspondiente a {$mes}, por un total de " . self::dinero($pago->valor_total)
            . '. ¡Muchas gracias! Saludos, ' . self::profesional() . '.';
    }

    /** Enlace al chat con el mensaje escrito, o null si no corresponde recordar. */
    public static function enlace(Pago $pago): ?string
    {
        $apoderado = self::apoderado($pago);
        if (!$apoderado || $pago->estado === 'pagado' || $pago->valor_total <= 0) {
            return null;
        }

        return Telefono::whatsapp($apoderado->telefono) . '?text=' . rawurlencode(self::mensaje($pago));
    }

    /**
     * Lo que se dibuja en la imagen. Solo lo necesario para cobrar: sin RUT ni
     * dirección del alumno, ni las notas de las sesiones.
     */
    public static function datos(Pago $pago): array
    {
        $rango = [Carbon::parse($pago->mes)->startOfMonth()->toDateString(), Carbon::parse($pago->mes)->endOfMonth()->toDateString()];

        $sesiones = EstadoSesion::with('sesion')
            ->whereHas('sesion', fn ($q) => $q->where('id_paciente', $pago->id_paciente))
            ->whereBetween('fecha', $rango)->whereIn('estado', [...EstadoSesion::COBRABLES, ...EstadoSesion::HECHAS])->get()->toBase()
            ->map(fn ($e) => [$e->fecha . $e->hora_inicio, $e->fecha, 'Sesión', $e->estado, in_array($e->estado, EstadoSesion::COBRABLES) ? (int) $e->sesion->valor : 0]);
        $reuniones = Reunion::where('id_paciente', $pago->id_paciente)
            ->whereBetween('fecha', $rango)->whereIn('estado', ['realizada', 'realizada-sin-costo'])->get()->toBase()
            ->map(fn ($r) => [$r->fecha . $r->hora_inicio, $r->fecha, 'Reunión', $r->estado, $r->estado === 'realizada' ? (int) $r->valor : 0]);

        $detalle = ['realizada-pagada' => ' · pagada por adelantado', 'realizada-sin-costo' => ' · sin costo', 'no avisó' => ' · no asistió sin avisar'];

        return [
            'alumno' => $pago->paciente->nombre,
            'mes' => ucfirst(Carbon::parse($pago->mes)->locale('es')->translatedFormat('F Y')),
            'profesional' => self::profesional(),
            'titulo' => Auth::user()->empresa,
            'filas' => $sesiones->concat($reuniones)->sortBy(0)->values()->map(fn ($f) => [
                'fecha' => ucfirst(Carbon::parse($f[1])->locale('es')->translatedFormat('l j')),
                'texto' => $f[2] . ($detalle[$f[3]] ?? ''),
                'valor' => self::dinero($f[4]),
            ]),
            'total' => self::dinero($pago->valor_total),
            'transferencia' => config('transferencia.' . Auth::id(), []),
            'apoderado' => self::apoderado($pago)?->nombre,
            'mensaje' => self::mensaje($pago),
            'enlace' => self::enlace($pago),
            'archivo' => 'Pago ' . Carbon::parse($pago->mes)->locale('es')->translatedFormat('F') . ' - ' . $pago->paciente->nombre . '.png',
        ];
    }

    private static function dinero($n): string
    {
        return '$' . number_format((float) $n, 0, ',', '.');
    }
}
