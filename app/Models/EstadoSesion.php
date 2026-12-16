<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class EstadoSesion extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'sesion.paciente';

    /** Estados posibles y cómo se muestran. */
    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'realizada' => 'Realizada',
        'realizada-pagada' => 'Realizada (pagada por adelantado)',
        'realizada-sin-costo' => 'Realizada (sin costo)',
        'no avisó' => 'No avisó',
        'cancelada' => 'Cancelada',
    ];

    /** La sesión se hizo, se cobre o no. */
    public const HECHAS = ['realizada', 'realizada-pagada', 'realizada-sin-costo'];

    /** Se suman al pago del mes. */
    public const COBRABLES = ['realizada', 'no avisó'];

    /** Texto de un estado; sirve también para los de Reunion. */
    public static function etiqueta(?string $estado): string
    {
        return self::ESTADOS[$estado] ?? ucfirst((string) $estado);
    }

    protected static function booted(): void
    {
        // Si el pago del mes ya estaba generado, su total queda al día
        static::saved(function (self $e) {
            if ($e->wasRecentlyCreated || $e->wasChanged(['estado', 'fecha'])) {
                Pago::actualizarPendiente($e->sesion?->id_paciente, $e->fecha, $e->getOriginal('fecha'));
            }
        });
    }

    protected $table = 'EstadosSesiones'; // Nombre de la tabla
    protected $primaryKey = 'id_estado'; // Clave primaria

    protected $fillable = [
        'id_sesion',
        'fecha',
        'estado',
        'hora_inicio',
        'hora_final',
        'notas',
    ];

    public function sesion()
    {
        return $this->belongsTo(Sesion::class, 'id_sesion', 'id_sesion');
    }

    /**
     * Scope para obtener solo EstadoSesion futuros
     */
    public function scopeFuturos($query, $fechaDesde = null)
    {
        $fecha = $fechaDesde ?: now()->startOfDay();
        return $query->whereDate('fecha', '>=', $fecha);
    }

    /**
     * Scope para obtener solo EstadoSesion pasados
     */
    public function scopePasados($query, $fechaHasta = null)
    {
        $fecha = $fechaHasta ?: now()->startOfDay();
        return $query->whereDate('fecha', '<', $fecha);
    }
}
