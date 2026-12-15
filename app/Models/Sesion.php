<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class Sesion extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'paciente';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'Sesiones';
    protected $primaryKey = 'id_sesion';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_paciente',
        'dia_semana',
        'hora_inicio',
        'hora_final',
        'year',
        'valor',
        'tipo'
    ];

    /**
     * Relaciones
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function estadoSesiones()
    {
        return $this->hasMany(EstadoSesion::class, 'id_sesion', 'id_sesion');
    }

    /**
     * Fechas (Y-m-d) del año escolar en que cae $dia ('lunes', 'martes'…),
     * de marzo a diciembre. Para el año en curso parte desde hoy: no tiene
     * sentido crear sesiones pendientes en fechas que ya pasaron.
     */
    public static function fechasAnuales(string $dia, int $year): array
    {
        $numero = ['domingo' => 0, 'lunes' => 1, 'martes' => 2, 'miércoles' => 3, 'jueves' => 4, 'viernes' => 5, 'sábado' => 6][$dia] ?? null;
        if ($numero === null) {
            return [];
        }

        $desde = \Carbon\Carbon::create($year, 3, 1);
        $hoy = \Carbon\Carbon::today('America/Santiago');
        if ($hoy->gt($desde)) {
            $desde = $hoy->copy();
        }
        $hasta = \Carbon\Carbon::create($year, 12, 31);

        $fechas = [];
        for ($f = $desde->copy(); $f->lte($hasta); $f->addDay()) {
            if ($f->dayOfWeek === $numero) {
                $fechas[] = $f->toDateString();
            }
        }

        return $fechas;
    }
}
