<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class Reunion extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'paciente';

    protected static function booted(): void
    {
        // Si el pago del mes ya estaba generado, su total queda al día
        static::saved(function (self $r) {
            if ($r->wasRecentlyCreated || $r->wasChanged(['estado', 'fecha', 'valor'])) {
                Pago::actualizarPendiente($r->id_paciente, $r->fecha, $r->getOriginal('fecha'));
            }
        });
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'Reuniones';
    protected $primaryKey = 'id_reunion';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_paciente',
        'fecha',
        'hora_inicio',
        'hora_final',
        'estado',
        'valor',
        'notas',
    ];

    /**
     * Relaciones
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }
}
