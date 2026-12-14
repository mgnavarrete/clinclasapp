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
}
